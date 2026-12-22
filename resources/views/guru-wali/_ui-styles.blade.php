<style>
    .gwu-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 16px 14px 40px;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #1e293b;
        box-sizing: border-box;
    }
    .gwu-page *, .gwu-page *::before, .gwu-page *::after { box-sizing: border-box; }

    /* Hero Banner */
    .gwu-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #0f766e 100%);
        color: #fff;
        border-radius: 18px;
        padding: 20px 18px;
        box-shadow: 0 12px 28px -12px rgba(29, 78, 216, 0.4);
        margin-bottom: 16px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .gwu-hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #e0f2fe;
        margin-bottom: 6px;
    }
    .gwu-hero h1 {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.015em;
        color: #fff;
    }
    .gwu-hero p {
        margin: 5px 0 0;
        font-size: 13px;
        line-height: 1.45;
        color: #dbeafe;
    }
    .gwu-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    /* Sub-nav Pills */
    .gwu-subnav {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding: 4px 2px 10px;
        margin-bottom: 12px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }
    .gwu-subnav::-webkit-scrollbar { display: none; }
    .gwu-subnav a {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        text-decoration: none;
        background: #fff;
        color: #475569;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: all 0.15s ease;
    }
    .gwu-subnav a:hover { background: #f8fafc; color: #0f172a; }
    .gwu-subnav a.is-active {
        background: #1d4ed8;
        color: #fff;
        border-color: #1d4ed8;
        box-shadow: 0 4px 10px -4px rgba(29, 78, 216, 0.55);
    }

    /* Buttons */
    .gwu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.15s ease;
        white-space: nowrap;
        line-height: 1.25;
    }
    .gwu-btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .gwu-btn-sm { padding: 6px 10px; font-size: 12px; border-radius: 8px; }
    .gwu-btn-white { background: #fff; color: #1e3a8a; border-color: rgba(255,255,255,0.6); }
    .gwu-btn-white:hover { background: #eff6ff; }
    .gwu-btn-glass { background: rgba(255,255,255,0.16); color: #fff; border-color: rgba(255,255,255,0.28); }
    .gwu-btn-glass:hover { background: rgba(255,255,255,0.25); }
    .gwu-btn-primary { background: #2563eb; color: #fff; }
    .gwu-btn-primary:hover { background: #1d4ed8; }
    .gwu-btn-purple { background: #7c3aed; color: #fff; }
    .gwu-btn-purple:hover { background: #6d28d9; }
    .gwu-btn-green { background: #059669; color: #fff; }
    .gwu-btn-green:hover { background: #047857; }
    .gwu-btn-soft-blue { background: #eff6ff; color: #1d4ed8; border-color: #bfdbfe; }
    .gwu-btn-soft-blue:hover { background: #dbeafe; }
    .gwu-btn-soft-indigo { background: #eef2ff; color: #4338ca; border-color: #c7d2fe; }
    .gwu-btn-soft-indigo:hover { background: #e0e7ff; }
    .gwu-btn-soft-green { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .gwu-btn-soft-green:hover { background: #d1fae5; }
    .gwu-btn-soft-red { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .gwu-btn-soft-red:hover { background: #fee2e2; }
    .gwu-btn-ghost { background: #f1f5f9; color: #334155; border-color: #e2e8f0; }
    .gwu-btn-ghost:hover { background: #e2e8f0; }

    /* Alerts */
    .gwu-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.45;
        margin-bottom: 14px;
    }
    .gwu-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
    .gwu-alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

    /* Filter Bar */
    .gwu-toolbar {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 14px;
        margin-bottom: 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .gwu-control {
        font-size: 15px;
        font-family: inherit;
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 8px 12px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .gwu-control:focus {
        background: #fff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .gwu-toolbar .gwu-control { flex: 1 1 180px; min-width: 0; }

    /* Stats Grid */
    .gwu-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-bottom: 16px;
    }
    .gwu-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .gwu-stat-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; color: #64748b; }
    .gwu-stat-val { margin-top: 4px; font-size: 24px; font-weight: 800; color: #0f172a; line-height: 1.15; }
    .gwu-stat-sub { font-size: 12.5px; font-weight: 500; color: #64748b; }
    .gwu-stat-green .gwu-stat-val { color: #059669; }
    .gwu-stat-blue .gwu-stat-val { color: #2563eb; }
    .gwu-stat-amber .gwu-stat-val { color: #d97706; }

    /* Tabs */
    .gwu-tabs {
        display: flex;
        gap: 6px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 5px;
        margin-bottom: 16px;
        overflow-x: auto;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .gwu-tab {
        flex: 1 0 auto;
        border: 0;
        background: transparent;
        color: #475569;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
        border-radius: 10px;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .gwu-tab:hover { background: #f1f5f9; }
    .gwu-tab.is-active-blue { background: #2563eb; color: #fff; box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3); }
    .gwu-tab.is-active-purple { background: #7c3aed; color: #fff; box-shadow: 0 2px 6px rgba(124, 58, 237, 0.3); }

    /* Badges */
    .gwu-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    .gwu-badge-green { background: #dcfce7; color: #166534; }
    .gwu-badge-yellow { background: #fef9c3; color: #854d0e; }
    .gwu-badge-red { background: #fee2e2; color: #991b1b; }
    .gwu-badge-blue { background: #dbeafe; color: #1e40af; }
    .gwu-badge-purple { background: #f3e8ff; color: #6b21a8; }
    .gwu-badge-orange { background: #ffedd5; color: #9a3412; }
    .gwu-badge-gray { background: #f1f5f9; color: #475569; }

    /* Score dot */
    .gwu-score {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 26px;
        padding: 0 7px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
    }
    .gwu-score-1 { background: #fee2e2; color: #991b1b; }
    .gwu-score-2 { background: #fef3c7; color: #92400e; }
    .gwu-score-3 { background: #dbeafe; color: #1e40af; }
    .gwu-score-4 { background: #dcfce7; color: #166534; }

    /* Panel / Table (Desktop) */
    .gwu-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px -4px rgba(15, 23, 42, 0.08);
    }
    .gwu-table-wrap { overflow-x: auto; display: none; }
    table.gwu-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .gwu-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }
    .gwu-table thead th.c { text-align: center; }
    .gwu-table tbody td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .gwu-table tbody td.top { vertical-align: top; }
    .gwu-table tbody td.c { text-align: center; }
    .gwu-table tbody tr:last-child td { border-bottom: 0; }
    .gwu-table tbody tr:hover { background: #f8fafc; }

    /* Mobile Cards */
    .gwu-cards { display: flex; flex-direction: column; gap: 10px; }
    .gwu-mcard {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.05);
    }
    .gwu-mcard-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
    }
    .gwu-mcard-title { font-size: 14.5px; font-weight: 700; color: #0f172a; line-height: 1.3; }
    .gwu-mcard-sub { font-size: 12px; color: #64748b; margin-top: 2px; }
    .gwu-mcard-body { margin-top: 10px; font-size: 13px; color: #334155; line-height: 1.45; }
    .gwu-mcard-meta {
        margin-top: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        font-size: 12px;
        color: #475569;
    }
    .gwu-mcard-actions {
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Empty state */
    .gwu-empty {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        color: #64748b;
    }
    .gwu-empty-icon { font-size: 32px; margin-bottom: 8px; }
    .gwu-empty-title { font-size: 15px; font-weight: 700; color: #1e293b; margin: 0; }
    .gwu-empty-sub { font-size: 13px; margin: 4px 0 0; }

    /* Progress bar */
    .gwu-progress {
        width: 100%;
        height: 6px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 4px;
    }
    .gwu-progress-bar { height: 100%; border-radius: 999px; background: #2563eb; }
    .gwu-progress-bar.is-done { background: #059669; }

    /* Modals */
    .gwu-backdrop {
        position: fixed;
        inset: 0;
        z-index: 60;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 0;
        overflow-y: auto;
    }
    .gwu-modal {
        background: #fff;
        width: 100%;
        max-width: 760px;
        max-height: 92vh;
        border-radius: 20px 20px 0 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.35);
    }
    .gwu-modal-lg { max-width: 960px; }
    .gwu-modal-head {
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-shrink: 0;
        background: #fff;
    }
    .gwu-modal-head h3 { margin: 0; font-size: 16.5px; font-weight: 800; color: #0f172a; }
    .gwu-modal-head p { margin: 2px 0 0; font-size: 12.5px; color: #64748b; }
    .gwu-close {
        width: 34px; height: 34px; border-radius: 999px;
        border: 0; background: #f1f5f9; color: #475569;
        font-size: 20px; line-height: 1; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .gwu-close:hover { background: #e2e8f0; color: #0f172a; }
    .gwu-modal-body {
        padding: 16px 20px;
        overflow-y: auto;
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .gwu-modal-foot {
        padding: 12px 20px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-shrink: 0;
    }
    .gwu-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }
    .gwu-field .gwu-control,
    .gwu-field input[type="text"],
    .gwu-field input[type="date"],
    .gwu-field select,
    .gwu-field textarea {
        width: 100%;
        font-size: 16px;
        font-family: inherit;
        color: #0f172a;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 9px 12px;
        outline: none;
    }
    .gwu-field input:focus, .gwu-field select:focus, .gwu-field textarea:focus {
        background: #fff;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .gwu-form-grid-2 { display: grid; grid-template-columns: 1fr; gap: 12px; }
    .gwu-form-grid-3 { display: grid; grid-template-columns: 1fr; gap: 12px; }
    .gwu-upload-box {
        border: 1.5px dashed #93c5fd;
        background: #eff6ff;
        border-radius: 12px;
        padding: 12px;
    }
    .gwu-upload-box input[type="file"] {
        width: 100%;
        font-size: 13px;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 7px 9px;
    }
    .gwu-err { margin: 4px 0 0; font-size: 12px; color: #dc2626; font-weight: 500; }
    .gwu-hint { margin: 4px 0 0; font-size: 11.5px; color: #64748b; }

    .gwu-aspek-row {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }
    .gwu-aspek-row-title { font-size: 13.5px; font-weight: 700; color: #0f172a; }

    /* Responsive Breakpoints */
    @media (min-width: 640px) {
        .gwu-page { padding: 24px 20px 48px; }
        .gwu-hero { padding: 26px 28px; flex-direction: row; align-items: center; justify-content: space-between; }
        .gwu-hero h1 { font-size: 25px; }
        .gwu-form-grid-2 { grid-template-columns: repeat(2, 1fr); }
        .gwu-form-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .gwu-aspek-row { grid-template-columns: 160px 175px 1fr; align-items: center; }
        .gwu-backdrop { align-items: center; padding: 20px; }
        .gwu-modal { border-radius: 18px; max-height: 90vh; }
    }
    @media (min-width: 768px) {
        .gwu-stats { grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .gwu-cards { display: none; }
        .gwu-table-wrap { display: block; }
    }
    .gwu-text-wrap { word-break: break-word; }
    .gwu-legend { margin-top: 10px; font-size: 12px; color: #64748b; }
    .gwu-detail-box { border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; background: #fff; }
</style>
