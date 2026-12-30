<!DOCTYPE html>
<html>
<?php
$userInfo = \App\Helpers\GeneralHelper::get_user_info();
$user = $userInfo->user;
$role = $userInfo->role;
$office = $userInfo->office;
$pendingCollateralApprovals = app(\App\Services\CollateralApprovalService::class)->getPendingForCurrentUser();
$isPoa = in_array($user->id, config('role.poa', []));
?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> @yield('title')</title>
    @laravelPWA
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src='https://cdn.plot.ly/plotly-2.24.1.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.APP_URL = '{{ config('app.url') }}';
        window.IS_POA = {{ $isPoa ? 'true' : 'false' }};
    </script>
    
    <link rel="stylesheet" href="dist/css/adminlte.min.css"></link>
    <script>
        function toggleNotificationDropdown(event) {
            event.preventDefault();
            var isActive = $('#notificationPanel').hasClass('active');
            $('#notificationOverlay').toggleClass('active');
            $('#notificationPanel').toggleClass('active');

            if (!isActive) {
                // Opening the panel, fetch notifications
                fetchNotifications();
            }
            markAllNotificationsAsRead();
        }

        function fetchNotifications() {
            fetch('/notifications')
                .then(response => response.json())
                .then(data => {
                    renderNotifications(data);
                })
                .catch(error => {
                    console.error('Error fetching notifications - Page may be expired, try to login again ', error);
                    document.getElementById('notificationList').innerHTML = '<div style="text-align: center; padding: 20px; color: #999;"><i class="fa fa-exclamation-triangle" style="font-size: 40px; margin-bottom: 10px;"></i><p>Error loading notifications</p></div>';
                });
        }

        function renderNotifications(notifications) {
            const list = document.getElementById('notificationList');
            const badge = document.getElementById('notificationBadge');

            // Reset active confirm
            activeConfirm = null;

            if (notifications.length === 0) {
                list.innerHTML = '<div style="text-align: center; padding: 20px; color: #999;"><i class="fa fa-bell-o" style="font-size: 40px; margin-bottom: 10px;"></i><p>No notifications</p></div>';
                badge.style.display = 'none';
                return;
            }

            badge.textContent = notifications.length;
            badge.style.display = 'inline';

            let html = '';
            notifications.forEach(notification => {
                let iconHtml = '';
                if (notification.type === 'training_recommendation' && notification.upload_poster) {
                    iconHtml = `<img src="${notification.upload_poster}" style="width: 32px; height: 32px; object-fit: cover; border-radius: 4px;" alt="Training Resource">`;
                } else {
                    const iconClass = getNotificationIcon(notification.type);
                    iconHtml = `<i class="${iconClass}" style="font-size: 24px; color: #007bff;"></i>`;
                }

                let actionHtml = '';
                if (notification.type === 'training_recommendation') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleTrainingAction('${notification.id}', '${notification.training_id}', '${notification.employee_id}')">View Details</button>`;
                } else if (notification.type === 'loan_disbursement') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleLoanAction('${notification.id}', '${notification.loan_id}')">View Loan</button>`;
                } else if (notification.type === 'birthday') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleBirthdayAction('${notification.id}')">View Profile</button>`;
                } else if (notification.type === 'anniversary') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleAnniversaryAction('${notification.id}')">View Profile</button>`;
                } else if (notification.type === 'new_employee') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleNewEmployeeAction('${notification.id}')">View Profile</button>`;
                } else if (notification.type === 'administrative_record') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleAdministrativeRecordAction('${notification.id}')">View Record</button>`;
                } else if (notification.type === 'loan_maturity') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleLoanMaturityAction('${notification.id}')">View Loan</button>`;
                } else if (notification.type === 'loan_default') {
                    actionHtml = `<button class="notification-action-btn" onclick="handleLoanDefaultAction('${notification.id}')">View Loan</button>`;
                }

                html += `
                    <div class="notification-item" data-id="${notification.id}">
                        <div class="notification-icon">
                            ${iconHtml}
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">${notification.title}</div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-time">${notification.created_at_formatted}</div>
                        </div>
                        <div class="notification-actions">
                            ${actionHtml}
                        </div>
                    </div>
                `;
            });

            list.innerHTML = html;
        }

        function getNotificationIcon(type) {
            const iconMap = {
                'training_recommendation': 'fa fa-graduation-cap',
                'loan_disbursement': 'fa fa-money',
                'birthday': 'fa fa-birthday-cake',
                'anniversary': 'fa fa-calendar',
                'new_employee': 'fa fa-user-plus',
                'administrative_record': 'fa fa-file-text',
                'loan_maturity': 'fa fa-calendar-check-o',
                'loan_default': 'fa fa-exclamation-triangle'
            };
            return iconMap[type] || 'fa fa-bell';
        }

        function closeNotificationPanel() {
            $('#notificationOverlay').removeClass('active');
            $('#notificationPanel').removeClass('active');
        }

        function handleTrainingAction(notificationId, trainingId, employeeId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/training/${trainingId}`;
        }

        function handleLoanAction(notificationId, loanId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/loan/${loanId}`;
        }

        function handleBirthdayAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/employee/profile`;
        }

        function handleAnniversaryAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/employee/profile`;
        }

        function handleNewEmployeeAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/employee/profile`;
        }

        function handleAdministrativeRecordAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/administrative-records`;
        }

        function handleLoanMaturityAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/loan`;
        }

        function handleLoanDefaultAction(notificationId) {
            markNotificationAsRead(notificationId);
            window.location.href = `/loan`;
        }

        function markNotificationAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update the badge count
                    const badge = document.getElementById('notificationBadge');
                    const currentCount = parseInt(badge.textContent) || 0;
                    if (currentCount > 0) {
                        badge.textContent = currentCount - 1;
                        if (currentCount - 1 === 0) {
                            badge.style.display = 'none';
                        }
                    }
                    // Optionally remove the notification from the list or mark it as read
                    const notificationItem = document.querySelector(`.notification-item[data-id="${notificationId}"]`);
                    if (notificationItem) {
                        notificationItem.classList.add('read');
                    }
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        function markAllNotificationsAsRead() {
            fetch('/notifications/mark-all-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide the badge
                    const badge = document.getElementById('notificationBadge');
                    badge.style.display = 'none';
                    // Mark all notifications as read in the UI
                    document.querySelectorAll('.notification-item').forEach(item => {
                        item.classList.add('read');
                    });
                } else {
                    console.log('Failed to mark notifications as read');
                }
            })
            .catch(error => {
                console.error('Error marking all notifications as read:', error);
                console.log('Failed to mark notifications as read');
            });
        }

        function openSettingsBottomSheet(event) {
            event.preventDefault();
            $('#settingsBottomSheetOverlay').addClass('active');
            $('#settingsBottomSheet').addClass('active');
            showSettingsSection('general');
            loadOfficesForSmsDropdown();
        }

        function closeSettingsBottomSheet() {
            $('#settingsBottomSheetOverlay').removeClass('active');
            $('#settingsBottomSheet').removeClass('active');
        }

        function showSettingsSection(section) {
            $('.settings-section').hide();
            $('#settings-' + section).show();
            $('.settings-menu-item').css('border-left-color', 'transparent');
            $('.settings-menu-item[data-section="' + section + '"]').css('border-left-color', '#00a65a');
        }

        function switchSmsTab(tab) {
            $('.sms-tab-content').hide();
            $('#sms-' + tab).show();
            $('.sms-tab-item').css('border-bottom-color', 'transparent');
            $('.sms-tab-item[onclick*="' + tab + '"]').css('border-bottom-color', '#00a65a');
        }

        function loadOfficesForSmsDropdown() {
            if ($('#smsClientOffice').find('option').length > 1) return;
            $.ajax({
                url: '/api/offices',
                method: 'GET',
                success: function(data) {
                    $.each(data, function(i, office) {
                        var officeId = office.id || office.OfficeId || office.office_id;
                        var officeName = office.name || office.OfficeName || office.office_name;
                        if (officeId && officeName) {
                            $('#smsClientOffice').append($('<option>', { value: officeId, text: officeName }));
                            $('#smsBranchOffice').append($('<option>', { value: officeId, text: officeName }));
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load offices:', error);
                }
            });
        }

        $(document).ready(function() {
            $('#settingsBottomSheetOverlay').on('click', function(e) {
                if (e.target === this) {
                    closeSettingsBottomSheet();
                }
            });

            $('#closeSettingsBottomSheet').on('click', function() {
                closeSettingsBottomSheet();
            });

            function loadOfficesForRemainder() {
                if ($('#remainder_office_id').find('option').length > 1) return;
                $.ajax({
                    url: '/api/offices',
                    method: 'GET',
                    success: function(data) {
                        $.each(data, function(i, office) {
                            $('#remainder_office_id').append($('<option>', { value: office.id, text: office.name }));
                        });
                    }
                });
            }

            $('#remainder_office_id').on('change', function() {
                var officeId = $(this).val();
                var $officerSelect = $('#remainder_officer_id');
                if (!officeId) {
                    $officerSelect.prop('disabled', true).html('<option value="">Select Office First</option>');
                    return;
                }
                $officerSelect.prop('disabled', true).html('<option>Loading...</option>');
                $.ajax({
                    url: '/api/users-by-office/' + officeId,
                    method: 'GET',
                    success: function(data) {
                        $officerSelect.prop('disabled', false).html('<option value="">Select Officer</option>');
                        $.each(data, function(i, user) {
                            $officerSelect.append($('<option>', { value: user.id, text: user.name + ' (' + user.phone + ')' }));
                        });
                    },
                    error: function() {
                        $officerSelect.html('<option value="">Error loading officers</option>');
                    }
                });
            });

            $('#sendRemainderForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $('#remainderSmsResponse').html('<span style="color: #007bff;">Sending...</span>');
                $.ajax({
                    url: '/api/send-remainder',
                    method: 'POST',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            $('#remainderSmsResponse').html('<span style="color: #28a745;">SMS sent to ' + response.data.delivered_count + ' out of ' + response.data.total_clients + ' clients successfully!</span>');
                        } else {
                            $('#remainderSmsResponse').html('<span style="color: #dc3545;">Error: ' + (response.error || 'Unknown error') + '</span>');
                        }
                    },
                    error: function(xhr) {
                        $('#remainderSmsResponse').html('<span style="color: #dc3545;">Error: ' + (xhr.responseJSON?.message || 'Failed to send SMS') + '</span>');
                    }
                });
            });

            $('#smsClientOffice').on('change', function() {
                var officeId = $(this).val();
                var $userSelect = $('#smsClientUser');
                var $countDisplay = $('#smsClientCountDisplay');
                if (!officeId) {
                    $userSelect.prop('disabled', true).html('<option value="">Select Office First</option>');
                    $countDisplay.hide();
                    return;
                }
                $userSelect.prop('disabled', true).html('<option>Loading...</option>');
                $.ajax({
                    url: '/api/users-by-office/' + officeId,
                    method: 'GET',
                    success: function(data) {
                        $userSelect.prop('disabled', false).html('<option value="">Select User</option>');
                        $.each(data, function(i, user) {
                            var userId = user.id || user.UserId || user.user_id;
                            var userName = user.name || (user.first_name + ' ' + user.last_name) || '';
                            var userPhone = user.phone || user.Phone || '';
                            if (userId && userName) {
                                $userSelect.append($('<option>', { value: userId, text: userName + ' (' + userPhone + ')' }));
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Failed to load users:', error);
                        $userSelect.html('<option value="">Error loading users</option>');
                    }
                });
            });

            $('#smsClientUser').on('change', function() {
                var userId = $(this).val();
                var $countDisplay = $('#smsClientCountDisplay');
                var $countValue = $('#smsClientCountValue');
                if (!userId) {
                    $countDisplay.hide();
                    return;
                }
                $countValue.text('...');
                $countDisplay.show();
                $.ajax({
                    url: '/api/client-count-by-loan-consultant/' + userId,
                    method: 'GET',
                    success: function(data) {
                        $countValue.text(data.count);
                    },
                    error: function(xhr, status, error) {
                        console.error('Failed to get client count:', error);
                        $countValue.text('Error');
                    }
                });
            });

            $('#sendClientSmsForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                var $response = $('#smsClientSmsResponse');
                $response.html('<span style="color: #007bff;">Sending...</span>');
                $.ajax({
                    url: '/api/send-sms',
                    method: 'POST',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            $response.html('<span style="color: #28a745;">SMS sent successfully!</span>');
                        } else {
                            $response.html('<span style="color: #dc3545;">Error: ' + (response.error || 'Unknown error') + '</span>');
                        }
                    },
                    error: function(xhr) {
                        $response.html('<span style="color: #dc3545;">Error: ' + (xhr.responseJSON?.message || 'Failed to send SMS') + '</span>');
                    }
                });
            });

            $('#sendBranchSmsForm').on('submit', function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                var $response = $('#smsBranchSmsResponse');
                $response.html('<span style="color: #007bff;">Sending...</span>');
                $.ajax({
                    url: '/api/send-bulk-sms',
                    method: 'POST',
                    data: formData,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function(response) {
                        if (response.success) {
                            $response.html('<span style="color: #28a745;">SMS sent to branch successfully!</span>');
                        } else {
                            $response.html('<span style="color: #dc3545;">Error: ' + (response.error || 'Unknown error') + '</span>');
                        }
                    },
                    error: function(xhr) {
                        $response.html('<span style="color: #dc3545;">Error: ' + (xhr.responseJSON?.message || 'Failed to send SMS') + '</span>');
                    }
                });
        });
    </script>
    <style>
        .ledger-toggle {
            margin: 20px 0 30px;
        }

        .toggle-wrapper {
            position: relative;
            display: inline-flex;
            background: #f4f6f9;
            border-radius: 30px;
            padding: 4px;
            box-shadow: inset 0 0 0 1px #ddd;
        }

        .toggle-btn {
            position: relative;
            z-index: 2;
            background: none;
            border: none;
            padding: 8px 20px;
            cursor: pointer;
            font-weight: 600;
            color: #555;
            outline: none;
        }

        .toggle-btn.active {
            color: #fff;
        }

        .toggle-slider {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 33.333%;
            height: calc(100% - 8px);
            background: #00a65a;
            border-radius: 25px;
            transition: transform 0.3s ease;
            z-index: 1;
        }

        .toggle-wrapper[data-active="disbursements"] .toggle-slider {
            transform: translateX(100%);
        }

        .toggle-wrapper[data-active="adjustments"] .toggle-slider {
            transform: translateX(200%);
        }

        .ledger-section {
            padding: 30px 0;
        }


        #loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
            transition: opacity 0.75s, visibility 0.75s;
            z-index: 99999;

        }

        #loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite;
            /* Safari */
            animation: spin 2s linear infinite;
        }

        /* Safari */
        @-webkit-keyframes spin {
            0% {
                -webkit-transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Mini Preloader Styles */
        .mini-preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(3px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.15s ease, visibility 0.15s ease;
            pointer-events: none;
        }

        .mini-preloader.active {
            opacity: 1;
            visibility: visible;
        }

        .mini-preloader-spinner {
            width: 44px;
            height: 44px;
            border: 3px solid transparent;
            border-top-color: #3498db;
            border-right-color: #2ecc71;
            border-left-color: #f39c12;
            border-radius: 50%;
            animation: mini-preloader-spin 0.9s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            box-shadow: 0 2px 10px rgba(52, 152, 219, 0.2);
        }

        @keyframes mini-preloader-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .mini-preloader-text {
            margin-top: 14px;
            font-size: 14px;
            font-weight: 500;
            color: #555;
            letter-spacing: 0.3px;
        }

        @keyframes modalFadeIn {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Bottom Sheet Modal Styles */
        .bottom-sheet-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 99998;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .bottom-sheet-overlay.active {
            display: flex;
            opacity: 1;
        }

        .bottom-sheet {
            position: fixed;
            bottom: -100%;
            left: 0;
            width: 100%;
            background: white;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.3);
            z-index: 99999;
            transition: bottom 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            max-height: 80vh;
            overflow-y: auto;
        }

        .bottom-sheet.active {
            bottom: 0;
        }

        .bottom-sheet-handle {
            width: 50px;
            height: 5px;
            background: #ddd;
            border-radius: 3px;
            margin: 15px auto;
        }

        .bottom-sheet-content {
            padding: 20px 30px 30px 30px;
        }

        .bottom-sheet-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }

        .bottom-sheet-description {
            font-size: 16px;
            color: #666;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .bottom-sheet-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #00a04a;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .bottom-sheet-btn:hover {
            background: #008a3f;
        }

        .bottom-sheet-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .bottom-sheet-close:hover {
            color: #333;
        }

        .bg-white {
            background-color: #ffffff !important;
        }

        .bg-success {
            background-color: #5cb85c !important;
        }

        .bg-danger {
            background-color: #d9534f !important;
        }

        .bg-warning {
            background-color: #f0ad4e !important;
        }
    </style>
    

    <link href="{{ asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/plugins/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/bootstrap-toastr/toastr.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/bootstrap-touchspin/bootstrap.touchspin.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/amcharts/plugins/export/export.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/datatables.net-bs/css/dataTables.bootstrap.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/plugins/datatables.net/extensions/Buttons/css/buttons.dataTables.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/datatables.net/extensions/Buttons/css/buttons.bootstrap.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/fancybox/jquery.fancybox.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}"
        rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/datepicker/bootstrap-datepicker3.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/plugins/icheck/square/blue.css') }}" rel="stylesheet" type="text/css" />
    <!-- Google Font -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <link rel="stylesheet" href="{{ asset('assets/themes/adminlte/css/AdminLTE.min.css') }}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ asset('assets/themes/adminlte/css/skins/_all-skins.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/themes/adminlte/css/custom.css') }}">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- jQuery 2.2.3 -->


    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jqueryui/jquery-ui.min.js') }}" type="text/javascript"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap-toastr/toastr.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/datepicker/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
   
    @yield('page-header-scripts')
   
</script>
  </head>
<div class="modal fade" id="announcementModal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <h4 class="modal-title text-white" id="announcementTitle"></h4>
            </div>

            <div class="modal-body">
                <p id="announcementMessage"></p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="closeAnnouncement">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@include('components.approve-custody-modal')

<style>
    #announcementModal {
        z-index: 9999;
    }
</style>
<!-- Bottom Sheet Modal -->
<div class="bottom-sheet-overlay" id="surveyBottomSheetOverlay">

    <div class="bottom-sheet" id="surveyBottomSheet">
        <button class="bottom-sheet-close" id="closeSurveyBottomSheet">&times;</button>
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-content">
            <h3 class="bottom-sheet-title">We Value Your Feedback!</h3>
            <p class="bottom-sheet-description">
                Help us improve our services by taking a quick survey. Your feedback is important to us and will help us
                serve you better.
            </p>
            <a href="#" class="bottom-sheet-btn" id="surveyLink">Take Survey</a>
        </div>
    </div>
</div>

<!-- Tools Menu Bottom Sheet -->
<div class="bottom-sheet-overlay" id="toolsBottomSheetOverlay">
    <div class="bottom-sheet" id="toolsBottomSheet">
        <button class="bottom-sheet-close" id="closeToolsBottomSheet">&times;</button>
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-content">
            <h3 class="bottom-sheet-title">Tools</h3>
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                @if($role && in_array($role, ['1', '4', '6', '9', '10']))
                    <!-- <a href="https://erp.whencefinancesystem.com/app" title="comming soon" target="_blank" style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                        <i class="fa fa-cogs" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                        <span style="font-size: 12px;">ERPNext</span>
                    </a> -->
                @endif

                <a target="_blank" href="{{ url('learning') }}" title="Whence Learn"
                    style="text-decoration: none; color: #333; text-align: center; padding: 8px; border-radius: 8px; background: transparent; display: inline-block; transition: all 0.3s;">
                    <img src="{{ asset('images/education.gif') }}" alt="Education"
                        style="width: 36px; height: 36px; display: block; margin: 0 auto 4px;">
                    <span style="font-size: 11px; font-weight: 500;">Whence Learn</span>
                </a>

                <a href="https://meet.google.com" target="_blank"
                    style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                    <img src="{{ asset('anim/conference.gif') }}" alt="Education"
                        style="width: 36px; height: 36px; display: block; margin: 0 auto 4px;">
                    <span style="font-size: 12px;">Google Meet</span>
                </a>

                <a href="https://mail.google.com" target="_blank"
                    style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                    <img src="{{ asset('anim/gmail.gif') }}" alt="Education"
                        style="width: 36px; height: 36px; display: block; margin: 0 auto 4px;">
                    <span style="font-size: 12px;">Gmail</span>
                </a>

                 <a href="#" onclick="openSettingsBottomSheet(event); return false;" style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                    <i class="fa fa-cog" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                     <span style="font-size: 12px;">Settings</span>
                 </a>

                 <a href="{{ url('logout') }}"
                     style="text-decoration: none; color: #fff; text-align: center; padding: 10px; border-radius: 8px; background: #dc3545; transition: background 0.3s;">
                     <i class="fa fa-sign-out" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                      <span style="font-size: 12px;">Logout</span>
                  </a>
              </div>
   </div>
</div>
</div>


@include('components.poa-notification')

@include('components.late-approval-monitor')

<body class="hold-transition sidebar-mini" style="background-color:#000041; color: #000000;">
    <div class="wrapper">

        <header class="main-header">

<!-- START OF CHRISTMAS DECORATIONS -->
                     
<!-- Desktop Header -->
<a id="hide-in-mobile-view"
   href="{{ url('/') }}"
   class="logo whence-christmas-logo">

    <img src="{{ asset('images/w/whence-christmas-logo.png') }}"
         alt="Whence Finance Christmas Logo">

    <span class="logo-name">Whence Finance</span>

    <span class="logo-snow s1">❄</span>
    <span class="logo-snow s2">❅</span>
    <span class="logo-snow s3">❄</span>
    <span class="logo-snow s4">❅</span>
    <span class="logo-snow s5">❄</span>
    <span class="logo-snow s6">❅</span>
</a>

<!-- Mobile Header -->
<div class="mobile-header"
     style="display:none; justify-content:center; align-items:center;
            height:50px; width:100%; position:relative;">

    <a href="{{ url('/') }}"
       class="logo whence-christmas-logo">

        <img src="{{ asset('images/w/whence-christmas-logo.png') }}"
             alt="Whence Finance Christmas Logo">

        <span class="logo-name">Whence Finance</span>

        <span class="logo-snow s1">❄</span>
        <span class="logo-snow s2">❅</span>
        <span class="logo-snow s3">❄</span>
        <span class="logo-snow s4">❅</span>
        <span class="logo-snow s5">❄</span>
        <span class="logo-snow s6">❅</span>
    </a>

    <a href="#" onclick="toggleUserDropdown(event); return false;"
       style="color:#ffffff; position:absolute; right:20px;
              display:flex; align-items:center; justify-content:center;
              width:40px; height:40px; border-radius:8px;
              background:rgba(255,255,255,0.1);
              text-decoration:none; border:none; cursor:pointer;">

        <i class="fa fa-cog" style="font-size:18px;"></i>
    </a>
</div>

<style>
    /* Desktop and mobile logo */
    .whence-christmas-logo {
        position: relative !important;
        display: flex !important;
        align-items: center !important;
        height: 50px !important;
        min-height: 50px !important;
        padding: 0 10px !important;
        overflow: visible !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
        line-height: normal !important;
        isolation: isolate;
    }

    /* Give desktop logo enough room for its text */
    #hide-in-mobile-view.whence-christmas-logo {
       width: 200px !important;
    min-width: 200px !important;
    justify-content: flex-start !important;
    }

    /* Larger image without increasing navbar height */
    .whence-christmas-logo img {
        width: 68px !important;
    height: 68px !important;
        min-width: 62px !important;
        max-width: none !important;
        object-fit: contain !important;
        flex-shrink: 0 !important;
        margin: 0 9px 0 0 !important;
        position: relative;
        z-index: 2;
        filter: drop-shadow(0 0 4px rgba(255,255,255,.4));
    }

    /* Keep company name visible */
    .whence-christmas-logo .logo-name {
        display: inline-block !important;
        visibility: visible !important;
        opacity: 1 !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        position: relative;
        z-index: 2;
    }

    /* Snowflakes are decorative only */
    .whence-christmas-logo .logo-snow {
        position: absolute;
        color: white;
        pointer-events: none;
        z-index: 3;
        opacity: 0;
        animation: logoSnowFall linear infinite;
    }

    .whence-christmas-logo .s1 { left: 8px; top: -5px; font-size: 15px; animation-duration: 4s; }
    .whence-christmas-logo .s2 { left: 48px; top: -12px; font-size: 12px; animation-duration: 5s; animation-delay: 1s; }
    .whence-christmas-logo .s3 { left: 105px; top: -8px; font-size: 16px; animation-duration: 4.5s; animation-delay: 2s; }
    .whence-christmas-logo .s4 { left: 155px; top: -10px; font-size: 12px; animation-duration: 5.5s; animation-delay: .5s; }
    .whence-christmas-logo .s5 { left: 205px; top: -5px; font-size: 15px; animation-duration: 4.8s; animation-delay: 1.5s; }
    .whence-christmas-logo .s6 { left: 230px; top: -10px; font-size: 11px; animation-duration: 5s; animation-delay: 2.5s; }

    @keyframes logoSnowFall {
        0% {
            transform: translateY(-5px) rotate(0deg);
            opacity: 0;
        }
        20% { opacity: .9; }
        80% { opacity: .8; }
        100% {
            transform: translateY(65px) rotate(180deg);
            opacity: 0;
        }
    }

    /* Mobile: preserve the original 50px header */
    @media (max-width: 767px) {
        .mobile-header {
            height: 50px !important;
            min-height: 50px !important;
            max-height: 50px !important;
            position: relative !important;
            overflow: visible !important;
        }

        .mobile-header .whence-christmas-logo {
            height: 50px !important;
            width: auto !important;
            min-width: 0 !important;
            padding: 0 5px !important;
        }

        .mobile-header .whence-christmas-logo img {
             width: 60px !important;
    height: 60px !important;
            min-width: 55px !important;
            margin-right: 5px !important;
        }

        .mobile-header .whence-christmas-logo .logo-name {
            font-size: 12px !important;
        }

        .mobile-header .logo-snow {
            font-size: 11px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .whence-christmas-logo .logo-snow {
            animation: none;
            opacity: .7;
        }
    }
    
</style>

<!-- END OF CHRISTMAS DECORATION -->
            <style>
                /* Desktop header: visible on screens >= 768px */
                @media (min-width: 768px) {
                    .desktop-header {
                        display: block !important;
                    }

                    .mobile-header {
                        display: none !important;
                    }
                }

                /* Mobile header: visible on screens <= 767px */
                @media (max-width: 767px) {
                    .desktop-header {
                        display: none !important;
                    }

                    .mobile-header {
                        display: flex !important;
                    }

                    #hide-in-mobile-view {
                        display: none !important;
                    }
                }

                /* Hide desktop navbar elements on mobile */
                @media (max-width: 767px) {

                    .main-header .navbar>.navbar-custom-menu {
                        display: none !important;
                    }

                    .main-header .navbar {
                        display: flex !important;
                        justify-content: flex-start !important;
                    }

                    .navbar-search .input-group {
                        width: 100% !important;
                    }

                    .navbar-search .input-group-btn,
                    .navbar-search #user-search,
                    .navbar-search .input-group-addon {
                        flex: 1;
                    }
                }
            </style>

            <style>
                /* Hide mobile wrench button on desktop (>= 768px) */
                @media (min-width: 768px) {
                    .mobile-wrench-btn {
                        display: none !important;
                    }
                }

                /* Show mobile wrench button only on mobile (<= 767px) */
                @media (max-width: 767px) {
                    .mobile-wrench-btn {
                        display: flex !important;
                    }
                }
            </style>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top"
                style="background-color:#00a04a; display: flex; justify-content: space-between; align-items: center;">
                <!-- Sidebar toggle button-->
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" style="color: #ffffff;">
                    <span class="sr-only">
                        Toggle navigation
                    </span>
                </a>

                @if($role && in_array($role, ['1', '6', '4', '9', '10']))
                    <!-- Search Bar -->
                    <div class="navbar-search" style="flex: 1; display: flex; justify-content: center; position: relative;">
                        <div class="input-group" style="width: 350px;">
                            <div class="input-group-btn">
                                <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false" id="search-type-btn"
                                    style="border-radius: 25px 0 0 25px; border-right: none; background: #f8f9fa; color: #333; font-weight: bold; margin-top: 0.55%;">
                                    Staff <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu" id="search-type-menu">
                                    <li><a href="#" data-value="staff">Staff</a></li>
                                    <li><a href="#" data-value="client">Client</a></li>
                                </ul>
                            </div>
                            <input type="text" id="user-search" placeholder="Search for staff..." class="form-control"
                                style="border-radius: 0 25px 25px 0; border-left: none; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <span class="input-group-addon"
                                style="border-radius: 0 25px 25px 0; border-left: none; background: transparent; border: none;">
                                <i class="fa fa-search" style="color: #666;"></i>
                            </span>
                        </div>
                        <div id="search-results"
                            style="position: absolute; top: 100%; left: 50%; transform: translateX(-50%); background: white; border: 1px solid #ddd; width: 350px; max-height: 250px; overflow-y: auto; display: none; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-radius: 8px; margin-top: 5px;">
                        </div>
                    </div>
                @else
                    <div class="col-md-10"></div>
                @endif

                <!-- Navbar Right Menu -->
                <div class="navbar-custom-menu">
                
                <!-- Add a Notification  -->
                <a href="#" onclick="toggleNotificationDropdown(event); return false;"
                    style="margin-top:2px; margin-right: 90px; color: #ffffff; position: absolute; right: 70px; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; background: rgba(255,255,255,0.1); text-decoration: none; border: none; cursor: pointer;">
                    <i class="fa fa-bell" style="font-size: 18px;"></i>
                    <span id="notificationBadgeDesk"
                        style="position: absolute; top: -5px; right: -5px; background: #ff4444; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; display: none;">0</span>
                </a>
                <a href="#" id="custodyApprovalIndicator" onclick="return false;"
                    style="margin-top:2px; margin-right: 20px; color: #ffffff; position: absolute; right: 120px; display: none; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 8px; background: rgba(255,193,7,0.9); text-decoration: none; border: none; cursor: pointer;"
                    title="Pending Vehicle Custody Approval">
                    <i class="fa fa-car" style="font-size: 18px;"></i>
                    <span id="custodyApprovalBadge"
                        style="position: absolute; top: -5px; right: -5px; background: #ff4444; color: white; border-radius: 50%; padding: 2px 6px; font-size: 10px; display: none;">0</span>
                </a>
                    <ul class="nav navbar-nav">
                        @if($user)
                            <!-- User Account: style can be found in dropdown.less -->
                            <li class="dropdown user user-menu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-user"></i>
                                    <span class="hidden-xs" style="color: #ffffff;">{{ $user->first_name }}
                                        {{ $user->last_name }}</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <!-- User image -->
                                    <li class="user-header" style="height: auto; padding-bottom: 20px;">
                                        <i class="fa fa-user" style="font-size: 60px"></i>
                                        <p style="color: #000000; margin-bottom: 0;">
                                            {{ $user->first_name }} {{ $user->last_name }}
                                        </p>
                                        <p style="color: #444; font-size: 13px; margin-top: 2px; margin-bottom: 5px;">
                                            <i class="fa fa-briefcase"></i>
                                            {{ $user->roles->first() ? $user->roles->first()->name : 'Staff' }}
                                        </p>
                                        <p style="color: #000000; font-weight: bold; margin-bottom: 5px;">
                                            {{  isset($user->office) ? $user->office->name : ''}}
                                            <small
                                                style="color: #00b30fff;">{{ $user->province ? ' ' . $user->province->name : '' }}
                                                PROVINCE</small>
                                        </p>
                                        <small style="color: #666;">Member since
                                            {{ $user->created_at->format('M. Y') }}</small>
                                    </li>

                                    <!-- External System Links -->
                                    <li class="user-body"
                                        style="padding: 15px; border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
                                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                                            @if($role && in_array($role, ['1', '4', '6', '9', '10']))
                                                <!-- <a href="https://erp.whencefinancesystem.com/app" title="comming soon" target="_blank" style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                                                        <i class="fa fa-cogs" style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                                        <span style="font-size: 12px;">ERPNext</span>
                                                    </a> -->
                                            @endif

                                            <a target="_blank" href="{{ url('learning') }}" title="Whence Learn"
                                                style="text-decoration: none; color: #333; text-align: center; padding: 8px; border-radius: 8px; background: transparent; display: inline-block; transition: all 0.3s;">
                                                <img src="{{ asset('images/education.gif') }}" alt="Education"
                                                    style="width: 36px; height: 36px; display: block; margin: 0 auto 4px;">
                                                <span style="font-size: 11px; font-weight: 500;">Whence Learn</span>
                                            </a>

                                            <a href="https://meet.google.com" target="_blank"
                                                style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                                                <i class="fa fa-video-camera"
                                                    style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                                <span style="font-size: 12px;">Google Meet</span>
                                            </a>

                                            <a href="https://mail.google.com" target="_blank"
                                                style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                                                <i class="fa fa-envelope"
                                                    style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                                <span style="font-size: 12px;">Gmail</span>
                                            </a>


                                            <a href="#" onclick="openSettingsBottomSheet(event); return false;" style="text-decoration: none; color: #333; text-align: center; padding: 10px; border-radius: 8px; background: #f8f9fa; transition: background 0.3s;">
                                                <i class="fa fa-cog"
                                                    style="font-size: 24px; display: block; margin-bottom: 5px;"></i>
                                                <span style="font-size: 12px;">Settings</span>
                                            </a>
                                        </div>
                                    </li>

                                    <!-- Menu Footer-->
                                    <li class="user-footer">
                                        <div class="pull-left">
                                            <a href="{{ url('user/edit_profile') }}"
                                                class="btn btn-default btn-flat">Profile</a>
                                        </div>
                                        <div class="pull-right">
                                            <a href="{{ url('logout') }}" class="btn btn-default btn-flat">logout</a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                </div>

            </nav>
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        @if($user && Sentinel::inRole('client'))
            @include('menu.client')
        @elseif($user && Sentinel::inRole('referral'))
            @include('menu.intern')
        @else
            @include('menu.admin')
        @endif
        <!-- end Left side column. contains the logo and sidebar -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header" style="min-height: 30px">
                <h1>
                    @yield('title')
                </h1>
                <ol class="breadcrumb">
                    <li><a href="{{ url('dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">@yield('title')</li>
                </ol>
            </section>
            <!-- Main content -->
            <section class="content">
                @if(Session::has('flash_notification'))
                    @foreach(session('flash_notification') as $notification)
                        <script>toastr.{{$notification->level }}('{{ $notification->message }}', 'Response Status')</script>
                    @endforeach
                @endif
                @if (isset($msg))
                    <script>
                        toastr.success('{{ $msg }}', 'Success');
                    </script>
                @endif
                @if (isset($error))
                    <script>
                        toastr.error('{{ $error }}', 'Error');
                    </script>
                @endif
                @if (count($errors) > 0)
                    <script>
                        @foreach ($errors->all() as $error)
                            toastr.error('{{ $error }}', 'Validation Error');
                        @endforeach
                    </script>
                @endif
                @php
                    $user = Sentinel::getUser();
                    $showInductionModal = false;
                    $showPolicyModal = false;
                    $showPayrollModal = false;

                    if ($user && request()->route() && request()->route()->getName() !== 'policies.view_policies') {
                        // Induction Check
                        if (!$user->has_seen_induction) {
                            $showInductionModal = true;
                        } else {
                            // Policy Check
                            $showPolicyModal = \App\Models\InductionChecklist::hasCompletedPolicies($user->id);
                        }
                    }


                @endphp
                
                @php
                    $activeQuiz = null;
                    if ($user) {
                        $activeQuiz = \App\Models\PolicyQuiz::where('active', true)
                            ->where('open_date', '<=', now())
                            ->where(function($query) {
                                $query->whereNull('close_date')
                                    ->orWhere('close_date', '>=', now());
                            })
                            ->first();
                    }
                    
                    $hasCompletedQuiz = false;
                    if ($user && $activeQuiz) {
                        $hasCompletedQuiz = \App\Models\PolicyQuizAttempt::where('policy_quiz_id', $activeQuiz->id)
                            ->where('user_id', $user->id)
                            ->whereNotNull('completed_at')
                            ->exists();
                    }
                @endphp
                
                @if($user && $activeQuiz && !$hasCompletedQuiz && !request()->routeIs('policy.quizzes.*'))
                    <div class="alert alert-info" style="margin-bottom: 0; border-radius: 0; background-color: #e8f4f8; border: 1px solid #b8daff;">
                        <strong><i class="fa fa-clipboard"></i> Policy Quiz Available!</strong> 
                        <a href="{{ route('policy.quizzes.start', $activeQuiz->id) }}" class="alert-link" style="font-weight: 500;">
                            Click here to take the "{{ $activeQuiz->title }}" quiz
                        </a>
                        <span class="pull-right" style="font-size: 12px; opacity: 0.7;">(Available for {{ $activeQuiz->time_limit_minutes }} minutes)</span>
                    </div>
                @endif
                
                <!-- Patch Policy Acknowlegment here -->
                @if (
                        $user
                        && $user->role->role_id != 11
                        && $user->salary_details == 0
                        && !request()->routeIs('user.payroll.details')
                        && !in_array($user->id, [2, 3])
                    )
                    <!-- Payroll Details Required Modal 
                     <div id="payrollModal"
                        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 99999; display: flex; align-items: center; justify-content: center; animation: modalFadeIn 0.4s ease-out;">
                        <div
                            style="background: white; padding: 30px; border-radius: 10px; text-align: center; max-width: 500px; width: 90%; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                            <h3 style="margin-bottom: 20px; color: #333;">Payroll Data Submission Required</h3>
                            <p style="margin-bottom: 30px; color: #666;">
                                To support accurate payroll processing and other HR operations, please complete and submit your payroll details.
                                Kindly note that the payroll cycle is approaching its closure, and timely submission is required.
                            </p>
                            <a href="{{ url('user/payroll-details') }}" class="btn btn-primary btn-lg"
                                style="padding: 10px 30px; font-size: 16px;">Submit Details</a>
                        </div>
                    </div> -->
                    <script>
                        document.addEventListener('keydown', function (event) {
                            if (event.key === 'Escape') {
                                event.preventDefault();
                            }
                        });
                    </script>
                @endif
                <!-- Add a banner strip here -->
                @yield('content')
                <!-- @include('partials.induction_checklist_popup') -->
            </section>
            <!-- /.content -->
            <div id="loader-wrapper">
                <div id="loader"></div>
            </div>

            <!-- Mini Preloader Overlay for Link Clicks -->
            <div id="mini-preloader" class="mini-preloader">
                <div class="mini-preloader-spinner"></div>
                <div class="mini-preloader-text">Loading...</div>
            </div>
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer hidden-print">
            <strong>Copyright &copy; {{ date("Y") }}<a href="https://whencegroup.com/" target="_blank">Whence Financial
                    Services</a>.</strong>
            All rights
            reserved.
        </footer>
    </div>
    <!-- ./wrapper -->
     
    @if(session('reset_training_advisor'))
    <script>
        // Reset training advisor closed state on login
        localStorage.setItem('isTrainingAdvisorClosed', 'false');
    </script>
    @endif
    <!-- FastClick -->
    <script src="{{ asset('assets/plugins/fastclick/lib/fastclick.js') }}"></script>
    <script src="{{ asset('assets/plugins/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/moment/js/moment.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/bootstrap-touchspin/bootstrap.touchspin.min.js') }}"
        type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/tinymce/tinymce.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/fancybox/jquery.fancybox.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables.net/js/jquery.dataTables.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/datatables.net-bs/js/dataTables.bootstrap.js')}}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('assets/themes/adminlte/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/vue.js') }}"></script>

    <!-- SlimScroll 1.3.0 -->

    <script>
        jQuery.validator.setDefaults({
            // Different components require proper error label placement
            ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
            highlight: function (element) {
                $(element).closest('.form-group').addClass('has-error');
            },
            unhighlight: function (element) {
                $(element).closest('.form-group').removeClass('has-error');
            },
            errorElement: 'span',
            errorClass: 'help-block',
            errorPlacement: function (error, element) {
                if (element.parent('.input-group').length) {
                    error.insertAfter(element.parent());
                } else {
                    error.insertAfter(element);
                }
            }
        });

        // Configure toastr options
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        var state = 0;


        $(window).on('load', function () {
            $('#loader-wrapper').fadeOut(2000);
        });

    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const url = "https://lms2backend.whencefinancesystem.com/announcement";

            fetch(url)
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json();
                })
                .then(data => {
                    if (!data || !data.title || !data.message || !data.end_date) return;

                    // Convert ISO date to YYYY-MM-DD
                    const endDate = new Date(data.end_date).toISOString().split('T')[0];
                    const today = new Date().toISOString().split('T')[0];

                    // Stop if campaign expired
                    if (today > endDate) return;



                    // Fill modal
                    document.getElementById("announcementTitle").textContent = data.title;
                    document.getElementById("announcementMessage").textContent = data.message;

                    // Show modal
                    $('#announcementModal').modal('show');

                    // Close button
                    document.getElementById("closeAnnouncement").addEventListener("click", function () {
                        $('#announcementModal').modal('hide');
                    });

                })
                .catch(err => {
                    // Silently fail - announcement is not critical
                    console.log("Announcement service unavailable");
            });
        });

    </script>

    @if ($role && in_array($role, ['1', '6', '4']))
        <script src="https://cdn.socket.io/4.7.2/socket.io.min.js"></script>
        <!-- Pusher JS for Laravel WebSockets (local) -->
        <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
        <script src="{{ asset('js/websocket-client.js') }}"></script>
        <script>

            var office = <?php    echo json_encode($office); ?>;
            const socket = io('https://notifications.whencefinancesystem.com');

            socket.on('connect', () => {
                console.log('Connected to Socket.io server', socket.id);
            });

            function showNotification(data) {
                // Play notification sound
                const audio = new Audio('https://www.myinstants.com/media/sounds/cash-register-sound-fx.mp3'); // You can replace this URL with your own sound
                audio.play();

                // Create the container div
                const div = document.createElement('div');
                div.style.cssText = `
                        position: fixed;
                        top: 25px;
                        right: 25px;
                        width: 320px;
                        background: #ffffff;
                        border-radius: 12px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                        overflow: hidden;
                        z-index: 9999;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        color: #333;
                        transform: translateX(150%);
                        opacity: 0;
                        transition: all 0.5s ease;
                    `;

                // Inner content
                div.innerHTML = `
                        <div style="padding: 15px 20px; border-left: 6px solid #007bff;">
                            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700; color: #007bff;">
                                TRANSACTION ALERT 🔔
                            </h4>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Type:</strong> ${data.type || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Amount:</strong> ${data.amount || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Client:</strong> ${data.client || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Added by:</strong> ${data.created_by || 'N/A'}</p>
                            <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
                                <button style="
                                    background: #007bff;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 6px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                ">Close</button>
                            </div>
                        </div>
                    `;

                // Add to document
                document.body.appendChild(div);

                // Slide in animation
                requestAnimationFrame(() => {
                    div.style.transform = "translateX(0)";
                    div.style.opacity = "1";
                });

                // Close button
                div.querySelector('button').addEventListener('click', () => {
                    div.style.transform = "translateX(150%)";
                    div.style.opacity = "0";
                    setTimeout(() => div.remove(), 400);
                });
            }


               function ClientAppNotification(data) {
                // Play notification sound
                const audio = new Audio('https://www.myinstants.com/media/sounds/cash-register-sound-fx.mp3'); // You can replace this URL with your own sound
                audio.play();

                // Create the container div
                const div = document.createElement('div');
                div.style.cssText = `
                        position: fixed;
                        top: 25px;
                        right: 25px;
                        width: 320px;
                        background: #ffffff;
                        border-radius: 12px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                        overflow: hidden;
                        z-index: 9999;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        color: #333;
                        transform: translateX(150%);
                        opacity: 0;
                        transition: all 0.5s ease;
                    `;

                // Inner content
                div.innerHTML = `
                        <div style="padding: 15px 20px; border-left: 6px solid #007bff;">
                            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700; color: #007bff;">
                                CLIENT APP ALERT 🔔
                            </h4>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Type:</strong> ${data.type || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Amount:</strong> ${data.amount || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Client:</strong> ${data.client || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Added by:</strong> ${data.created_by || 'N/A'}</p>
                            <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
                                <button style="
                                    background: #007bff;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 6px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                ">Close</button>
                            </div>
                        </div>
                    `;

                // Add to document
                document.body.appendChild(div);

                // Slide in animation
                requestAnimationFrame(() => {
                    div.style.transform = "translateX(0)";
                    div.style.opacity = "1";
                });

                // Close button
                div.querySelector('button').addEventListener('click', () => {
                    div.style.transform = "translateX(150%)";
                    div.style.opacity = "0";
                    setTimeout(() => div.remove(), 400);
                });
            }



            function showTicketNotification(data) {
                // Play notification sound
                const audio = new Audio('https://www.myinstants.com/media/sounds/cash-register-sound-fx.mp3'); // You can replace this URL with your own sound
                audio.play();

                // Create the container div
                const div = document.createElement('div');
                div.style.cssText = `
                        position: fixed;
                        top: 25px;
                        right: 25px;
                        width: 320px;
                        background: #ffffff;
                        border-radius: 12px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                        overflow: hidden;
                        z-index: 9999;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        color: #333;
                        transform: translateX(150%);
                        opacity: 0;
                        transition: all 0.5s ease;
                    `;

                // Inner content
                div.innerHTML = `
                        <div style="padding: 15px 20px; border-left: 6px solid #007bff;">
                            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700; color: #007bff;">
                                NEW TICKET ALERT 🔔
                            </h4>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Name:</strong> ${data.name || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Type:</strong> ${data.type || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Created by:</strong> ${data.user || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 14px;"><strong>Branch:</strong> ${data.office || 'N/A'}</p>
                            <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
                                <button style="
                                    background: #007bff;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 6px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                ">Close</button>
                            </div>
                        </div>
                    `;

                // Add to document
                document.body.appendChild(div);

                // Slide in animation
                requestAnimationFrame(() => {
                    div.style.transform = "translateX(0)";
                    div.style.opacity = "1";
                });

                // Close button
                div.querySelector('button').addEventListener('click', () => {
                    div.style.transform = "translateX(150%)";
                    div.style.opacity = "0";
                    setTimeout(() => div.remove(), 400);
                });
            }


            function showDepositNotification(data) {
                // Play notification sound
                const audio = new Audio('https://www.myinstants.com/media/sounds/cash-register-sound-fx.mp3');
                audio.play();

                // Create the container div
                const div = document.createElement('div');
                div.style.cssText = `
                        position: fixed;
                        top: 25px;
                        right: 25px;
                        width: 360px;
                        background: #ffffff;
                        border-radius: 12px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                        overflow: hidden;
                        z-index: 9999;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        color: #333;
                        transform: translateX(150%);
                        opacity: 0;
                        transition: all 0.5s ease;
                    `;

                // Format amount with currency
                const formattedAmount = data.amount ? `K ${parseFloat(data.amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}` : 'N/A';

                // Inner content
                div.innerHTML = `
                        <div style="padding: 15px 20px; border-left: 6px solid #28a745;">
                            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700; color: #28a745;">
                                🔔 NEW DEPOSIT ALERT
                            </h4>
                            <p style="margin: 3px 0; font-size: 13px; color: #666;">
                                <strong style="color: #333;">Status:</strong> ${data.type || 'New Deposit requesting approval'}
                            </p>
                            <hr style="margin: 10px 0; border: none; border-top: 1px solid #eee;">
                            <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Created by:</strong> ${data.created_by || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Office ID:</strong> ${data.office_id || 'N/A'}</p>
                            <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Amount:</strong> <span style="color: #28a745; font-weight: 600;">${formattedAmount}</span></p>
                            ${data.deposit ? `
                                <hr style="margin: 10px 0; border: none; border-top: 1px solid #eee;">
                                <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Deposit Type:</strong> ${data.deposit.type || 'N/A'}</p>
                                <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Reference:</strong> ${data.deposit.reference || 'N/A'}</p>
                                <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Method:</strong> ${data.deposit.method || 'N/A'}</p>
                                <p style="margin: 3px 0; font-size: 13px;"><strong style="color: #333;">Date:</strong> ${data.deposit.date || 'N/A'}</p>
                            ` : ''}
                            <div style="display: flex; justify-content: space-between; margin-top: 12px; gap: 8px;">
                                <button class="view-deposits-btn" style="
                                    background: #28a745;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 8px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                    flex: 1;
                                ">View Deposits</button>
                                <button class="close-notification-btn" style="
                                    background: #6c757d;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 8px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                ">Close</button>
                            </div>
                        </div>
                    `;

                // Add to document
                document.body.appendChild(div);

                // Slide in animation
                requestAnimationFrame(() => {
                    div.style.transform = "translateX(0)";
                    div.style.opacity = "1";
                });

                // View Deposits button
                div.querySelector('.view-deposits-btn').addEventListener('click', () => {
                    window.location.href = '/user/branch_deposits' + (data.office_id ? '?office_id=' + data.office_id : '');
                });

                // Close button
                div.querySelector('.close-notification-btn').addEventListener('click', () => {
                    div.style.transform = "translateX(150%)";
                    div.style.opacity = "0";
                    setTimeout(() => div.remove(), 400);
                });

                // Auto-dismiss after 15 seconds
                setTimeout(() => {
                    if (document.body.contains(div)) {
                        div.style.transform = "translateX(150%)";
                        div.style.opacity = "0";
                        setTimeout(() => div.remove(), 400);
                    }
                }, 15000);
            }

            function showNotificationTest(data) {
                // Play notification sound
                const audio = new Audio('https://www.myinstants.com/media/sounds/cash-register-sound-fx.mp3');
                audio.play();

                // Create the container div
                const div = document.createElement('div');
                div.style.cssText = `
                        position: fixed;
                        top: 25px;
                        right: 25px;
                        width: 320px;
                        background: #ffffff;
                        border-radius: 12px;
                        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
                        overflow: hidden;
                        z-index: 9999;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        color: #333;
                        transform: translateX(150%);
                        opacity: 0;
                        transition: all 0.5s ease;
                    `;

                // Inner content
                div.innerHTML = `
                        <div style="padding: 15px 20px; border-left: 6px solid #007bff;">
                            <h4 style="margin: 0 0 8px 0; font-size: 16px; font-weight: 700; color: #007bff;">
                                NOTIFICATION TEST 🔔
                            </h4>
                            <div style="display: flex; justify-content: flex-end; margin-top: 12px;">
                                <button style="
                                    background: #007bff;
                                    color: #fff;
                                    border: none;
                                    border-radius: 6px;
                                    padding: 6px 14px;
                                    font-size: 13px;
                                    cursor: pointer;
                                    transition: background 0.3s ease;
                                ">Close</button>
                            </div>
                        </div>
                    `;

                // Add to document
                document.body.appendChild(div);

                // Slide in animation
                requestAnimationFrame(() => {
                    div.style.transform = "translateX(0)";
                    div.style.opacity = "1";
                });

                // Close button click handler
                const closeNotification = () => {
                    div.style.transform = "translateX(150%)";
                    div.style.opacity = "0";
                    setTimeout(() => div.remove(), 400);
                };

                div.querySelector('button').addEventListener('click', closeNotification);

                // Auto-close after 4 seconds
                setTimeout(closeNotification, 10000);
            }



            socket.on('loan.created', (data) => {
                if (data.office_id == office) {
                    showNotification(data)
                }

            });

            
            socket.on('clientapp.notification', (data) => {
                if (data.office_id == office) {
                    ClientAppNotification(data)
                }

            });


               socket.on('clientapp.notification', (data) => {
                if ("{{ $role }}" === "1") {
                    ClientAppNotification(data)
                }
            });

        

            socket.on('ticket.created', (data) => {
                if ("{{ $role }}" === "1") {
                    showTicketNotification(data)
                }
            });
            
            socket.on('deposit.created', (data) => {
                if ("{{ $role }}" === "1") {
                    showDepositNotification(data)
                }
            });


            socket.on('notification.created', (data) => {
                showNotificationTest()
            });

        </script>
    @endif


    
    @yield('footer-scripts')
    <!-- ChartJS 1.0.1 -->
    <script src="{{ asset('assets/themes/adminlte/js/custom.js') }}">
    </script>


    <!-- Floating SMS Button -->
    @if($role == 1)
        <div id="sms-floating-btn"
            style="position: fixed; bottom: 20px; right: 20px; width: 60px; height: 60px; background: #00a65a; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.3); z-index: 1000; transition: all 0.3s;">
            <i class="fa fa-envelope" style="color: white; font-size: 24px;"></i>
        </div>
    @endif

    @if($role == 1)
        @php
            $offices = App\Models\Office::select('id', 'name')->get();
        @endphp
        <script>
            var offices = @json($offices);
        </script>
    @else
        <script>
            var offices = [];
        </script>
    @endif

    <!-- SMS Modal -->
    <div id="sms-modal"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; align-items: center; justify-content: center; z-index: 1001;">
        <div
            style="background: white; padding: 20px; border-radius: 10px; width: 90%; max-width: 400px; box-shadow: 0 4px 20px rgba(0,0,0,0.3);">
            <h4 style="margin: 0 0 15px 0; color: #333;">Send SMS</h4>
            <form id="sms-form">
                <div style="margin-bottom: 15px;">
                    <label for="sms-type" style="display: block; margin-bottom: 5px; font-weight: bold;">Message
                        Type:</label>
                    <select id="sms-type" name="message_type"
                        style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;"
                        required>
                        <option value="single">Single SMS</option>
                        <option value="overdue">Overdue Reminder</option>
                        <option value="balances">Balances Reminder</option>
                        <option value="repayment_channels">Repayment Channels Reminder</option>
                    </select>
                </div>
                <div id="single-sms-fields">
                    <div style="margin-bottom: 15px;">
                        <label for="sms-phone" style="display: block; margin-bottom: 5px; font-weight: bold;">Phone
                            Number:</label>
                        <input type="text" id="sms-phone" name="phone" placeholder="Enter phone number"
                            style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;"
                            required>
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label for="sms-message"
                            style="display: block; margin-bottom: 5px; font-weight: bold;">Message:</label>
                        <textarea id="sms-message" name="message" placeholder="Enter message" rows="4"
                            style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; resize: vertical;"
                            required></textarea>
                    </div>
                </div>
                <div id="bulk-sms-fields" style="display: none;">
                    <div style="margin-bottom: 10px;">
                        <label for="sms-office"
                            style="display: block; margin-bottom: 5px; font-weight: bold;">Office:</label>
                        <select id="sms-office" name="office_id"
                            style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                            <option value="">Select Office</option>
                        </select>
                    </div>
                    <div id="user-select-loader" style="display: none; margin-top: 10px; text-align: center; padding: 8px 0;">
                        <span style="display: inline-flex; align-items: center; gap: 8px; color: #555; font-size: 13px;">
                            <svg style="animation: sms-spin 0.8s linear infinite; width: 16px; height: 16px;" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" stroke="#ccc" stroke-width="3"/>
                                <path d="M12 2a10 10 0 0 1 10 10" stroke="#00a65a" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                            Loading users...
                        </span>
                    </div>
                    <style>@keyframes sms-spin { to { transform: rotate(360deg); } }</style>
                    <div id="user-select" style="display: none; margin-bottom: 10px;">
                        <label for="sms-user"
                            style="display: block; margin-bottom: 5px; font-weight: bold;">User:</label>
                        <select id="sms-user" name="user_id"
                            style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;">
                            <option value="">Select User</option>
                        </select>
                    </div>
                </div>
                <p class="sample-text" style="display: none; padding:2px;">Dear Customer, this is a reminder that your loan of ZMW 0
                    is overdue. Kindly make your payment to avoid penalties or further legal action. For assistance,
                    contact 0773425477.</p>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" id="sms-cancel"
                        style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer;">Cancel</button>
                    <button type="submit" id="sms-submit"
                        style="padding: 10px 20px; background: #00a65a; color: white; border: none; border-radius: 5px; cursor: pointer;">Send</button>
                </div>
            </form>
            <div id="sms-response" style="margin-top: 15px; display: none;"></div>
        </div>
    </div>

    @include('partials.training_hub_content_pusher')
    <script>
        // SMS Modal Script
        $(document).ready(function () {

            function resetSmsModal() {
                $('#sms-form')[0].reset();
                $('#user-select').hide();
                $('#user-select-loader').hide();
                $('#sms-user').empty().append('<option value="">Select User</option>').removeAttr('required');
                $('#sms-response').hide().empty();
                // Restore to single-SMS defaults
                $('#single-sms-fields').show();
                $('#bulk-sms-fields').hide();
                $('#sms-phone').attr('required', 'required');
                $('#sms-message').attr('required', 'required');
                $('#sms-office').removeAttr('required');
                $('.sample-text').hide();
            }

            $('#sms-floating-btn').on('click', function () {
                $('#sms-modal').css('display', 'flex');
            });

            $('#sms-cancel').on('click', function () {
                $('#sms-modal').hide();
                resetSmsModal();
            });

            $('#sms-modal').on('click', function (e) {
                if (e.target === this) {
                    $(this).hide();
                    resetSmsModal();
                }
            });

            // Populate office dropdown from the already-loaded offices variable
            if (typeof offices !== 'undefined' && offices.length) {
                var $officeSelect = $('#sms-office');
                offices.forEach(function (office) {
                    $officeSelect.append('<option value="' + office.id + '">' + office.name + '</option>');
                });
            }

            // Toggle fields based on message type
            $('#sms-type').on('change', function () {
                var messageType = $(this).val();
                if (messageType === 'overdue' || messageType === 'balances' || messageType === 'repayment_channels') {
                    $('#single-sms-fields').hide();
                    $('#bulk-sms-fields').show();
                    $('#sms-phone').removeAttr('required');
                    $('#sms-message').removeAttr('required');
                    $('#sms-office').attr('required', 'required');
                    if (messageType === 'repayment_channels') {
                        $('.sample-text').text('IMPORTANT NOTICE: All clients are reminded to make payments ONLY through official Company-approved channels, such as WithinHere and designated Company payment lines. Do not send money to personal numbers or individuals claiming to represent the Company. Always pay through verified official channels. Protect your money!').show();
                    } else {
                        $('.sample-text').text('Dear Customer, this is a reminder that your loan of ZMW 0 is overdue. Kindly make your payment to avoid penalties or further legal action. For assistance, contact 0773425477.').show();
                    }
                    // Reset dependent user select when switching type
                    $('#user-select').hide();
                    $('#sms-user').empty().append('<option value="">Select User</option>').removeAttr('required');
                    $('#sms-office').val('');
                } else {
                    $('#single-sms-fields').show();
                    $('#bulk-sms-fields').hide();
                    $('#sms-phone').attr('required', 'required');
                    $('#sms-message').attr('required', 'required');
                    $('#sms-office').removeAttr('required');
                    $('.sample-text').hide();
                    $('#user-select').hide();
                    $('#sms-user').removeAttr('required');
                }
            });

            // Fetch users when an office is selected
            $('#sms-office').on('change', function () {
                var officeId = $(this).val();
                if ($('#sms-type').val() === 'repayment_channels') {
                    $('#user-select').hide();
                    $('#sms-user').val('').removeAttr('required');
                    return;
                }
                if (officeId) {
                    $('#user-select').hide();
                    $('#user-select-loader').show();
                    $('#sms-user').empty().append('<option value="">Select User</option>').removeAttr('required');
                    $('#sms-submit').prop('disabled', true);

                    $.ajax({
                        url: '/api/get-office-users/' + officeId,
                        method: 'GET',
                        success: function (users) {
                            var $userSelect = $('#sms-user');
                            $userSelect.empty()
                                .append($('<option>', { value: '', text: 'Select User', disabled: true, selected: true }))
                                .append($('<option>', { value: 'all', text: 'All Clients in Office' }));
                            if (users.length === 0) {
                                $userSelect.append('<option value="" disabled>No users found</option>');
                            } else {
                                $.each(users, function (i, user) {
                                    $userSelect.append($('<option>', { value: user.id, text: user.name }));
                                });
                            }
                            $userSelect.attr('required', 'required');
                            $('#user-select-loader').hide();
                            $('#user-select').show();
                            $('#sms-submit').prop('disabled', false);
                        },
                        error: function () {
                            $('#user-select-loader').hide();
                            $('#sms-user').empty()
                                .append($('<option>', { value: '', text: 'Unable to load users', disabled: true, selected: true }))
                                .attr('required', 'required');
                            $('#user-select').show();
                            $('#sms-submit').prop('disabled', false);
                            alert('Failed to load users for this office. Please try again.');
                        }
                    });
                } else {
                    $('#user-select-loader').hide();
                    $('#user-select').hide();
                    $('#sms-user').empty().append('<option value="">Select User</option>').removeAttr('required');
                    $('#sms-submit').prop('disabled', false);
                }
            });

            $('#sms-form').on('submit', function (e) {
                e.preventDefault();

                var messageType = $('#sms-type').val();
                var userId      = $('#sms-user').val();
                var formData    = $(this).serialize();
                var url;

                if (messageType === 'single') {
                    url = '/api/send-sms';
                } else if (userId && userId !== 'all') {
                    // User selected — send to that officer's clients only
                    url = '/api/send-officer-sms';
                } else {
                    // "All Clients in Office" — send to the selected office
                    url = '/api/send-bulk-sms';
                }

                $('#sms-response').html('<div style="color: #007bff;"><i class="fa fa-spinner fa-spin"></i> Sending...</div>').show();
                $('#sms-submit').prop('disabled', true);

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            var detail = response.messages_sent !== undefined
                                ? ' (' + response.messages_sent + ' of ' + response.total_loans + ' sent)'
                                : '';
                            $('#sms-response').html('<div style="color: #28a745;"><i class="fa fa-check"></i> SMS sent successfully!' + detail + '</div>');
                            resetSmsModal();
                            setTimeout(function () { $('#sms-modal').hide(); }, 1500);
                        } else {
                            $('#sms-response').html('<div style="color: #dc3545;"><i class="fa fa-times"></i> Error: ' + (response.error || 'Unknown error') + '</div>');
                        }
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send SMS';
                        $('#sms-response').html('<div style="color: #dc3545;"><i class="fa fa-times"></i> Error: ' + msg + '</div>');
                    },
                    complete: function () {
                        $('#sms-submit').prop('disabled', false);
                    }
                });
            });
        });

        $(document).ready(function () {
            var currentSearchType = 'staff';

            function updateSearchType(type) {
                currentSearchType = type;
                var label = type === 'staff' ? 'Staff' : 'Client';
                $('#search-type-btn').html(label + ' <span class="caret"></span>');
                var placeholder = 'Search for ' + (type === 'staff' ? 'staff' : 'clients') + '...';
                $('#user-search').attr('placeholder', placeholder);
            }

            $('#search-type-menu a').on('click', function (e) {
                e.preventDefault();
                var type = $(this).data('value');
                updateSearchType(type);
            });

            updateSearchType('staff'); // Initial

            $('#user-search').on('input', function () {
                var query = $(this).val();
                var url = currentSearchType === 'staff' ? '/user/search' : '/client/search';
                if (query.length > 2) {
                    $.ajax({
                        url: url,
                        method: 'GET',
                        data: { q: query },
                        success: function (data) {
                            var results = $('#search-results');
                            results.empty();
                            if (data.length > 0) {
                                data.forEach(function (item) {
                                    var itemDiv = $('<div class="search-item" style="padding: 12px 15px; border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background 0.2s; color: #333; font-size: 14px;"></div>');
                                    if (currentSearchType === 'staff') {
                                        itemDiv.html('<strong>' + item.first_name + ' ' + item.last_name + '</strong><br><small style="color: #666;">' + item.email + ' | ' + (item.office ? item.office.name : 'No Office') + '</small>');
                                        itemDiv.on('click', function () {
                                            $('#fullscreen-loader').fadeIn(200);
                                            setTimeout(function () {
                                                window.location.href = '/user/' + item.id + '/staff_info';
                                            }, 100);
                                        });
                                    } else {
                                        itemDiv.html('<strong>' + item.first_name + ' ' + item.last_name + '</strong><br><small style="color: #666;">' + item.mobile + ' | ' + (item.office ? item.office.name : 'No Office') + '</small>');
                                        itemDiv.on('click', function () {
                                            $('#fullscreen-loader').fadeIn(200);
                                            setTimeout(function () {
                                                window.location.href = '/client/' + item.id + '/show';
                                            }, 100);
                                        });
                                    }
                                    itemDiv.hover(function () { $(this).css('background', '#f8f9fa'); }, function () { $(this).css('background', 'transparent'); });
                                    results.append(itemDiv);
                                });
                                results.show();
                            } else {
                                results.hide();
                            }
                        }
                    });
                } else {
                    $('#search-results').hide();
                }
            });

            // Hide results when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.navbar-search').length) {
                    $('#search-results').hide();
                }
            });
        });
    </script>

    <!-- Survey Bottom Sheet Modal Script -->
    <script>
        $(document).ready(function () {
            // Get current route name
            var currentRoute = "{{ request()->route()->getName() }}";

            // Check if user has seen survey from server-side
            var hasSeenSurvey = {{ $user && $user->has_seen_survey ? 'true' : 'false' }};
            var role = {{ $role }};

            // Close bottom sheet when clicking close button
            $('#closeSurveyBottomSheet').on('click', function () {
                $('#surveyBottomSheetOverlay').removeClass('active');
                $('#surveyBottomSheet').removeClass('active');
            });

            // Close bottom sheet when clicking overlay
            $('#surveyBottomSheetOverlay').on('click', function (e) {
                if (e.target === this) {
                    $('#surveyBottomSheetOverlay').removeClass('active');
                    $('#surveyBottomSheet').removeClass('active');
                }
            });

            // Update survey link
            $('#surveyLink').attr('href', '{{ route('survey.show') }}');

            // Show survey 2 seconds after page load if user hasn't seen it
            if (!hasSeenSurvey && role !== 11) {
                // setTimeout(function () {
                //     $('#surveyBottomSheetOverlay').addClass('active');
                //     $('#surveyBottomSheet').addClass('active');
                // }, 2000);
            }
        });
    </script>

    
    @if($user && (int) $role === 4)
        <script>
            (function() {
                function runAutolock() {
                    var csrfToken = document.querySelector('meta[name="csrf-token"]');
                    var requestOptions = {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : '',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    };

                    fetch("{{ url('/api/schedule/autolock') }}", requestOptions)
                        .then(function(response) {
                            return response.text();
                        })
                        .then(function(result) {
                            console.log(result);
                        })
                        .catch(function(error) {
                            console.error('Autolock error:', error);
                        });
                }

                document.addEventListener('DOMContentLoaded', function() {
                    // setInterval(runAutolock, 1 * 60 * 1000);
                });
            })();
        </script>
    @endif

    <script>
        function toggleUserDropdown(event) {
            event.preventDefault();
            $('#toolsBottomSheetOverlay').toggleClass('active');
            $('#toolsBottomSheet').toggleClass('active');
        }

        // Close tools bottom sheet when clicking close button
        $('#closeToolsBottomSheet').on('click', function () {
            $('#toolsBottomSheetOverlay').removeClass('active');
            $('#toolsBottomSheet').removeClass('active');
        });

        // Close tools bottom sheet when clicking overlay
        $('#toolsBottomSheetOverlay').on('click', function (e) {
            if (e.target === this) {
                $('#toolsBottomSheetOverlay').removeClass('active');
                $('#toolsBottomSheet').removeClass('active');
            }
        });


    </script>


    @include('components.x-settings-modal')
    @include('components.performance_pusher')
    @include('components.notification')

    @include('components.deposit-payment-blocker')


  
    @if($pendingCollateralApprovals->isNotEmpty())
    <div class="modal fade" id="approveCollateralModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">Approve Collateral</h4>
                </div>
                <div class="modal-body">
                    <p id="approve-collateral-message">Approve Collateral: Accept and approve that Loan Collateral <strong id="approve-collateral-name"></strong> was inspected, vetted and valuated by you. Vetted Valuation: <strong id="approve-collateral-valuation"></strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" id="decline-collateral-btn">Decline</button>
                    <button type="button" class="btn btn-primary" id="accept-collateral-btn">Accept</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($pendingCollateralApprovals->isNotEmpty())
    <script>
        var pendingCollaterals = @json($pendingCollateralApprovals->map(function($c) {
            return ['id' => $c->id, 'name' => $c->name ?? 'unknown', 'vetted_valuation' => $c->vetted_valuation ?? 0];
        }));
        var currentPendingIndex = 0;

        function showApproveCollateralModal() {
            if (currentPendingIndex < pendingCollaterals.length) {
                var item = pendingCollaterals[currentPendingIndex];
                $('#approve-collateral-name').text(item.name);
                $('#approve-collateral-valuation').text(item.vetted_valuation);
                $('#approveCollateralModal').modal('show');
            } else {
                currentPendingIndex = 0;
                location.reload();
            }
        }

        $(document).ready(function() {
            $('#accept-collateral-btn').click(function() {
                if (!pendingCollaterals[currentPendingIndex]) return;
                var collateralId = pendingCollaterals[currentPendingIndex].id;
                $.post('/collateral/' + collateralId + '/vetted-approve', {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function(response) {
                    currentPendingIndex++;
                    showApproveCollateralModal();
                }).fail(function() {
                    currentPendingIndex++;
                    showApproveCollateralModal();
                });
            });

            $('#decline-collateral-btn').click(function() {
                if (!pendingCollaterals[currentPendingIndex]) return;
                var collateralId = pendingCollaterals[currentPendingIndex].id;
                $.post('/collateral/' + collateralId + '/vetted-decline', {
                    _token: $('meta[name="csrf-token"]').attr('content')
                }, function(response) {
                    currentPendingIndex++;
                    showApproveCollateralModal();
                }).fail(function() {
                    currentPendingIndex++;
                    showApproveCollateralModal();
                });
            });

            showApproveCollateralModal();
        });
    </script>
    @endif
    
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($user)
        // Handle custody approval indicator click
        const custodyIndicator = document.getElementById('custodyApprovalIndicator');
        if (custodyIndicator) {
            custodyIndicator.addEventListener('click', function(e) {
                e.preventDefault();
                fetch('/vehicles/vehicle-custody/pending-approval')
                    .then(response => {
                        if (!response.ok) return null;
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.success && data.data && data.data.length > 0) {
                            if (typeof showApproveCustodyModal === 'function') {
                                showApproveCustodyModal(data.data[0]);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error checking custody approvals:', error);
                    });
            });
        }

        // Auto-show modal on page load if there are pending approvals
        fetch('/vehicles/vehicle-custody/pending-approval')
            .then(response => {
                if (!response.ok) return null;
                return response.json();
            })
            .then(data => {
                if (data && data.success && data.data && data.data.length > 0) {
                    // Update badge
                    const badge = document.getElementById('custodyApprovalBadge');
                    const indicator = document.getElementById('custodyApprovalIndicator');
                    if (badge && indicator) {
                        badge.textContent = data.data.length;
                        badge.style.display = 'inline';
                        indicator.style.display = 'flex';
                    }
                    
                    // Show modal for the first pending approval after a short delay
                    setTimeout(function() {
                        if (typeof showApproveCustodyModal === 'function') {
                            showApproveCustodyModal(data.data[0]);
                        }
                    }, 2000);
                }
            })
            .catch(error => {
                console.error('Error checking custody approvals:', error);
            });
        @endif
    });
    </script>



    <!-- @include('components.vacancy-alert-popup') -->
    <!-- @include('components.insurance-alert-popup') -->

    {{-- ── Cash Audit Wizard ─────────────────────────────────────────────
         Shown to Branch Managers (role 4) when the Risk Manager has
         activated the wizard and targeted their specific office.
         The component performs its own guard checks internally.
    ──────────────────────────────────────────────────────────────────── --}}
    @if(isset($role) && (string)$role === '4')
        @include('components.cash-audit-wizard', ['isPreview' => false])
    @endif

    <div id="top-line-loader" style="position:fixed;top:0;left:0;height:3px;width:0;background:#3498db;z-index:99999;transition:width .3s;"></div>
    <script>
    (function(){
        var bar=document.getElementById('top-line-loader');
        document.addEventListener('click',function(e){
            var t=e.target.closest('a');
            if(!t) return;
            var href=t.getAttribute('href');
            if(!href||href.startsWith('#')||href.startsWith('javascript:')||t.target==='_blank') return;
            bar.style.width='70%';
            setTimeout(function(){bar.style.width='100%';},200);
            setTimeout(function(){bar.style.width='0';},600);
        });
    })();
    </script>
    
    <script>
        function fetchPoaNotifications() {
            fetch('/api/poa-notifications')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.count > 0) {
                        showPoaNotification(data.data.count, data.data.url);
                    }
                })
                .catch(error => {
                    console.error('Error fetching POA notifications:', error);
                });
        }

        function showPoaNotification(count, url) {
            const countEl = document.getElementById('poaNotificationCount');
            const linkEl = document.getElementById('poaNotificationLink');
            const overlayEl = document.getElementById('poaNotificationOverlay');
            const slideupEl = document.getElementById('poaNotificationSlideup');

            if (countEl) countEl.textContent = count;
            if (linkEl) linkEl.href = url;

            // Show the notification
            overlayEl.classList.add('active');
            slideupEl.classList.add('active');
        }

        function closePoaNotification() {
            const overlayEl = document.getElementById('poaNotificationOverlay');
            const slideupEl = document.getElementById('poaNotificationSlideup');

            overlayEl.classList.remove('active');
            slideupEl.classList.remove('active');
        }
        
        if (window.IS_POA) {
            fetchPoaNotifications();
        }
    </script>
    
    <script>
        (function() {
            fetch('{{ route("CleanUpController") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).then(function(response) {
                return response.json();
            }).then(function(data) {
                console.log('Loan cleanup completed:', data);
            }).catch(function(error) {
                console.error('Loan cleanup error:', error);
            });
        })();
    </script>
</body>
</html>