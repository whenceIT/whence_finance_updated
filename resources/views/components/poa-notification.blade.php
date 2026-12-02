<!-- POA Notification — compact bottom bar -->
<div class="poa-nb-overlay" id="poaNotificationOverlay" onclick="closePoaNotification()"></div>

<div class="poa-nb" id="poaNotificationSlideup" role="status" aria-live="polite">
    <span class="poa-nb-icon" aria-hidden="true">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 3l4 4-4 4"></path>
            <path d="M21 7H8a4 4 0 0 0-4 4"></path>
            <path d="M7 21l-4-4 4-4"></path>
            <path d="M3 17h13a4 4 0 0 0 4-4"></path>
        </svg>
        <i class="poa-nb-dot"></i>
    </span>

    <div class="poa-nb-text">
        <strong class="poa-nb-title">
            <span class="poa-nb-count" id="poaNotificationCount">0</span> pending loan transfers
        </strong>
        <span class="poa-nb-sub">Loan transfers from managers &middot; need your approval</span>
    </div>

    <a href="{{ url('loan/pending_loan_transfers') }}" class="poa-nb-btn" id="poaNotificationLink">
        Review
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    </a>

    <button class="poa-nb-close" onclick="closePoaNotification()" aria-label="Dismiss">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>
</div>

<style>
    /* Invisible click-catcher: closes the bar without dimming the page */
    .poa-nb-overlay {
        position: fixed;
        inset: 0;
        background: transparent;
        z-index: 99997;
        display: none;
    }
    .poa-nb-overlay.active { display: block; }

    .poa-nb {
        position: fixed;
        left: 50%;
        bottom: calc(14px + env(safe-area-inset-bottom, 0px));
        z-index: 99998;
        display: flex;
        align-items: center;
        gap: 10px;
        width: calc(100% - 24px);
        max-width: 400px;
        padding: 8px 8px 8px 10px;
        background: rgba(17, 24, 22, 0.94);
        -webkit-backdrop-filter: blur(12px);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.28), 0 1px 0 rgba(255, 255, 255, 0.05) inset;
        color: #fff;
        font-family: inherit;
        transform: translate(-50%, 160%);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    .poa-nb.active {
        transform: translate(-50%, 0);
        opacity: 1;
        pointer-events: auto;
    }

    /* Icon with live status dot */
    .poa-nb-icon {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(0, 160, 74, 0.16);
        color: #3ddc84;
    }
    .poa-nb-dot {
        position: absolute;
        top: -2px;
        right: -2px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3ddc84;
        box-shadow: 0 0 0 2px #111816;
    }
    .poa-nb.active .poa-nb-dot { animation: poa-nb-pulse 2s ease-out 3; }

    @keyframes poa-nb-pulse {
        0%   { box-shadow: 0 0 0 2px #111816, 0 0 0 2px rgba(61, 220, 132, 0.6); }
        100% { box-shadow: 0 0 0 2px #111816, 0 0 0 9px rgba(61, 220, 132, 0); }
    }

    /* Text */
    .poa-nb-text {
        display: flex;
        flex-direction: column;
        gap: 1px;
        flex: 1;
        min-width: 0;
    }
    .poa-nb-title {
        font-size: 13px;
        font-weight: 600;
        line-height: 1.25;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .poa-nb-count {
        display: inline-block;
        min-width: 18px;
        padding: 0 5px;
        margin-right: 2px;
        border-radius: 9px;
        background: #00a04a;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        line-height: 18px;
        text-align: center;
        font-variant-numeric: tabular-nums;
    }
    .poa-nb-sub {
        font-size: 11px;
        line-height: 1.2;
        color: rgba(255, 255, 255, 0.55);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Action */
    .poa-nb-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
        padding: 8px 12px;
        border-radius: 9px;
        background: #00a04a;
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.1s ease;
    }
    .poa-nb-btn:hover { background: #00b856; color: #fff; text-decoration: none; }
    .poa-nb-btn:active { transform: scale(0.96); }
    .poa-nb-btn svg { transition: transform 0.15s ease; }
    .poa-nb-btn:hover svg { transform: translateX(2px); }

    .poa-nb-close {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 26px;
        height: 26px;
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: rgba(255, 255, 255, 0.45);
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .poa-nb-close:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }

    .poa-nb-btn:focus-visible,
    .poa-nb-close:focus-visible { outline: 2px solid #3ddc84; outline-offset: 2px; }

    @media (max-width: 380px) {
        .poa-nb-sub { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .poa-nb { transition: opacity 0.15s ease; transform: translate(-50%, 0); }
        .poa-nb.active .poa-nb-dot { animation: none; }
    }
</style>