<!-- Late Approval Warning Modal (18:30) -->
<div class="bottom-sheet-overlay" id="lateApprovalWarningOverlay">
    <div class="bottom-sheet" id="lateApprovalWarningSheet">
        <button class="bottom-sheet-close" id="closeLateApprovalWarning">&times;</button>
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-content">
            <h3 class="bottom-sheet-title" style="color: #ffc107; display: flex; align-items: center; gap: 10px;">
                <i class="fa fa-exclamation-triangle"></i> Late Approval Warning
            </h3>
            <p class="bottom-sheet-description" style="color: #333;">
                You have <strong id="lateApprovalCount">0</strong> pending approval(s) that require your attention before end of day.
            </p>
            <div id="lateApprovalList" style="max-height: 200px; overflow-y: auto; margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 8px; font-size: 13px;">
                <!-- Pending approvals will be listed here -->
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button class="bottom-sheet-btn" id="viewLateApprovalsBtn" style="background: #ffc107; color: #333;">
                    View Pending Approvals
                </button>
                <button class="bottom-sheet-btn" id="dismissLateApprovalWarning" style="background: #6c757d;">
                    Dismiss
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Late Approval Lock Modal (18:45) - Cannot be dismissed -->
<div class="bottom-sheet-overlay" id="lateApprovalLockOverlay">
    <div class="bottom-sheet" id="lateApprovalLockSheet" style="max-height: 90vh;">
        <div class="bottom-sheet-handle" style="background: #dc3545;"></div>
        <div class="bottom-sheet-content" style="text-align: center;">
            <h3 class="bottom-sheet-title" style="color: #dc3545; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <i class="fa fa-lock"></i> Approvals Required - Access Locked
            </h3>
            <p class="bottom-sheet-description" style="color: #333; font-size: 15px;">
                It is past 18:45 and you still have <strong id="lockApprovalCount">0</strong> pending approval(s). 
                You must complete these approvals before continuing.
            </p>
            <div id="lockApprovalList" style="max-height: 250px; overflow-y: auto; margin: 20px 0; padding: 15px; background: #fff3f3; border-radius: 8px; border: 1px solid #f5c6cb; font-size: 13px; text-align: left;">
                <!-- Pending approvals will be listed here -->
            </div>
    
            <p style="margin-top: 15px; font-size: 12px; color: #999;">
                This modal cannot be dismissed until penalty is fully paid for and all pending approvals are completed.
            </p>
        </div>
    </div>
</div>

@if($user && (int) $role === 4)
<script>
    (function() {
        // Configuration
        const WARNING_TIME = '15:33';  // 6:00 PM - Warning modal
        const LOCK_TIME = '15:35';      // 6:45 PM - Lock modal
        const CHECK_INTERVAL = 60000;   // Check every minute
        const API_URL = '/api/late-approval-monitor';
        
        // localStorage keys
        const STORAGE_KEYS = {
            WARNING_SHOWN: 'lateApprovalWarningShown',
            LAST_CHECK_DATE: 'lateApprovalLastCheckDate',
            PENDING_DATA: 'lateApprovalPendingData'
        };

        // Helper: Get current time in HH:MM format
        function getCurrentTime() {
            const now = new Date();
            return now.getHours().toString().padStart(2, '0') + ':' + 
                   now.getMinutes().toString().padStart(2, '0');
        }

        // Helper: Compare time strings (HH:MM)
        function isTimePastOrEqual(current, target) {
            return current >= target;
        }

        // Helper: Check if we're in the monitoring window (18:30 - 19:00)
        function isInMonitoringWindow() {
            const current = getCurrentTime();
            return isTimePastOrEqual(current, WARNING_TIME) && current < '19:00';
        }

        // Helper: Check if it's a new day (reset daily flags) - DISABLED: only reset on unlock
        function isNewDay() {
            return false; // Never auto-reset; only reset when explicitly unlocked via Risk Dashboard
        }

        // Helper: Reset daily flags (called from Risk Dashboard unlock)
        function resetDailyFlags() {
            const today = new Date().toDateString();
            localStorage.setItem(STORAGE_KEYS.LAST_CHECK_DATE, today);
            localStorage.removeItem(STORAGE_KEYS.WARNING_SHOWN);
            localStorage.removeItem(STORAGE_KEYS.PENDING_DATA);
        }

        // Expose reset function globally so Risk Dashboard can call it
        window.resetLateApprovalFlags = resetDailyFlags;

        // Helper: Format approval list for display
        function formatApprovalList(pages) {
            if (!pages || pages.length === 0) return '<p style="color: #999;">No pending approvals</p>';
            let html = '<ul style="margin: 0; padding-left: 20px;">';
            pages.forEach(page => {
                html += `<li style="margin-bottom: 8px; padding: 8px; background: white; border-radius: 4px; border-left: 3px solid #00a65a;">
                    <strong>${page.name}</strong> - ${page.count} pending
                    <br><small style="color: #666;"><a href="${page.url}" style="color: #00a65a;">${page.url}</a></small>
                </li>`;
            });
            html += '</ul>';
            return html;
        }

        // Show warning modal (18:30)
        function showWarningModal(data) {
            // Don't show warning if there's already an active lock
            if (data.is_locked === true) {
                return;
            }
            // if (localStorage.getItem(STORAGE_KEYS.WARNING_SHOWN) === 'true') {
            //     return; // Already shown today
            // }

            const count = data.total_count || 0;
            const pages = data.pending_pages || [];
            
            document.getElementById('lateApprovalCount').textContent = count;
            document.getElementById('lateApprovalList').innerHTML = formatApprovalList(pages);
            
            $('#lateApprovalWarningOverlay').addClass('active');
            $('#lateApprovalWarningSheet').addClass('active');
            
            localStorage.setItem(STORAGE_KEYS.WARNING_SHOWN, 'true');
            localStorage.setItem(STORAGE_KEYS.PENDING_DATA, JSON.stringify(data));
        }

        // Show lock modal (18:45) - cannot be dismissed
        async function showLockModal(data) {
            // Check server-side lock status instead of localStorage
            console.log('3. Late Approval Monitor Data:', data);
            
            // Show lock modal if there's an active lock OR pending approvals at 18:45
            if (data.is_locked !== true && data.has_pending !== true) {
                // No active lock and no pending approvals, don't show lock modal
                return;
            }

            const count = data.total_count || 0;
            const pages = data.pending_pages || [];
            
            document.getElementById('lockApprovalCount').textContent = count;
            document.getElementById('lockApprovalList').innerHTML = formatApprovalList(pages);
            
            $('#lateApprovalLockOverlay').addClass('active');
            $('#lateApprovalLockSheet').addClass('active');
            
            // Record lockout in database (only once per day per branch)
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                await fetch('/api/late-approval-record-lockout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });
            } catch (error) {
                console.error('Failed to record lockout:', error);
            }
        }

        // Check late approvals via API
        async function checkLateApprovals() {
            try {
                const response = await fetch(API_URL, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });
                
                if (!response.ok) {
                    const errorText = await response.text();
                    console.error('API error response:', errorText);
                    throw new Error('API request failed: ' + response.status);
                }
                
                const result = await response.json();
                return result.data;
            } catch (error) {
                console.error('Error checking late approvals:', error);
                return null;
            }
        }

        // Main monitoring function
        async function runLateApprovalMonitor() {
            // Only run during monitoring window (18:00 - 19:00) for warning/lock triggers
            // But also check for existing lock outside window
            const inWindow = isInMonitoringWindow();

            const data = await checkLateApprovals();
            console.log('1. Late Approval Monitor Data:', data);
            if (!data) {
                return;
            }

            // If there's an active lock in database, always show lock modal (persists across days)
            console.log('2. Late Approval Monitor Data:', data);
            if (data.is_locked === true) {
                showLockModal(data);
                return;
            }

            // No active lock - only show modals during monitoring window
            if (!inWindow) {
                // Outside window and no lock - hide any modals
                $('#lateApprovalWarningOverlay').removeClass('active');
                $('#lateApprovalWarningSheet').removeClass('active');
                $('#lateApprovalLockOverlay').removeClass('active');
                $('#lateApprovalLockSheet').removeClass('active');
                return;
            }

            // Inside monitoring window but no active lock
            if (!data.has_pending) {
                // No pending approvals - hide modals
                $('#lateApprovalWarningOverlay').removeClass('active');
                $('#lateApprovalWarningSheet').removeClass('active');
                $('#lateApprovalLockOverlay').removeClass('active');
                $('#lateApprovalLockSheet').removeClass('active');
                return;
            }

            const currentTime = getCurrentTime();
            
            // Show warning modal at 18:30
            if (isTimePastOrEqual(currentTime, WARNING_TIME) && 
                !isTimePastOrEqual(currentTime, LOCK_TIME)) {
                showWarningModal(data);
            }
            
            // Show lock modal at 18:45
            if (isTimePastOrEqual(currentTime, LOCK_TIME)) {
                showLockModal(data);
            }
        }

        // Event handlers for warning modal
        $(document).ready(function() {
            // View approvals button
            $('#viewLateApprovalsBtn').on('click', function() {
                window.location.href = '/loan/transaction_approvals';
            });

            // Dismiss warning button
            $('#dismissLateApprovalWarning').on('click', function() {
                $('#lateApprovalWarningOverlay').removeClass('active');
                $('#lateApprovalWarningSheet').removeClass('active');
            });

            // Close warning modal on overlay click
            $('#lateApprovalWarningOverlay').on('click', function(e) {
                if (e.target === this) {
                    $('#lateApprovalWarningOverlay').removeClass('active');
                    $('#lateApprovalWarningSheet').removeClass('active');
                }
            });

            // Refresh lock check button
            $('#refreshLockCheckBtn').on('click', function() {
                runLateApprovalMonitor();
            });

            // Close lock modal on overlay click - DISABLED (cannot dismiss)
            // $('#lateApprovalLockOverlay').on('click', function(e) {
            //     if (e.target === this) {
            //         // Do nothing - cannot dismiss lock modal
            //     }
            // });
        });

        // Run initial check
        document.addEventListener('DOMContentLoaded', function() {
            runLateApprovalMonitor();
            
            // Set up interval to check every minute - runs continuously
            // The check function itself handles time window logic
            setInterval(runLateApprovalMonitor, CHECK_INTERVAL);
        });

        // Also check when page becomes visible (tab focus)
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                runLateApprovalMonitor();
            }
        });

    })();
</script>
@endif