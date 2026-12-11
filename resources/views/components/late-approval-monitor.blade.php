<style>
    /* ===== Late approval modals: scoped styling (all selectors tied to the modal IDs) ===== */
    #lateApprovalWarningOverlay, #lateApprovalLockOverlay {
        --la-ink: #0f172a;
        --la-muted: #64748b;
        --la-line: #e8ecf2;
        --la-surface: #f6f8fb;
        --la-amber: #f59e0b;
        --la-amber-deep: #b45309;
        --la-amber-soft: #fff7e6;
        --la-red: #e11d48;
        --la-red-deep: #be123c;
        --la-red-soft: #fff1f3;
        font-family: inherit;
    }
    #lateApprovalWarningOverlay, #lateApprovalLockOverlay {
        background: rgba(15, 23, 42, .55);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
    }

    /* Sheet */
    #lateApprovalWarningSheet.la-sheet, #lateApprovalLockSheet.la-sheet {
        background: #fff;
        border-radius: 28px 28px 0 0;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 -24px 60px rgba(15, 23, 42, .28);
        color: var(--la-ink);
    }
    #lateApprovalWarningSheet.la-sheet::before, #lateApprovalLockSheet.la-sheet::before {
        content: "";
        display: block;
        height: 5px;
        width: 100%;
    }
    #lateApprovalWarningSheet.la-sheet::before { background: linear-gradient(90deg, #fbbf24, var(--la-amber), #f97316); }
    #lateApprovalLockSheet.la-sheet::before    { background: linear-gradient(90deg, #fb7185, var(--la-red), var(--la-red-deep)); }

    .la-sheet .bottom-sheet-handle {
        width: 44px; height: 5px; border-radius: 999px;
        background: #d5dbe5 !important;
        margin: 12px auto 4px;
    }
    .la-sheet .bottom-sheet-content {
        padding: 12px 28px 28px;
    }

    /* Close button */
    #lateApprovalWarningSheet .bottom-sheet-close {
        position: absolute; top: 18px; right: 18px; z-index: 2;
        width: 34px; height: 34px; padding: 0;
        border: 0; border-radius: 50%;
        background: var(--la-surface); color: var(--la-muted);
        font-size: 22px; line-height: 34px; text-align: center;
        cursor: pointer; transition: background .15s, color .15s;
    }
    #lateApprovalWarningSheet .bottom-sheet-close:hover { background: #e9edf3; color: var(--la-ink); }

    /* Header */
    .la-header { display: flex; align-items: center; gap: 14px; margin-bottom: 14px; }
    .la-badge {
        flex: none; width: 48px; height: 48px; border-radius: 14px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 22px;
    }
    .la-badge--warn { background: var(--la-amber-soft); color: var(--la-amber); box-shadow: inset 0 0 0 1px #fde7b0; }
    .la-badge--lock { background: var(--la-red-soft); color: var(--la-red); box-shadow: inset 0 0 0 1px #ffd3da; position: relative; }
    .la-badge--lock::after {
        content: ""; position: absolute; inset: -1px; border-radius: 14px;
        border: 2px solid var(--la-red); opacity: 0;
        animation: laPulse 2.4s ease-out infinite;
    }
    @keyframes laPulse {
        0%   { transform: scale(1);    opacity: .55; }
        70%  { transform: scale(1.35); opacity: 0; }
        100% { transform: scale(1.35); opacity: 0; }
    }
    @media (prefers-reduced-motion: reduce) { .la-badge--lock::after { animation: none; } }

    #lateApprovalWarningSheet .bottom-sheet-title,
    #lateApprovalLockSheet .bottom-sheet-title {
        margin: 0; padding: 0; font-size: 20px; font-weight: 700;
        letter-spacing: -.01em; line-height: 1.25; color: var(--la-ink);
        display: block;
    }
    .la-kicker { display: block; margin-top: 2px; font-size: 13px; font-weight: 500; color: var(--la-muted); }

    /* Description + count pill */
    #lateApprovalWarningSheet .bottom-sheet-description,
    #lateApprovalLockSheet .bottom-sheet-description {
        margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #334155;
    }
    #lateApprovalCount, #lockApprovalCount {
        display: inline-block; min-width: 26px; padding: 1px 9px;
        border-radius: 999px; text-align: center; font-weight: 700; font-size: 14px;
        font-variant-numeric: tabular-nums;
    }
    #lateApprovalCount { background: var(--la-amber-soft); color: var(--la-amber-deep); }
    #lockApprovalCount { background: var(--la-red-soft);  color: var(--la-red-deep); }

    /* Lists (JS injects <ul><li> with inline styles, so these use !important) */
    #lateApprovalList, #lockApprovalList {
        max-height: 230px; overflow-y: auto; margin: 0 0 20px;
        padding: 2px; background: var(--la-surface);
        border: 1px solid var(--la-line); border-radius: 16px;
        font-size: 13px; text-align: left; scrollbar-width: thin;
    }
    #lateApprovalList ul, #lockApprovalList ul { list-style: none; margin: 0 !important; padding: 0 !important; }
    #lateApprovalList li, #lockApprovalList li {
        margin: 0 0 6px !important; padding: 10px 12px 10px 14px !important;
        background: #fff !important; border: 1px solid var(--la-line);
        border-left-width: 4px !important; border-radius: 12px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        line-height: 1.45; color: var(--la-ink);
    }
    #lateApprovalList li:last-child, #lockApprovalList li:last-child { margin-bottom: 0 !important; }
    #lateApprovalList li { border-left-color: var(--la-amber) !important; }
    #lockApprovalList li { border-left-color: var(--la-red) !important; }
    #lateApprovalList li strong, #lockApprovalList li strong { font-weight: 600; font-size: 14px; }
    #lateApprovalList li small, #lockApprovalList li small { display: block; margin-top: 2px; }
    #lateApprovalList li a, #lockApprovalList li a {
        color: var(--la-muted) !important; text-decoration: none; word-break: break-all;
    }
    #lateApprovalList li a:hover, #lockApprovalList li a:hover { color: var(--la-ink) !important; text-decoration: underline; }
    #lateApprovalList > p, #lockApprovalList > p { margin: 0; padding: 14px; text-align: center; }

    /* Warning list container (lock list is tinted red) */
    #lockApprovalList { background: var(--la-red-soft); border-color: #ffd3da; }

    /* Buttons */
    .la-actions { display: flex; gap: 10px; justify-content: flex-end; flex-wrap: wrap; }
    .la-actions .bottom-sheet-btn {
        border: 0; border-radius: 12px; padding: 12px 20px;
        font-size: 14px; font-weight: 600; cursor: pointer;
        transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
    }
    .la-actions .bottom-sheet-btn:active { transform: translateY(1px); }
    #viewLateApprovalsBtn {
        background: linear-gradient(135deg, #fbbf24, var(--la-amber)) !important;
        color: #422006 !important;
        box-shadow: 0 6px 16px rgba(245, 158, 11, .35);
    }
    #viewLateApprovalsBtn:hover { box-shadow: 0 8px 20px rgba(245, 158, 11, .45); }
    #dismissLateApprovalWarning {
        background: var(--la-surface) !important; color: #475569 !important;
        box-shadow: inset 0 0 0 1px var(--la-line);
    }
    #dismissLateApprovalWarning:hover { background: #eaeef4 !important; }
    .la-actions .bottom-sheet-btn:focus-visible,
    #lateApprovalWarningSheet .bottom-sheet-close:focus-visible {
        outline: 3px solid rgba(59, 130, 246, .45); outline-offset: 2px;
    }

    /* Lock modal specifics */
    #lateApprovalLockSheet .la-header { flex-direction: column; text-align: center; gap: 12px; margin-bottom: 12px; }
    #lateApprovalLockSheet .la-badge { width: 60px; height: 60px; border-radius: 18px; font-size: 28px; }
    #lateApprovalLockSheet .la-badge--lock::after { border-radius: 18px; }
    #lateApprovalLockSheet .bottom-sheet-description { text-align: center; max-width: 440px; margin-left: auto; margin-right: auto; }

    .la-penalty-summary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 16px;
        margin: 16px 0 20px;
        padding: 16px 20px;
        background: linear-gradient(135deg, #fef2f2 0%, #fff5f5 100%);
        border: 1px solid #fecaca;
        border-radius: 12px;
    }
    .la-penalty-item { display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .la-penalty-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #7f1d1d;
    }
    .la-penalty-value {
        font-size: 22px;
        font-weight: 800;
        color: #dc2626;
        line-height: 1.2;
    }
    .la-penalty-divider {
        width: 1px;
        height: 40px;
        background: #fecaca;
    }

    .la-lock-note {
        display: flex; align-items: flex-start; gap: 10px; margin: 0 !important;
        padding: 12px 14px; border-radius: 12px; text-align: left;
        background: var(--la-surface); border: 1px dashed #cbd5e1;
        font-size: 12.5px !important; line-height: 1.5; color: var(--la-muted) !important;
    }
    .la-lock-note i { margin-top: 2px; color: var(--la-red); }

    @media (min-width: 640px) {
        .la-sheet .bottom-sheet-content { padding: 16px 36px 32px; }
    }
    @media (max-width: 480px) {
        .la-actions { flex-direction: column-reverse; }
        .la-actions .bottom-sheet-btn { width: 100%; }
    }
</style>

<!-- Late Approval Warning Modal (18:30) -->
<div class="bottom-sheet-overlay" id="lateApprovalWarningOverlay">
    <div class="bottom-sheet la-sheet" id="lateApprovalWarningSheet">
        <button class="bottom-sheet-close" id="closeLateApprovalWarning" aria-label="Close">&times;</button>
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-content">
            <div class="la-header">
                <span class="la-badge la-badge--warn"><i class="fa fa-exclamation-triangle"></i></span>
                <div>
                    <h3 class="bottom-sheet-title">Late Approval Warning</h3>
                    <span class="la-kicker">Action needed before end of day</span>
                </div>
            </div>
            <p class="bottom-sheet-description">
                You have <strong id="lateApprovalCount">0</strong> pending approval(s) that require your attention before end of day.
            </p>
            <div id="lateApprovalList">
                <!-- Pending approvals will be listed here -->
            </div>
            <div class="la-actions">
                <button class="bottom-sheet-btn" id="dismissLateApprovalWarning">
                    Dismiss
                </button>
                <button class="bottom-sheet-btn" id="viewLateApprovalsBtn">
                    View Pending Approvals
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Late Approval Lock Modal (18:45) - Cannot be dismissed -->
<div class="bottom-sheet-overlay" id="lateApprovalLockOverlay">
    <div class="bottom-sheet la-sheet" id="lateApprovalLockSheet" style="max-height: 90vh;">
        <div class="bottom-sheet-handle"></div>
        <div class="bottom-sheet-content">
            <div class="la-header">
                <span class="la-badge la-badge--lock"><i class="fa fa-lock"></i></span>
                <div>
                    <h3 class="bottom-sheet-title">Approvals Required — Access Locked</h3>
                    <span class="la-kicker">Action required immediately</span>
                </div>
            </div>

            <div class="la-penalty-summary" role="region" aria-label="Penalty summary">
                <div class="la-penalty-item">
                    <span class="la-penalty-label">Lock Count</span>
                    <span class="la-penalty-value" id="lockCountValue">0</span>
                </div>
                <div class="la-penalty-divider" aria-hidden="true"></div>
                <div class="la-penalty-item">
                    <span class="la-penalty-label">Outstanding Penalty</span>
                    <span class="la-penalty-value" id="penaltyAmountValue">K0.00</span>
                </div>
            </div>

            <div class="la-status-banner" style="margin-bottom: 16px; padding: 12px 16px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; display: flex; align-items: flex-start; gap: 10px;">
                <i class="fa fa-exclamation-circle" style="color: #dc2626; margin-top: 2px; flex-shrink: 0;"></i>
                <div style="flex: 1;">
                    <p style="margin: 0 0 4px; font-size: 15px; font-weight: 600; color: #991b1b;">
                        The daily approval cut-off of 18:45 has elapsed. <strong id="lockApprovalCount">0</strong> pending approvals are currently outstanding.
                    </p>
                    <p style="margin: 0; font-size: 13.5px; color: #7f1d1b;">
                        Please submit an explanation to the Risk Manager for review and resolution of this access restriction.
                    </p>
                </div>
            </div>

            <div class="la-reason-section" style="margin-top: 16px; padding: 16px; background: var(--la-surface); border: 1px solid var(--la-line); border-radius: 12px;">
                <label for="lateApprovalReason" style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;">
                    Reason for Delayed Approval
                </label>
                <textarea id="lateApprovalReason" class="form-control" rows="3" placeholder="Explain why approvals were not completed by 18:45..." style="font-size: 14px; border-radius: 8px; border: 1px solid #d1d5db; padding: 10px 12px; width: 100%; box-sizing: border-box;"></textarea>
                <div style="display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                    <button type="button" id="lateApprovalReasonSend" class="btn btn-primary btn-sm" style="border-radius: 8px; font-weight: 600; padding: 10px 20px;">
                        <i class="fa fa-paper-plane" style="margin-right: 6px;"></i> Submit Explanation
                    </button>
                    <button type="button" id="lateApprovalReasonRefresh" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px; font-weight: 600; padding: 10px 20px; border-color: #d1d5db; color: #374151;">
                        <i class="fa fa-refresh" style="margin-right: 6px;"></i> Refresh Status
                    </button>
                </div>
                <div id="lateApprovalReasonSent" style="display: none; margin-top: 10px; padding: 10px 12px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; color: #065f46; font-size: 13px; font-weight: 500;">
                    <i class="fa fa-check-circle" style="margin-right: 6px;"></i> Reason submitted to Risk Manager.
                </div>
            </div>

            <div style="margin-top: 16px;">
                <h4 style="font-size: 14px; font-weight: 600; color: #1f2937; margin: 0 0 10px; display: flex; align-items: center; gap: 8px;">
                    <i class="fa fa-list" style="color: #6b7280;"></i> Outstanding Pending Approvals
                </h4>
                <div id="lockApprovalList" style="min-height: 80px;">
                    <p style="text-align: center; color: #9ca3af; font-size: 14px; padding: 20px; margin: 0;">Loading pending approvals…</p>
                </div>
            </div>

            <div class="la-lock-note" style="margin-top: 20px; display: flex; align-items: flex-start; gap: 10px; padding: 14px 16px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 12px;">
                <i class="fa fa-info-circle" style="color: #f59e0b; margin-top: 2px; flex-shrink: 0;"></i>
                <span style="font-size: 13px; line-height: 1.55; color: #78350f;">
                    <strong>This modal cannot be dismissed.</strong> Access remains locked until the penalty is paid in full <strong>and</strong> all pending approvals are completed.
                </span>
            </div>
        </div>
    </div>
</div>
<!-- in_array($user->office_id, [18]) -->
@if($user && (int) $role === 4)
<script>
    (function() {
        // Configuration
        const WARNING_TIME = '18:00';  // 6:00 PM - Warning modal
        const LOCK_TIME = '18:45';      // 6:45 PM - Lock modal
        const STOP_TIME = '23:58';      // 11:58 PM - Stop running monitor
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

        // Helper: Check if we're in the monitoring window (18:00 - 23:58)
        function isInMonitoringWindow() {
            const current = getCurrentTime();
            return isTimePastOrEqual(current, WARNING_TIME) && current < STOP_TIME;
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
            if (data.is_locked !== true) {
                // No active lock and no pending approvals, don't show lock modal
                return;
            }

            const count = data.total_count || 0;
            const pages = data.pending_pages || [];
            
            document.getElementById('lockApprovalCount').textContent = count;
            document.getElementById('lockApprovalList').innerHTML = formatApprovalList(pages);
            
            // Update penalty and lock count display
            const lockCount = data.lockout_count || 0;
            const penaltyAmount = data.penalty_amount || 0;
            document.getElementById('lockCountValue').textContent = lockCount;
            document.getElementById('penaltyAmountValue').textContent = 'K' + Number(penaltyAmount).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            $('#lateApprovalLockOverlay').addClass('active');
            $('#lateApprovalLockSheet').addClass('active');
            
            // Record lockout in database (only once per day per branch)
            // try {
            //     const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            //     await fetch('/api/late-approval-record-lockout', {
            //         method: 'POST',
            //         headers: {
            //             'Content-Type': 'application/json',
            //             'X-CSRF-TOKEN': csrfToken,
            //             'Accept': 'application/json'
            //         },
            //         credentials: 'same-origin'
            //     });
            // } catch (error) {
            //     console.error('Failed to record lockout:', error);
            // }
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
        // Run during monitoring window (18:00 - 23:58) for warning/lock triggers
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

            // Lock modal: Send Reason button
            $(document).on('click', '#lateApprovalReasonSend', function() {
                const $section = $('.la-reason-section');
                const $sent = $('#lateApprovalReasonSent');
                const reason = $('#lateApprovalReason').val().trim();
                
                if (!reason) {
                    alert('Please enter a reason before sending.');
                    return;
                }
                
                $section.find('textarea, button').prop('disabled', true);
                $(this).html('<i class="fa fa-spinner fa-spin"></i> Sending...');
                
                // Simulate API call - replace with actual endpoint when available
                setTimeout(function() {
                    $section.find('textarea').hide();
                    $section.find('button').hide();
                    $sent.show();
                }, 800);
            });

            // Lock modal: Refresh Status button
            $(document).on('click', '#lateApprovalReasonRefresh', function() {
                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Refreshing...');
                runLateApprovalMonitor();
                setTimeout(function() {
                    $btn.prop('disabled', false).html('<i class="fa fa-refresh"></i> Refresh Status');
                }, 1500);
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