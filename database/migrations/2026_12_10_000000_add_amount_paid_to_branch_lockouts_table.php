<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('branch_lockouts', function (Blueprint $table) {
            $table->decimal('amount_paid', 10, 2)->default(0)->after('penalty_amount');
        });
    }

    public function down()
    {
        Schema::table('branch_lockouts', function (Blueprint $table) {
            $table->dropColumn('amount_paid');
        });
    }
};
