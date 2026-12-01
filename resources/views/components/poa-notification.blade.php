<!-- POA Notification Bottom Slide-Up -->
<div class="poa-notification-overlay" id="poaNotificationOverlay" onclick="closePoaNotification()"></div>
<div class="poa-notification-slideup" id="poaNotificationSlideup">
    <div class="poa-notification-content">
        <div class="poa-notification-header">
            <span class="poa-notification-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </span>
            <h4 class="poa-notification-title">Pending Loan Transfers</h4>
            <button class="poa-notification-close" onclick="closePoaNotification()" aria-label="Close">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="poa-notification-body">
            <div class="poa-notification-count" id="poaNotificationCount">0</div>
            <p class="poa-notification-message">awaiting approval</p>
        </div>
        <a href="{{ url('loan/pending_loan_transfers') }}" class="poa-notification-btn" id="poaNotificationLink">
            <span>View</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
        </a>
    </div>
</div>

<style>
    /* POA Notification Bottom Slide-Up - Minimalist Design */
    .poa-notification-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        z-index: 99997;
        display: none;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .poa-notification-overlay.active {
        display: block;
        opacity: 1;
    }

    .poa-notification-slideup {
        position: fixed;
        bottom: -100%;
        left: 50%;
        transform: translateX(-50%);
        width: 100%;
        max-width: 320px;
        background: #fff;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.15);
        z-index: 99998;
        transition: bottom 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        overflow: hidden;
        border-top: 3px solid #00a04a;
    }

    .poa-notification-slideup.active {
        bottom: 0;
    }

    .poa-notification-content {
        padding: 16px 20px 20px;
    }

    .poa-notification-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    .poa-notification-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #e8f5e9;
        border-radius: 8px;
        color: #00a04a;
        flex-shrink: 0;
    }

    .poa-notification-title {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
        flex: 1;
        text-align: center;
        padding: 0 12px;
    }

    .poa-notification-close {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        background: transparent;
        border: none;
        border-radius: 6px;
        color: #999;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }

    .poa-notification-close:hover {
        background: #f5f5f5;
        color: #333;
    }

    .poa-notification-body {
        text-align: center;
        padding: 4px 0 8px;
    }

    .poa-notification-count {
        font-size: 36px;
        font-weight: 700;
        color: #00a04a;
        line-height: 1;
        margin: 0 0 4px;
    }

    .poa-notification-message {
        margin: 0;
        font-size: 12px;
        color: #888;
        font-weight: 400;
    }

    .poa-notification-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px 20px;
        background: #00a04a;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        border-radius: 8px;
        transition: background 0.15s ease, transform 0.1s ease;
        border: none;
        cursor: pointer;
        margin-top: 4px;
    }

    .poa-notification-btn:hover {
        background: #008a3f;
        color: #fff;
        text-decoration: none;
    }

    .poa-notification-btn:active {
        transform: scale(0.98);
    }

    @media (max-width: 480px) {
        .poa-notification-slideup {
            max-width: 100%;
            border-radius: 12px 12px 0 0;
        }
        .poa-notification-content {
            padding: 14px 16px 18px;
        }
        .poa-notification-count {
            font-size: 32px;
        }
        .poa-notification-btn {
            border-radius: 8px;
            padding: 14px 20px;
        }
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce) {
        .poa-notification-overlay,
        .poa-notification-slideup {
            transition: none;
        }
    }
</style>