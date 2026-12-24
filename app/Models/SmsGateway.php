<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\BulkSMS;

class SmsGateway extends Model
{
    protected $table = "sms_gateways";

    public $timestamps = false;

    /**
     * Send SMS notification for repayment received and pending approval.
     *
     * @param \App\Models\Client $client
     * @param float $amount
     * @return array
     */
    public static function sendRepaymentSms($client, $request, $loan = null, $trans = null, $balance = null, $nextDueDate = null)
    {
        if ($request && $request->payment_apply_to == 'reloan_payment' || $trans) {
            $amount = $trans ? $trans->credit : ($request ? $request->amount : 0);
            if (!$nextDueDate && $loan) {
                $nextDueDate = \App\Models\LoanRepaymentSchedule::where('loan_id', $loan->id)
                    ->where('due_date', '>', now())
                    ->orderBy('due_date', 'asc')
                    ->value('due_date');
            }

            $message = 'Thank you for your reloan payment of ' . number_format($amount, 2) . '. ';
            if ($balance !== null) {
                $message .= 'Your outstanding balance is ' . number_format($balance, 2) . '. ';
            }
            if ($nextDueDate) {
                $message .= 'Your next due date is ' . date('d/m/Y', strtotime($nextDueDate)) . '.';
            } else {
                $message .= 'Your loan is fully paid.';
            }
            $bulkSms = new BulkSMS();
            return $bulkSms->sendToClients([$client], $message);
        } elseif ($request) {
            $message = 'Your repayment of ' . number_format($request->amount, 2) . ' has been received and is pending approval.';
            $bulkSms = new BulkSMS();
            return $bulkSms->sendToClients([$client], $message);
        }
        return false;
    }


    public static function sendOverdueSms($office_id)
    {
        $loanModel = new \App\Models\Loan();
        $overdueLoans = $loanModel->overdue_loans($office_id);

        $results = [];
        foreach ($overdueLoans as $loan) {
            $client = (object) [
                'first_name' => explode(' ', $loan->client_name)[0] ?? '',
                'last_name' => explode(' ', $loan->client_name)[1] ?? '',
                'phone' => $loan->Client_Phone,
                'mobile' => $loan->Client_Phone,
            ];
            $amount =  $loan->principal + ($loan->principal * 0.4); // or approved_amount?
            $balance = null;
            try {
                $balance = \App\Helpers\GeneralHelper::loan_total_balance($loan->id);
                if ($balance === null || $balance === false || !is_numeric($balance)) {
                    $balance = null;
                }
            } catch (\Exception $e) {
                $balance = null;
            }

          
            if($balance){
                $message = 'Dear Customer, this is a reminder that your loan of ZMW ' . number_format($amount, 2);
                if ($balance !== null) {
                    $message .= ' with outstanding balance of ZMW ' . number_format($balance, 2);
                }
                $message .= ' is overdue. Kindly make your payment to avoid penalties or further legal action. For assistance, contact 0773425477.';

                $bulkSms = new BulkSMS();
                $result = $bulkSms->sendToClients([$client], $message);
                $results[] = $result;
            }
        }

        return $results;
    }

    //add sms function to send this message to clients remainder
    public static function sendRepaymentClientRemindSms()
    {

        $message = 'Hello ' . htmlspecialchars($client->first_name) . ' ' . htmlspecialchars($client->last_name) . ', your loan of ' . number_format($topup->amount, 2) . ' has been overdue. Please ensure that your loan is paid on time to avoid any legal actions. Thank you for choosing Merger Finance.';
        $bulkSms = new BulkSMS();
        return $bulkSms->sendToClients([$client], $message);
    }

    /**
     * Send balance reminder SMS to all clients with active loans in an office.
     *
     * @param int $office_id
     * @return array
     */
    public static function sendBalanceReminderSms($office_id)
    {
        $activeLoans = \DB::select("
            SELECT 
                l.id,
                l.account_number,
                l.principal,
                l.approved_amount,
                COALESCE((SELECT SUM(lt.debit) FROM loan_transactions lt WHERE lt.loan_id = l.id), 0) AS principal_debit,
                l.client_id,
                CONCAT(c.first_name, ' ', c.last_name) AS client_name,
                c.phone AS Client_Phone,
                COALESCE((
                    SELECT SUM(lt.debit) - SUM(lt.credit) 
                    FROM loan_transactions lt 
                    WHERE lt.loan_id = l.id
                ), 0) AS balance
            FROM loans l
            LEFT JOIN clients c ON c.id = l.client_id
            WHERE l.office_id = ?
            AND l.status = 'disbursed'
            AND l.created_at >= '2026-01-01'
        ", [$office_id]);

        $results = [];
        foreach ($activeLoans as $loan) {
            $client = (object) [
                'first_name' => explode(' ', $loan->client_name)[0] ?? '',
                'last_name' => explode(' ', $loan->client_name)[1] ?? '',
                'phone' => $loan->Client_Phone,
                'mobile' => $loan->Client_Phone,
            ];

            $balance = $loan->balance;
            if ($balance === null || $balance === false || !is_numeric($balance)) {
                $balance = null;
            }

            $principal =  $loan->principal + ($loan->principal * 0.4);

            if($balance > 1){
                $message = 'Dear Customer, your total loan repayment of ZMW ' . number_format($principal, 2);
                if ($balance !== null) {
                    $message .= ' has an outstanding balance of ZMW ' . number_format($balance, 2);
                }
                $message .= '. Please make your payment on time to avoid aditional penalties. For assistance, contact 0773425477.';

                $bulkSms = new BulkSMS();
                $result = $bulkSms->sendToClients([$client], $message);
                $results[] = $result;
            }
           
        }

        return $results;
    }

    /**
     * Send the official repayment channel reminder to active clients in an office.
     *
     * @param int $office_id
     * @return array
     */
    public static function sendRepaymentChannelsReminderSms($office_id)
    {
        $clients = \App\Models\Client::where('office_id', $office_id)
            ->where('status', 'active')
            ->get();

        $message = 'IMPORTANT NOTICE: All clients are reminded to make payments ONLY through official Company-approved channels, such as WithinHere and designated Company payment lines. Do not send money to personal numbers or individuals claiming to represent the Company. Always pay through verified official channels. Protect your money!';

        $bulkSms = new BulkSMS();
        return $bulkSms->sendToClients($clients, $message);
    }

}
