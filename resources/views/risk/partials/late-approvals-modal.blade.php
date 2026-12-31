{{-- Late Approvals Modal --}}
<div class="modal fade" id="lateApprovalsModal" tabindex="-1" role="dialog" aria-labelledby="lateApprovalsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#e67e22 0%,#d35400 100%);color:#fff;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="lateApprovalsModalLabel">
                    <i class="fa fa-exclamation-triangle me-2"></i>Late Approvals
                </h4>
            </div>
            <div class="modal-body" style="padding:0;">
                {{-- Tab nav --}}
                <div style="display:flex;border-bottom:2px solid #f0f0f0;background:#fff;">
                    <button type="button" class="la-tab-btn active" data-tab="locked"
                        style="flex:1;padding:12px 16px;border:none;background:transparent;font-size:13px;font-weight:600;color:#e67e22;border-bottom:2px solid #e67e22;margin-bottom:-2px;cursor:pointer;">
                        <i class="fa fa-lock" style="margin-right:5px;"></i>Locked Branches
                    </button>
                    <button type="button" class="la-tab-btn" data-tab="today"
                        style="flex:1;padding:12px 16px;border:none;background:transparent;font-size:13px;font-weight:600;color:#9ca3af;border-bottom:2px solid transparent;margin-bottom:-2px;cursor:pointer;">
                        <i class="fa fa-clock-o" style="margin-right:5px;"></i>Today Approvals
                        <span id="todayApprovalsBadge" style="display:none;background:#e67e22;color:#fff;font-size:10px;font-weight:700;padding:1px 6px;border-radius:20px;margin-left:4px;"></span>
                    </button>
                </div>
                {{-- Tab panels --}}
                <div style="max-height:65vh;overflow-y:auto;padding:16px;">
                    <div id="la-panel-locked">
                        <form id="la-manual-lock-form" style="padding:14px;margin-bottom:16px;background:#fffaf3;border:1px solid #f5d6b3;border-radius:8px;">
                            <div style="font-size:13px;font-weight:700;color:#374151;margin-bottom:10px;">
                                <i class="fa fa-plus-circle" style="color:#e67e22;margin-right:5px;"></i>Add a branch lockout
                            </div>
                            <div style="display:flex;align-items:flex-end;gap:10px;flex-wrap:wrap;">
                                <div style="flex:1;min-width:180px;">
                                    <label for="la-manual-lock-office" style="font-size:12px;color:#6b7280;">Office</label>
                                    <select id="la-manual-lock-office" name="office_id" class="form-control" required>
                                        <option value="">Select office</option>
                                        @foreach($offices as $office)
                                            <option value="{{ $office->id }}">{{ $office->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="width:170px;">
                                    <label for="la-manual-lock-month" style="font-size:12px;color:#6b7280;">Month</label>
                                    <input id="la-manual-lock-month" name="month" type="month" class="form-control"
                                           value="{{ now()->format('Y-m') }}" required>
                                </div>
                                <button type="submit" class="btn btn-warning" style="color:#fff;background:#e67e22;border-color:#e67e22;">
                                    <i class="fa fa-lock"></i> Add Lockout
                                </button>
                            </div>
                            <div style="font-size:11px;color:#9ca3af;margin-top:8px;">Penalty is calculated automatically from the branch's lockout count.</div>
                            <div id="la-manual-lock-message" role="status" style="display:none;margin-top:10px;font-size:12px;"></div>
                        </form>
                        <div id="lateApprovalsContent">
                            <div class="text-center text-muted py-5">
                                <i class="fa fa-spinner fa-spin fa-2x mb-3"></i>
                                <p>Loading late approvals data...</p>
                            </div>
                        </div>
                    </div>
                    <div id="la-panel-today" style="display:none;">
                        <div id="todayApprovalsContent">
                            <div class="text-center text-muted py-5">
                                <i class="fa fa-spinner fa-spin fa-2x mb-3"></i>
                                <p>Loading today's approvals...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <span class="text-muted small" id="lateApprovalsSummary"></span>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
        // ── Late Approvals Modal ─────────────────────────────────────────────
        let lateApprovalsLoaded = false;
        $('#lateApprovalsModal').on('show.bs.modal', function () {
            if (lateApprovalsLoaded) return;
            lateApprovalsLoaded = true;
            loadLateApprovals();
        });

        function loadLateApprovals(month) {
            month = month || $('#la-manual-lock-month').val();
            $.ajax({
                url: '{{ route("risk.late-approvals") }}',
                type: 'GET',
                data: { month: month },
                success: function(res) {
                    if (!res.success) {
                        $('#lateApprovalsContent').html('<div class="ld-empty text-danger">Failed to load late approvals.</div>');
                        return;
                    }
                    renderLateApprovals(res.data);
                },
                error: function() {
                    $('#lateApprovalsContent').html('<div class="ld-empty text-danger">Failed to load late approvals.</div>');
                }
            });
        }

        function renderLateApprovals(data) {
            const branches = data.branches || [];
            const summary = data.summary || {};
            const month = data.month || '';

            // Update card badge and counts
            const $card = $('.late-approvals-card');
            if (branches.length > 0) {
                $card.find('#lateApprovalsBadge').show();
                $card.find('#lateApprovalsCount').text(branches.length);
                $card.find('#lateApprovalsPenalty').text('Total Penalty: K ' + Number(summary.total_penalty || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
            } else {
                $card.find('#lateApprovalsBadge').hide();
                $card.find('#lateApprovalsCount').text(0);
                $card.find('#lateApprovalsPenalty').text('Total: K0.00');
            }

            // Render modal content
            let html = '';

            if (branches.length === 0) {
                html = '<div class="ld-empty">No branches currently locked for late approvals.</div>';
                $('#lateApprovalsContent').html(html);
                $('#lateApprovalsSummary').text('');
                return;
            }

            // Summary analytics bar
            html += '<div class="ld-analytics-bar" style="margin-bottom:16px;">';
            html += '  <div class="ld-analytics-card">';
            html += '    <div class="ld-analytics-label"><i class="fa fa-building"></i>&nbsp;Branches Locked</div>';
            html += '    <div class="ld-analytics-value" style="color:#e67e22;">' + summary.total_branches_locked + '</div>';
            html += '  </div>';
            html += '  <div class="ld-analytics-divider"></div>';
            html += '  <div class="ld-analytics-card">';
            html += '    <div class="ld-analytics-label"><i class="fa fa-lock"></i>&nbsp;Total Lockouts</div>';
            html += '    <div class="ld-analytics-value" style="color:#e74c3c;">' + summary.total_lockouts + '</div>';
            html += '  </div>';
            html += '  <div class="ld-analytics-divider"></div>';
            html += '  <div class="ld-analytics-card">';
            html += '    <div class="ld-analytics-label"><i class="fa fa-money"></i>&nbsp;Total Penalty</div>';
            html += '    <div class="ld-analytics-value" style="color:#c0392b;">K ' + Number(summary.total_penalty || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</div>';
            html += '  </div>';
            html += '</div>';

            html += '<div class="la-accordion" id="laBranchAccordion">';

            branches.forEach(function(branch, idx) {
                const trails    = branch.trails || [];
                const collapseId = 'laTrail-' + idx;
                const isUnlocked = branch.unlocked_at || branch.is_locked === false;
                const lockBadge  = isUnlocked
                    ? '<span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#27ae60;background:#eafaf1;border:1px solid #a9dfbf;border-radius:20px;padding:2px 10px;"><i class="fa fa-unlock-alt"></i> Unlocked</span>'
                    : '<span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#c0392b;background:#fef2f2;border:1px solid #f5c6cb;border-radius:20px;padding:2px 10px;"><i class="fa fa-lock"></i> Locked</span>';

                let actionBtn = '';
                if (isUnlocked) {
                    actionBtn = '<button type="button" class="btn btn-sm btn-default" disabled style="border-radius:6px;font-weight:600;font-size:12px;"><i class="fa fa-check"></i> Unlocked</button>';
                } else {
                    actionBtn = '<button type="button" class="btn btn-sm btn-success unlock-btn" data-id="' + branch.id + '" data-office="' + (branch.office_name || '').replace(/"/g, '&quot;') + '" style="border-radius:6px;font-weight:600;font-size:12px;"><i class="fa fa-unlock"></i> Unlock</button>';
                }

                // ── Accordion item ────────────────────────────────────────────
                html += '<div class="la-accordion-item" style="border:1px solid #e8e8e8;border-radius:10px;margin-bottom:8px;overflow:hidden;">';

                // Header
                html += '  <div class="la-accordion-header" style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#fff;cursor:pointer;gap:10px;" data-target="#' + collapseId + '">';
                html += '    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">';
                html += '      <span style="font-size:12px;color:#aaa;font-weight:600;min-width:20px;">' + (idx + 1) + '</span>';
                html += '      <div style="flex:1;min-width:0;">';
                html += '        <div style="font-weight:700;font-size:13px;color:#1f2430;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + (branch.office_name || 'Unknown') + '</div>';
                if (branch.office_code) {
                    html += '        <div style="font-size:11px;color:#697386;">Code: ' + branch.office_code + '</div>';
                }
                html += '      </div>';
                html += '      ' + lockBadge;
                html += '      <span class="badge" style="background:#fdebd0;color:#e67e22;font-size:11px;padding:4px 8px;border-radius:4px;white-space:nowrap;">' + branch.lockout_count + ' lockout' + (branch.lockout_count !== 1 ? 's' : '') + '</span>';
                html += '      <span style="font-weight:700;font-size:13px;color:#c0392b;white-space:nowrap;">K ' + Number(branch.penalty_amount || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</span>';
                html += '    </div>';
                html += '    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">';
                html += '      ' + actionBtn;
                html += '      <i class="fa fa-chevron-down la-chevron" style="font-size:11px;color:#aaa;transition:transform .25s;"></i>';
                html += '    </div>';
                html += '  </div>';

                // Collapsible body — "Locked History"
                html += '  <div class="la-accordion-body" id="' + collapseId + '" style="display:none;border-top:1px solid #f0f0f0;background:#fafafa;padding:12px 16px;">';
                html += '    <div style="display:flex;align-items:center;gap:6px;margin-bottom:10px;">';
                html += '      <i class="fa fa-history" style="color:#e67e22;font-size:12px;"></i>';
                html += '      <span style="font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px;">Locked History</span>';
                html += '      <span style="font-size:11px;color:#9ca3af;margin-left:4px;">(' + trails.length + ' record' + (trails.length !== 1 ? 's' : '') + ')</span>';
                html += '    </div>';

                if (trails.length === 0) {
                    html += '    <div style="color:#9ca3af;font-size:12px;padding:8px 0;">No history records.</div>';
                } else {
                    html += '    <div style="overflow-x:auto;">';
                    html += '      <table style="width:100%;font-size:12px;border-collapse:collapse;">';
                    html += '        <thead>';
                    html += '          <tr style="background:#f3f4f6;">';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">#</th>';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">Penalty</th>';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">Status</th>';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">Date Locked</th>';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">Date Unblocked</th>';
                    html += '            <th style="padding:6px 8px;text-align:left;font-weight:600;color:#6b7280;">Unblocked By</th>';
                    html += '          </tr>';
                    html += '        </thead>';
                    html += '        <tbody>';
                    trails.forEach(function(t, ti) {
                        const createdAt    = t.created_at  ? new Date(t.created_at.replace(' ', 'T'))  : null;
                        const createdAtStr = createdAt  ? createdAt.toLocaleString('en-GB', {day:'2-digit',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'}) : '—';
                        const unlockedAt    = t.unlocked_at ? new Date(t.unlocked_at.replace(' ', 'T')) : null;
                        const unlockedAtStr = unlockedAt ? unlockedAt.toLocaleString('en-GB', {day:'2-digit',month:'short',year:'numeric',hour:'2-digit',minute:'2-digit'}) : '—';
                        const statusColor   = (t.status || '').toLowerCase() === 'paid' ? '#065f46' : '#92400e';
                        const statusBg      = (t.status || '').toLowerCase() === 'paid' ? '#d1fae5'  : '#fef3c7';
                        html += '          <tr style="border-top:1px solid #f0f0f0;">';
                        html += '            <td style="padding:6px 8px;color:#6b7280;">' + (ti + 1) + '</td>';
                        html += '            <td style="padding:6px 8px;font-weight:600;color:#c0392b;">K ' + Number(t.penalty_charged || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + '</td>';
                        html += '            <td style="padding:6px 8px;"><span style="font-size:11px;font-weight:600;color:' + statusColor + ';background:' + statusBg + ';padding:2px 8px;border-radius:20px;">' + (t.status || 'unpaid') + '</span></td>';
                        html += '            <td style="padding:6px 8px;color:#374151;">' + createdAtStr + '</td>';
                        html += '            <td style="padding:6px 8px;color:#374151;">' + unlockedAtStr + '</td>';
                        html += '            <td style="padding:6px 8px;color:#374151;">' + (t.unlocked_by_name || '—') + '</td>';
                        html += '          </tr>';
                    });
                    html += '        </tbody>';
                    html += '      </table>';
                    html += '    </div>';
                }

                html += '  </div>'; // end accordion-body
                html += '</div>';   // end accordion-item
            });

            html += '</div>'; // end la-accordion

            $('#lateApprovalsContent').html(html);
            $('#lateApprovalsSummary').text(summary.total_branches_locked + ' branches • ' + summary.total_lockouts + ' lockouts • K ' + Number(summary.total_penalty || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

            // Accordion toggle (header click, skip unlock button)
            $('#lateApprovalsContent').off('click', '.la-accordion-header').on('click', '.la-accordion-header', function(e) {
                if ($(e.target).closest('.unlock-btn, .lock-btn').length) return;
                const $body    = $($(this).data('target'));
                const $chevron = $(this).find('.la-chevron');
                const isOpen   = $body.is(':visible');
                // close all, then open this one if it was closed
                $('#lateApprovalsContent .la-accordion-body').slideUp(180);
                $('#lateApprovalsContent .la-chevron').css('transform', 'rotate(0deg)');
                if (!isOpen) {
                    $body.slideDown(180);
                    $chevron.css('transform', 'rotate(180deg)');
                }
            });

            // Bind unlock buttons
            $('#lateApprovalsContent').off('click', '.unlock-btn').on('click', '.unlock-btn', function() {
                const $btn = $(this);
                const id = $btn.data('id');
                const office = $btn.data('office');

                if (!confirm('Unlock ' + office + ' from late approval lockout? This will remove the penalty lock.')) {
                    return;
                }

                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Unlocking...');
                setTimeout(function() {
                    $btn.prop('disabled', true).html('<i class="fa fa-check"></i> Unlocked');
                }, 5000);

                $.ajax({
                    url: '{{ route("risk.late-approvals.unlock", ["id" => "__ID__"]) }}'.replace('__ID__', id),
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            $btn.closest('.la-accordion-item').fadeOut(300, function() {
                                $(this).remove();
                                // Update summary
                                const remaining = $('#lateApprovalsContent .la-accordion-item').length;
                                if (remaining === 0) {
                                    $('#lateApprovalsContent').html('<div class="ld-empty">No branches currently locked for late approvals.</div>');
                                }
                                // Reset frontend flags so branch manager can be warned/locked again if needed
                                if (typeof window.resetLateApprovalFlags === 'function') {
                                    window.resetLateApprovalFlags();
                                }
                                // Refresh card counts
                                loadLateApprovals();
                            });
                        } else {
                            alert('Failed to unlock: ' + (res.message || 'Unknown error'));
                            $btn.prop('disabled', false).html('<i class="fa fa-unlock"></i> Unlock');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Request failed';
                        try { msg = xhr.responseJSON?.message || msg; } catch(e) {}
                        alert('Error: ' + msg);
                        $btn.prop('disabled', false).html('<i class="fa fa-unlock"></i> Unlock');
                    }
                });
            });
        }

        // Load initial card data on page load
        $(document).ready(function() {
            loadLateApprovals();
            loadTodayApprovals();

            $('#la-manual-lock-month').on('change', function() {
                loadLateApprovals($(this).val());
            });

            $('#la-manual-lock-form').on('submit', function(e) {
                e.preventDefault();

                const $form = $(this);
                const $button = $form.find('button[type="submit"]');
                const officeId = $('#la-manual-lock-office').val();
                const month = $('#la-manual-lock-month').val();
                const officeName = $('#la-manual-lock-office option:selected').text();
                const $message = $('#la-manual-lock-message');

                $message.hide().removeClass('text-danger text-success').text('');
                $button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Adding...');

                $.ajax({
                    url: '{{ route("risk.late-approvals.manual-lock", ["officeId" => "__OID__"]) }}'.replace('__OID__', officeId),
                    type: 'POST',
                    data: { month: month },
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(res) {
                        if (!res.success) {
                            $message.addClass('text-danger').text(res.message || 'Failed to add the branch lockout.').show();
                            return;
                        }

                        $message.addClass('text-success').text(officeName + ' added to BranchLockout for ' + month + '.').show();
                        loadLateApprovals(month);
                        loadTodayApprovals();
                    },
                    error: function(xhr) {
                        const response = xhr.responseJSON || {};
                        const errors = response.errors || {};
                        const message = (errors.month && errors.month[0]) ||
                            (errors.office_id && errors.office_id[0]) ||
                            response.message ||
                            'Failed to add the branch lockout.';
                        $message.addClass('text-danger').text(message).show();
                    },
                    complete: function() {
                        $button.prop('disabled', false).html('<i class="fa fa-lock"></i> Add Lockout');
                    }
                });
            });

            // Tab switching
            $(document).on('click', '.la-tab-btn', function() {
                const tab = $(this).data('tab');
                $('.la-tab-btn').each(function() {
                    const isActive = $(this).data('tab') === tab;
                    $(this).toggleClass('active', isActive)
                           .css({ color: isActive ? '#e67e22' : '#9ca3af', borderBottomColor: isActive ? '#e67e22' : 'transparent' });
                });
                $('#la-panel-locked, #la-panel-today').hide();
                $('#la-panel-' + tab).show();
            });
        });

        // ── Today Approvals Section ──────────────────────────────────────────
        function loadTodayApprovals() {
            $('#todayApprovalsContent').html(
                '<div style="text-align:center;padding:24px 0;color:#9ca3af;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
            );

            $.ajax({
                url: '{{ route("risk.today-pending-approvals") }}',
                type: 'GET',
                success: function(res) {
                    if (!res.success) {
                        $('#todayApprovalsContent').html('<div style="color:#ef4444;padding:12px;">Failed to load pending approvals.</div>');
                        return;
                    }
                    renderTodayApprovals(res.data);
                },
                error: function() {
                    $('#todayApprovalsContent').html('<div style="color:#ef4444;padding:12px;">Failed to load pending approvals.</div>');
                }
            });
        }

        function renderTodayApprovals(data) {
            const branches = data.branches || [];
            const summary  = data.summary  || {};
            const $wrap    = $('#todayApprovalsContent');

            // Update tab badge
            const $badge = $('#todayApprovalsBadge');
            if (branches.length > 0) {
                $badge.text(branches.length).show();
            } else {
                $badge.hide();
            }

            if (branches.length === 0) {
                $wrap.html('<div style="text-align:center;padding:28px 0;color:#9ca3af;font-size:13px;"><i class="fa fa-check-circle" style="font-size:22px;color:#34d399;display:block;margin-bottom:8px;"></i>All branches are up to date.</div>');
                return;
            }

            let html = '';

            // Summary strip
            html += '<div style="display:flex;align-items:center;gap:16px;padding:10px 14px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;margin-bottom:12px;font-size:12px;">';
            html += '  <span><i class="fa fa-building" style="color:#d97706;margin-right:4px;"></i><strong>' + summary.total_branches_pending + '</strong> branch' + (summary.total_branches_pending !== 1 ? 'es' : '') + ' with pending items</span>';
            html += '  <span style="color:#9ca3af;">|</span>';
            html += '  <span><i class="fa fa-clock-o" style="color:#d97706;margin-right:4px;"></i><strong>' + summary.total_pending_items + '</strong> total pending</span>';
            html += '</div>';

            html += '<div class="la-accordion" id="laTodayAccordion">';

            branches.forEach(function(branch, idx) {
                const collapseId   = 'laTodayTrail-' + idx;
                const pages        = branch.pending_pages || [];
                const alreadyLocked = branch.is_locked;

                const lockBtn = alreadyLocked
                    ? '<button type="button" class="btn btn-sm btn-default" disabled style="border-radius:6px;font-weight:600;font-size:12px;cursor:not-allowed;"><i class="fa fa-lock"></i> Locked</button>'
                    : '<button type="button" class="btn btn-sm btn-warning la-manual-lock-btn" data-office-id="' + branch.office_id + '" data-office="' + (branch.office_name || '').replace(/"/g, '&quot;') + '" style="border-radius:6px;font-weight:600;font-size:12px;color:#fff;background:#e67e22;border-color:#e67e22;"><i class="fa fa-lock"></i> Lock</button>';

                const statusBadge = alreadyLocked
                    ? '<span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#c0392b;background:#fef2f2;border:1px solid #f5c6cb;border-radius:20px;padding:2px 10px;"><i class="fa fa-lock"></i> Locked</span>'
                    : '<span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#d97706;background:#fffbeb;border:1px solid #fde68a;border-radius:20px;padding:2px 10px;"><i class="fa fa-exclamation-triangle"></i> Pending</span>';

                html += '<div class="la-accordion-item" style="border:1px solid #e8e8e8;border-radius:10px;margin-bottom:8px;overflow:hidden;">';

                // Header
                html += '  <div class="la-accordion-header" style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#fff;cursor:pointer;gap:10px;" data-target="#' + collapseId + '">';
                html += '    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">';
                html += '      <span style="font-size:12px;color:#aaa;font-weight:600;min-width:20px;">' + (idx + 1) + '</span>';
                html += '      <div style="flex:1;min-width:0;">';
                html += '        <div style="font-weight:700;font-size:13px;color:#1f2430;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + (branch.office_name || 'Unknown') + '</div>';
                if (branch.office_code) {
                    html += '      <div style="font-size:11px;color:#697386;">Code: ' + branch.office_code + '</div>';
                }
                html += '      </div>';
                html += '      ' + statusBadge;
                html += '      <span class="badge" style="background:#fdebd0;color:#e67e22;font-size:11px;padding:4px 8px;border-radius:4px;white-space:nowrap;">' + branch.total_count + ' pending</span>';
                html += '    </div>';
                html += '    <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">';
                html += '      ' + lockBtn;
                html += '      <i class="fa fa-chevron-down la-chevron" style="font-size:11px;color:#aaa;transition:transform .25s;"></i>';
                html += '    </div>';
                html += '  </div>';

                // Collapsible body — pending pages list
                html += '  <div class="la-accordion-body" id="' + collapseId + '" style="display:none;border-top:1px solid #f0f0f0;background:#fafafa;padding:12px 16px;">';
                html += '    <div style="display:flex;align-items:center;gap:6px;margin-bottom:10px;">';
                html += '      <i class="fa fa-list-ul" style="color:#e67e22;font-size:12px;"></i>';
                html += '      <span style="font-size:12px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.5px;">Today\'s Pending Approvals</span>';
                html += '      <span style="font-size:11px;color:#9ca3af;margin-left:4px;">(' + pages.length + ' queue' + (pages.length !== 1 ? 's' : '') + ')</span>';
                html += '    </div>';

                if (pages.length === 0) {
                    html += '    <div style="color:#9ca3af;font-size:12px;padding:8px 0;">No pending approval queues.</div>';
                } else {
                    pages.forEach(function(page) {
                        html += '    <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;margin-bottom:6px;background:#fff;border:1px solid #f0f0f0;border-radius:8px;">';
                        html += '      <div>';
                        html += '        <div style="font-size:13px;font-weight:600;color:#1f2430;">' + page.name + '</div>';
                        html += '        <div style="font-size:11px;color:#9ca3af;margin-top:2px;">' + page.url + '</div>';
                        html += '      </div>';
                        html += '      <span style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;color:#c0392b;background:#fef2f2;border:1px solid #fecaca;border-radius:20px;padding:3px 10px;white-space:nowrap;">' + page.count + ' pending</span>';
                        html += '    </div>';
                    });
                }

                html += '  </div>'; // end accordion-body
                html += '</div>';   // end accordion-item
            });

            html += '</div>'; // end laTodayAccordion

            $wrap.html(html);

            // Accordion toggle for today section
            $wrap.off('click', '.la-accordion-header').on('click', '.la-accordion-header', function(e) {
                if ($(e.target).closest('.la-manual-lock-btn').length) return;
                const $body    = $($(this).data('target'));
                const $chevron = $(this).find('.la-chevron');
                const isOpen   = $body.is(':visible');
                $wrap.find('.la-accordion-body').slideUp(180);
                $wrap.find('.la-chevron').css('transform', 'rotate(0deg)');
                if (!isOpen) {
                    $body.slideDown(180);
                    $chevron.css('transform', 'rotate(180deg)');
                }
            });

            // Manual lock button
            $wrap.off('click', '.la-manual-lock-btn').on('click', '.la-manual-lock-btn', function() {
                const $btn     = $(this);
                const officeId = $btn.data('office-id');
                const office   = $btn.data('office');
                const month    = '{{ now()->format("Y-m") }}';

                if (!confirm('Lock "' + office + '" for late approvals? A penalty will be recorded.')) return;

                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Locking...');

                $.ajax({
                    url: '{{ route("risk.late-approvals.manual-lock", ["officeId" => "__OID__"]) }}'.replace('__OID__', officeId),
                    type: 'POST',
                    data: { month: month },
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            $btn.removeClass('btn-warning')
                                .addClass('btn-default')
                                .prop('disabled', true)
                                .html('<i class="fa fa-lock"></i> Locked');
                            // Update the status badge in the same header
                            $btn.closest('.la-accordion-header')
                                .find('span[style*="Pending"], span[style*="border-radius:20px"]')
                                .first()
                                .replaceWith('<span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;font-weight:600;color:#c0392b;background:#fef2f2;border:1px solid #f5c6cb;border-radius:20px;padding:2px 10px;"><i class="fa fa-lock"></i> Locked</span>');
                            // Refresh the locked branches list too
                            lateApprovalsLoaded = false;
                            $('#la-manual-lock-month').val(month);
                            loadLateApprovals(month);
                        } else {
                            alert('Failed to lock: ' + (res.message || 'Unknown error'));
                            $btn.prop('disabled', false).html('<i class="fa fa-lock"></i> Lock');
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Request failed';
                        try { msg = xhr.responseJSON?.message || msg; } catch(e) {}
                        alert('Error: ' + msg);
                        $btn.prop('disabled', false).html('<i class="fa fa-lock"></i> Lock');
                    }
                });
            });
        }
</script>
