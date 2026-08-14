<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminal Gate | iTrak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --blue:         #003A8F;
            --blue-mid:     #0057FF;
            --blue-glow:    rgba(0, 87, 255, 0.20);
            --blue-dim:     rgba(0, 58, 143, 0.08);
            --yellow:       #FFD200;
            --yellow-lt:    #FFF9D6;
            --ink:          #0A0E1A;
            --ink-soft:     #3A4160;
            --ink-muted:    #7B84A3;
            --surface:      #F4F6FB;
            --white:        #FFFFFF;
            --border:       rgba(0,0,0,0.07);
            --border-md:    rgba(0,0,0,0.10);
            --card-bg:      #F9FAFD;
            --success:      #0D9E6B;
            --success-glow: rgba(13, 158, 107, 0.20);
            --success-dim:  rgba(13, 158, 107, 0.08);
            --error:        #E53E3E;
            --error-glow:   rgba(229, 62, 62, 0.20);
            --error-dim:    rgba(229, 62, 62, 0.08);
        }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            color: var(--ink);
            background: var(--surface);
        }

        /* Top navigation bar */
        .top-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            height: 56px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(0,0,0,0.04);
        }

        .top-bar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue) 0%, #38BEFF 100%);
        }

        .logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 36px; height: 36px;
            background: var(--blue);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon svg { width: 20px; height: 20px; fill: none; stroke: white; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .logo-name { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.35rem; font-weight: 800; color: var(--blue); letter-spacing: -0.5px; }

        .top-bar-right { display: flex; align-items: center; gap: 20px; }
        .live-clock { font-size: 0.78rem; font-weight: 600; color: var(--ink-soft); letter-spacing: 1px; font-variant-numeric: tabular-nums; }
        .status-pill { display: flex; align-items: center; gap: 6px; background: rgba(13, 158, 107, 0.09); border: 1px solid rgba(13, 158, 107, 0.22); border-radius: 50px; padding: 5px 12px 5px 8px; font-size: 0.65rem; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--success); }
        .status-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--success); animation: blink 2s ease-in-out infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }

        /* Page layout */
        .page-layout {
            min-height: 100vh;
            padding-top: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-bottom: 40px;
        }

/* TO this: */
.scanner-stage {
    width: 100%;
    max-width: 1100px;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    gap: 24px;
    animation: fadeUp 0.5s ease both;
}

/* Landscape: avatar left, body right */
.driver-card .driver-header {
    flex-direction: row;
    align-items: flex-start;
}
.driver-card-inner {
    display: flex;
    flex-direction: row;
    gap: 0;
}
.driver-left-panel {
    width: 250px;
    min-width: 250px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 28px 20px;
    border-right: 1px solid var(--border);
    background: var(--card-bg);
    gap: 16px;
}
.driver-right-panel {
    flex: 1;
    padding: 24px 28px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    overflow: hidden;
}

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Small RFID input card (simplified, no pending state) */
        .rfid-input-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .rfid-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--ink-soft);
            letter-spacing: 1px;
        }
        .rfid-label i { margin-right: 8px; color: var(--blue); }
        #rfid_input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid var(--border-md);
            border-radius: 40px;
            font-family: monospace;
            font-size: 1rem;
            background: var(--surface);
            transition: 0.2s;
        }
        #rfid_input:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px var(--blue-glow);
        }

        /* DRIVER INFORMATION CARD - BIGGER */
        .driver-card {
            display: none;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .driver-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 24px 28px;
            border-bottom: 1px solid var(--border);
            background: var(--card-bg);
        }
        .driver-avatar {
            width: 64px; height: 64px;
            background: var(--blue-dim);
            border: 2px solid rgba(0,58,143,0.2);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem;
            color: var(--blue);
        }
        .driver-name-wrap .label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 6px;
        }
        .driver-name-wrap .name {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.5px;
        }

        .driver-body {
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Stat grid - larger */
.stat-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

        .stat-cell {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 20px;
        }
        .stat-cell .sc-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--ink-muted);
            margin-bottom: 8px;
        }
        .stat-cell .sc-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--ink);
            font-variant-numeric: tabular-nums;
        }
/* Make IN/OUT times bigger */
.stat-cell.in .sc-value,
.stat-cell.out .sc-value {
    font-size: 2rem;
    font-weight: 800;
    font-family: 'Bricolage Grotesque', sans-serif;
}
.stat-cell.in .sc-value  { color: var(--success); }
.stat-cell.out .sc-value { color: var(--error); }

/* Duplicate tap card */
.duplicate-card {
    display: none;
    background: var(--white);
    border: 2px solid var(--error);
    border-radius: 28px;
    padding: 48px 40px;
    text-align: center;
    box-shadow: 0 8px 30px var(--error-glow);
    animation: fadeUp 0.3s ease both;
}
.duplicate-card .dup-icon {
    font-size: 4rem;
    color: var(--error);
    margin-bottom: 20px;
    display: block;
}
.duplicate-card .dup-title {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    color: var(--error);
    margin-bottom: 12px;
}
.duplicate-card .dup-message {
    font-size: 1.1rem;
    font-weight: 500;
    color: var(--ink-soft);
    line-height: 1.6;
}

        .status-message {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 20px;
            font-size: 1rem;
            font-weight: 500;
            color: var(--ink-soft);
            text-align: center;
        }
        .fee-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--yellow-lt);
            border: 1px solid rgba(255,210,0,0.4);
            border-radius: 16px;
            padding: 16px 24px;
        }
        .fee-row.hidden { display: none; }
        .fee-label { font-size: 0.85rem; font-weight: 700; letter-spacing: 1px; color: var(--ink-soft); }
        .fee-amount { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.5rem; font-weight: 800; color: #7A5800; }

        /* Action Buttons */
        .action-row {
            display: flex;
            gap: 16px;
            margin-top: 8px;
        }
        .action-row.hidden { display: none; }
        .btn-action {
            flex: 1;
            padding: 16px;
            border: none;
            border-radius: 60px;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.1rem;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.2s;
        }
        .btn-action:active { transform: scale(0.97); }
        .btn-accept { background: var(--success); color: #fff; }
        .btn-accept:hover { opacity: 0.88; }
        .btn-reject { background: var(--error); color: #fff; }
        .btn-reject:hover { opacity: 0.88; }

        /* Toast / mini result */
        .result-toast {
            background: var(--white);
            border-left: 5px solid var(--success);
            padding: 14px 20px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            font-weight: 500;
            display: none;
            align-items: center;
            gap: 12px;
        }
        .result-toast.error { border-left-color: var(--error); }
        .result-toast i { font-size: 1.2rem; }

        .info-bar {
            display: flex;
            justify-content: space-between;
            padding: 0 4px;
            font-size: 0.7rem;
            color: var(--ink-muted);
        }
        .info-bar strong { color: var(--ink-soft); }

        @media (max-width: 560px) {
            .scanner-stage { padding: 20px 16px; }
            .driver-header { flex-direction: column; text-align: center; }
            .driver-name-wrap .name { font-size: 1.4rem; }
            .stat-grid { grid-template-columns: 1fr; }
        }

        /* Authorized drivers section */
.auth-drivers-section {
    margin-top: 12px;
    border-top: 1px solid var(--border);
    padding-top: 20px;
}
.auth-title {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--ink-muted);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.auth-scroll {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding-bottom: 8px;
    scrollbar-width: thin;
}
.auth-card {
    flex: 0 0 180px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 12px;
    text-align: center;
}
.auth-img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    object-fit: cover;
    background: #eef2fa;
    margin: 0 auto 10px;
    border: 2px solid var(--blue-dim);
}
.auth-name {
    font-weight: 800;
    font-size: 0.85rem;
    color: var(--ink);
    margin-bottom: 4px;
}
.auth-license {
    font-size: 0.65rem;
    color: var(--ink-muted);
    word-break: break-word;
}
.primary-badge {
    display: inline-block;
    background: var(--yellow);
    color: #5a4000;
    font-size: 0.6rem;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 30px;
    margin-top: 6px;
}

/* Left panel info stack */
.left-info-stack {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 14px;
    border-top: 1px solid var(--border);
    padding-top: 14px;
    margin-top: 4px;
}
.left-info-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.left-info-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--ink-muted);
}
.left-info-label i {
    margin-right: 5px;
    color: var(--blue);
    font-size: 0.7rem;
}
.left-info-value {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--ink);
}

/* Date as small indicator pill */
.date-indicator {
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--ink-muted);
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 30px;
    padding: 4px 14px;
    display: inline-block;
    align-self: flex-start;
    letter-spacing: 0.5px;
    white-space: nowrap;
}

/* Make IN/OUT times bigger */
.stat-cell.in .sc-value,
.stat-cell.out .sc-value {
    font-size: 2rem;
    font-weight: 800;
    font-family: 'Bricolage Grotesque', sans-serif;
}

/* ── Violation button ───────────────────────────────────────── */
.btn-violate {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: transparent;
    border: 2px solid var(--error);
    border-radius: 60px;
    color: var(--error);
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 0.9rem;
    font-weight: 800;
    cursor: pointer;
    transition: 0.2s;
    white-space: nowrap;
}
.btn-violate:hover { background: var(--error-dim); }

/* ── Violation modal overlay ────────────────────────────────── */
#violation-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(10,14,26,0.55);
    z-index: 9000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
#violation-modal.open { display: flex; }

.viol-modal-box {
    background: var(--white);
    border-radius: 24px;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.18);
    overflow: hidden;
    animation: fadeUp 0.25s ease both;
}
.viol-modal-header {
    background: var(--error);
    color: #fff;
    padding: 20px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.viol-modal-header h3 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 1.15rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    gap: 10px;
}
.viol-modal-close {
    background: rgba(255,255,255,0.18);
    border: none;
    color: #fff;
    width: 32px; height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1rem;
    display: flex; align-items: center; justify-content: center;
    transition: 0.15s;
}
.viol-modal-close:hover { background: rgba(255,255,255,0.32); }

.viol-modal-body { padding: 28px; }

/* Step indicators */
.viol-steps {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 28px;
}
.viol-step {
    flex: 1;
    height: 4px;
    background: #eee;
    border-radius: 4px;
    transition: 0.3s;
}
.viol-step.active { background: var(--error); }
.viol-step.done   { background: rgba(229,62,62,0.4); }

/* Step panels */
.viol-panel { display: none; }
.viol-panel.active { display: block; }

.viol-subject-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 14px 18px;
    margin-bottom: 20px;
    font-size: 0.9rem;
}
.viol-subject-card strong { font-size: 1rem; color: var(--ink); display: block; margin-bottom: 4px; }
.viol-subject-card span   { color: var(--ink-muted); font-size: 0.8rem; }

.viol-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--ink-muted);
    margin-bottom: 10px;
    display: block;
}
.viol-type-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 20px;
}
.viol-type-btn {
    padding: 12px 10px;
    border: 2px solid var(--border-md);
    border-radius: 12px;
    background: var(--surface);
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--ink-soft);
    cursor: pointer;
    text-align: center;
    transition: 0.15s;
    line-height: 1.3;
}
.viol-type-btn:hover { border-color: var(--error); color: var(--error); background: var(--error-dim); }
.viol-type-btn.selected { border-color: var(--error); background: var(--error-dim); color: var(--error); font-weight: 800; }

.viol-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-md);
    border-radius: 12px;
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
    resize: vertical;
    min-height: 90px;
    background: var(--surface);
    transition: 0.2s;
}
.viol-textarea:focus { outline: none; border-color: var(--error); box-shadow: 0 0 0 3px var(--error-glow); }

.viol-reporter-input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-md);
    border-radius: 12px;
    font-family: 'Inter', sans-serif;
    font-size: 0.9rem;
    background: var(--surface);
    transition: 0.2s;
    margin-bottom: 20px;
}
.viol-reporter-input:focus { outline: none; border-color: var(--error); box-shadow: 0 0 0 3px var(--error-glow); }

.viol-modal-footer {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}
.btn-viol-back {
    padding: 12px 22px;
    border: 1px solid var(--border-md);
    border-radius: 40px;
    background: transparent;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    color: var(--ink-soft);
    transition: 0.15s;
}
.btn-viol-back:hover { background: var(--surface); }
.btn-viol-next {
    flex: 1;
    padding: 12px 22px;
    border: none;
    border-radius: 40px;
    background: var(--error);
    color: #fff;
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 0.95rem;
    font-weight: 800;
    cursor: pointer;
    transition: 0.15s;
}
.btn-viol-next:hover { opacity: 0.88; }
.btn-viol-next:disabled { opacity: 0.45; cursor: not-allowed; }

/* Success state */
.viol-success {
    text-align: center;
    padding: 12px 0 8px;
}
.viol-success-icon { font-size: 3.5rem; color: var(--success); margin-bottom: 16px; }
.viol-success h4 {
    font-family: 'Bricolage Grotesque', sans-serif;
    font-size: 1.4rem;
    font-weight: 800;
    color: var(--ink);
    margin-bottom: 8px;
}
.viol-success p { font-size: 0.9rem; color: var(--ink-muted); line-height: 1.6; }
.viol-summary-box {
    background: var(--error-dim);
    border: 1px solid rgba(229,62,62,0.2);
    border-radius: 12px;
    padding: 14px 18px;
    margin: 16px 0;
    text-align: left;
    font-size: 0.85rem;
    color: var(--ink-soft);
    line-height: 1.7;
}
.viol-summary-box strong { color: var(--ink); }
    </style>
</head>
<body>

<nav class="top-bar">
    <div class="logo-wrap">
        <div class="logo-icon"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="13" rx="3"/><path d="M2 10h20"/><circle cx="7" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/><path d="M7 17.5V18M17 17.5V18"/><path d="M7 5V3M17 5V3"/></svg></div>
        <span class="logo-name">iTrak</span>
    </div>
    <div class="top-bar-right">
        <span class="live-clock" id="live-clock">--:--:--</span>
        <span class="status-pill">Online</span>
    </div>
</nav>

<div class="page-layout">
    <div class="scanner-stage">

        <!-- Simplified RFID input card (no pending visual) -->
        <div class="rfid-input-card">
            <div class="rfid-label"><i class="fas fa-rfid"></i> RFID TAG</div>
            <form id="scanForm" style="flex:1; display: flex; gap: 8px;">
                <input type="text" id="rfid_input" placeholder="Tap or type RFID" autofocus autocomplete="off">
                <button type="submit" style="display: none;">Submit</button>
            </form>
            <div class="status-pill" style="background:transparent; border-color:var(--border);">Tap card</div>
        </div>

<!-- DRIVER INFORMATION CARD - LANDSCAPE -->
<div id="driver-details" class="driver-card">
<!-- AFTER -->
<div class="driver-card-inner">

    <!-- LEFT: Avatar + Name + Vehicle Info -->
    <div class="driver-left-panel">
        <div class="driver-avatar" style="width:110px;height:110px;font-size:3rem;">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="driver-name-wrap" style="text-align:center;">
            <div class="label">Who Tapped</div>
            <div class="name" id="res-fullname" style="font-size:1.3rem;">---</div>
            <div style="font-size:0.8rem;color:var(--ink-muted);margin-top:4px;" id="res-service">--</div>
        </div>
        <!-- Vehicle details stacked below name -->
        <div class="left-info-stack">
            <div class="left-info-item">
                <span class="left-info-label"><i class="fas fa-hashtag"></i> Plate No.</span>
                <span class="left-info-value" id="res-plate">--</span>
            </div>
            <div class="left-info-item">
                <span class="left-info-label"><i class="fas fa-id-badge"></i> MMOA No.</span>
                <span class="left-info-value" id="res-mmoa">--</span>
            </div>
            <div class="left-info-item">
                <span class="left-info-label"><i class="fas fa-wifi"></i> RFID Tag</span>
                <span class="left-info-value" id="res-rfid" style="font-family:monospace;font-size:0.78rem;">--</span>
            </div>
        </div>

                <div id="violate-row" style="display:none; margin-top:4px;">
            <button id="btn-violate" class="btn-violate">
                <i class="fas fa-triangle-exclamation"></i> Report Violation
            </button>
        </div>
    </div>

<!-- RIGHT: Stats + Actions -->
    <div class="driver-right-panel">
        <div class="date-indicator" id="res-date">--</div>
        <div class="stat-grid">
            <div class="stat-cell in">
                <div class="sc-label">IN Time</div>
                <div class="sc-value" id="res-in-time">--:-- --</div>
            </div>
            <div class="stat-cell out">
                <div class="sc-label">OUT Time</div>
                <div class="sc-value" id="res-out-time">--:-- --</div>
            </div>
        </div>

        <!-- Authorized Drivers List -->
        <div id="auth-drivers-section" class="auth-drivers-section" style="display: none;">
            <div class="auth-title"><i class="fas fa-id-card"></i> Other Authorized Drivers</div>
            <div id="auth-drivers-list" class="auth-scroll"></div>
        </div>

        <div class="status-message" id="res-message">--</div>

        <div class="fee-row hidden" id="fee-container">
            <span class="fee-label"><i class="fas fa-receipt"></i> Fare Charged</span>
            <span class="fee-amount" id="res-fee">₱0.00</span>
        </div>

        <div id="action-buttons" class="action-row hidden">
            <button id="btn-reject" class="btn-action btn-reject"><i class="fas fa-times"></i> Reject</button>
            <button id="btn-accept" class="btn-action btn-accept"><i class="fas fa-check"></i> Accept</button>
        </div>
        

    </div><!-- /.driver-right-panel -->
    </div><!-- /.driver-card-inner -->
</div><!-- /.driver-card -->

<!-- Duplicate tap card -->
        <div id="duplicate-card" class="duplicate-card">
            <i class="fas fa-clock dup-icon"></i>
            <div class="dup-title">Duplicate Tap</div>
            <div class="dup-message">This card was already tapped recently.<br>Please wait <strong>1 minute</strong> before tapping again.</div>
        </div>

        <!-- temporary result toast -->
        <div id="result-toast" class="result-toast"></div>

        <div class="info-bar">
            <span>Powered by <strong>internix</strong></span>
            <span>&copy; <?= date('Y') ?> <strong>iTrak</strong></span>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     VIOLATION REPORT MODAL
══════════════════════════════════════════ -->
<div id="violation-modal" role="dialog" aria-modal="true">
    <div class="viol-modal-box">

        <div class="viol-modal-header">
            <h3><i class="fas fa-triangle-exclamation"></i> Report a Violation</h3>
            <button class="viol-modal-close" id="viol-close-btn" title="Close">&times;</button>
        </div>

        <div class="viol-modal-body">
            <!-- Step progress bar -->
            <div class="viol-steps">
                <div class="viol-step active" id="vstep-bar-1"></div>
                <div class="viol-step"         id="vstep-bar-2"></div>
                <div class="viol-step"         id="vstep-bar-3"></div>
            </div>

            <!-- ── STEP 1: Choose violation type ── -->
            <div class="viol-panel active" id="vstep-1">
                <div class="viol-subject-card">
                    <strong id="viol-subject-name">--</strong>
                    <span id="viol-subject-info">--</span>
                </div>
                <span class="viol-label">Select Violation Type</span>
                <div class="viol-type-grid" id="viol-type-grid">
                    <!-- populated by JS -->
                </div>
                <div class="viol-modal-footer">
                    <button class="btn-viol-back" id="viol-cancel-btn">Cancel</button>
                    <button class="btn-viol-next" id="viol-step1-next" disabled>Next &rarr;</button>
                </div>
            </div>

            <!-- ── STEP 2: Notes + Reporter name ── -->
            <div class="viol-panel" id="vstep-2">
                <div class="viol-subject-card">
                    <strong id="viol-selected-type-display">--</strong>
                    <span id="viol-subject-info-2">--</span>
                </div>
                <span class="viol-label">Additional Notes <em style="font-weight:400;text-transform:none;">(optional)</em></span>
                <textarea class="viol-textarea" id="viol-notes" placeholder="Describe the incident briefly…"></textarea>
                <span class="viol-label" style="margin-top:16px;">Reported By</span>
                <input type="text" class="viol-reporter-input" id="viol-reporter" value="Gate Officer" placeholder="Your name or badge number">
                <div class="viol-modal-footer">
                    <button class="btn-viol-back" id="viol-step2-back">&larr; Back</button>
                    <button class="btn-viol-next" id="viol-step2-next">Submit Report</button>
                </div>
            </div>

            <!-- ── STEP 3: Confirmation ── -->
            <div class="viol-panel" id="vstep-3">
                <div class="viol-success">
                    <div class="viol-success-icon"><i class="fas fa-circle-check"></i></div>
                    <h4>Violation Recorded</h4>
                    <p>The report has been saved and will appear in the Violators Report.</p>
                    <div class="viol-summary-box" id="viol-summary-box">
                        <!-- filled by JS -->
                    </div>
                </div>
                <div class="viol-modal-footer" style="justify-content:center;">
                    <button class="btn-viol-next" id="viol-done-btn" style="max-width:200px;">Done</button>
                </div>
            </div>

        </div><!-- /.viol-modal-body -->
    </div><!-- /.viol-modal-box -->
</div><!-- /#violation-modal -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Live clock
function updateClock() {
    const now = new Date();
    document.getElementById('live-clock').textContent = now.toLocaleTimeString('en-GB');
}
updateClock();
setInterval(updateClock, 1000);

let pendingRfid = null;
let driverPreviewData = null;
let rfidCooldown = false;

const rfidInput = $('#rfid_input');
const driverCard = $('#driver-details');
const actionRow = $('#action-buttons');
const feeContainer = $('#fee-container');

// Focus on page load
$(document).on('click', () => rfidInput.focus());

// SUBMIT RFID -> Preview (no pending state, just show driver card)
$('#scanForm').on('submit', function(e) {
    e.preventDefault();
const rfid = rfidInput.val().trim();
    if (!rfid) return;
    if (pendingRfid) return; // already processing
    if (rfidCooldown) return; // cooldown active — ignore tap
    rfidCooldown = true;

    pendingRfid = rfid;
    rfidInput.val('');

    // Reset driver card
    $('#res-fullname').text('Loading...');
    $('#res-in-time').text('--:--');
    $('#res-out-time').text('--:--');
    $('#res-date').text('--');
    $('#res-service').text('--');
    $('#res-message').text('Fetching driver info...');
    feeContainer.addClass('hidden');
    actionRow.addClass('hidden');
    driverCard.hide();

    $.ajax({
        url: '<?= base_url('rfidScanner/previewTap') ?>',
        method: 'POST',
        data: { rfid_tag: rfid },
        success: function(res) {
if (res.status === 'found') {
    driverPreviewData = res;
    $('#res-fullname').text(res.full_name);
    $('#res-date').text(res.date);
    $('#res-service').text(res.service_line);
    $('#res-in-time').text(res.in_time || '--:--');
    $('#res-out-time').text(res.out_time || '--:--');
    $('#res-plate').text(res.plate_number || '--');
    $('#res-mmoa').text(res.mmoa_no || '--');
    $('#res-rfid').text(res.rfid_tag || '--');
    let tripMsg = `Trip count today: ${res.trip_count} · Next action: ${res.next_action}`;
    $('#res-message').text(tripMsg);

    // ---- Tapping driver profile image ----
    if (res.driver_profile_image) {
        $('.driver-avatar').html(`<img src="${res.driver_profile_image}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">`);
    } else {
        $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
    }

    // ---- Identity check (authorized drivers) only shown on TIME IN ----
    if (res.next_action === 'IN' && res.authorized_drivers && res.authorized_drivers.length > 0) {
        let html = '';
        res.authorized_drivers.forEach(function(driver) {
            let imgSrc = driver.profile_image || null;
            let imgHtml = imgSrc
                ? `<img src="${imgSrc}" class="auth-img" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                   <i class="fas fa-user-circle auth-img" style="display:none;font-size:3rem;color:var(--blue);"></i>`
                : `<i class="fas fa-user-circle auth-img" style="font-size:3rem;line-height:1;color:var(--blue);"></i>`;
            html += `
                <div class="auth-card">
                    ${imgHtml}
                    <div class="auth-name">${escapeHtml(driver.name)}</div>
                    <div class="auth-license">${escapeHtml(driver.license_no || 'No license')}</div>
                    ${driver.is_primary ? '<div class="primary-badge">PRIMARY</div>' : ''}
                </div>
            `;
        });
        $('#auth-drivers-list').html(html);
        $('#auth-drivers-section').show();
    } else {
        $('#auth-drivers-section').hide();
    }

    // OUT taps: auto-accept immediately — no officer review needed
    if (res.next_action === 'OUT') {
        driverCard.fadeIn(200);
        rfidCooldown = false;
        $('#btn-accept').trigger('click');
    } else {
        actionRow.removeClass('hidden');
        driverCard.fadeIn(200);
        rfidCooldown = false;
    }
} else if (res.status === 'duplicate') {
                $('#duplicate-card').fadeIn(200);
setTimeout(() => {
                    $('#duplicate-card').fadeOut(400);
                    rfidInput.val('').focus();
                    pendingRfid = null;
                    rfidCooldown = false;
                }, 4000);
} else {
                // RFID not found — hold cooldown for 2 seconds
                showToast('RFID not registered.', 'error');
                setTimeout(() => { rfidCooldown = false; }, 2000);
                resetAfterError();
            }
        },
        error: function() {
            showToast('Connection error. Please retry.', 'error');
            setTimeout(() => { rfidCooldown = false; }, 2000);
            resetAfterError();
        }
    });
});

// ACCEPT button -> process the tap
$('#btn-accept').on('click', function() {
    if (!pendingRfid) return;
    actionRow.addClass('hidden');
    $('#res-message').text('Processing attendance...');

    $.ajax({
        url: '<?= base_url('rfidScanner/processTap') ?>',
        method: 'POST',
        data: { rfid_tag: pendingRfid },
        success: function(res) {
            if (res.status === 'success') {
                // Update driver card with final data
                $('#res-in-time').text(res.in_time || '--:--');
                $('#res-out-time').text(res.out_time || '--:--');
                $('#res-message').text(res.status_message);
                if (res.fee > 0) {
                    $('#res-fee').text('₱ ' + res.fee.toFixed(2));
                    feeContainer.removeClass('hidden');
                } else {
                    feeContainer.addClass('hidden');
                }
                // Show success toast briefly
                showToast(`${res.action} successful for ${res.driver}`, 'success');
                // Keep card visible for 4 sec then reset
                setTimeout(resetScanner, 2000);
} else if (res.message && res.message.toLowerCase().includes('duplicate')) {
    // Show duplicate message inline — keep card visible, just swap the message
    $('#res-message').html('<span style="color:var(--error);font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' + res.message + '</span>');
    actionRow.addClass('hidden');
    showToast(res.message, 'error');
    setTimeout(resetScanner, 2000);
} else {
    showToast(res.message || 'Tap failed', 'error');
    resetAfterError();
}
            pendingRfid = null;
        },
        error: function() {
            showToast('Error processing tap. Please try again.', 'error');
            resetAfterError();
        }
    });
});

// REJECT button
$('#btn-reject').on('click', function() {
    if (!pendingRfid) return;
    pendingRfid = null;
    driverPreviewData = null;
    driverCard.fadeOut(150);
    actionRow.addClass('hidden');
    feeContainer.addClass('hidden');
    $('#auth-drivers-section').hide();
    $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
    $('#res-fullname').text('---');
    $('#res-message').text('--');
    $('#res-in-time').text('--:--');
    $('#res-out-time').text('--:--');
    showToast('Entry rejected by gate officer.', 'error');
    rfidInput.val('').focus();
});

function showToast(msg, type) {
    const toast = $('#result-toast');
    toast.removeClass('error success').addClass(type === 'error' ? 'error' : '');
    toast.html(`<i class="fas ${type === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle'}"></i> ${msg}`);
    toast.fadeIn(200);
    setTimeout(() => toast.fadeOut(500), 3500);
}

function resetAfterError() {
    pendingRfid = null;
    driverPreviewData = null;
    setTimeout(() => {
        driverCard.fadeOut();
        actionRow.addClass('hidden');
        feeContainer.addClass('hidden');
        $('#auth-drivers-section').hide();          // hide auth list
        $('.driver-avatar').html('<i class="fas fa-user-circle"></i>'); // reset avatar
        $('#res-fullname').text('---');
        $('#res-message').text('--');
        rfidInput.val('').focus();
    }, 2000);
}

function resetScanner() {
    driverCard.fadeOut();
    actionRow.addClass('hidden');
    feeContainer.addClass('hidden');
    $('#auth-drivers-section').hide();
    $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
    $('#res-fullname').text('---');
    $('#res-message').text('--');
    $('#res-in-time').text('--:--');
    $('#res-out-time').text('--:--');
    pendingRfid = null;
    driverPreviewData = null;
    rfidInput.val('').focus();
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, function(m) {
        if (m === '&') return '&amp;';
        if (m === '<') return '&lt;';
        if (m === '>') return '&gt;';
        return m;
    });
}

// ══════════════════════════════════════════════════
//  VIOLATION REPORT — multi-step modal logic
// ══════════════════════════════════════════════════

const VIOLATION_TYPES = [
    'Overspeeding', 'Overloading', 'Reckless Driving',
    'No Helmet (Boundary Rider)', 'Unauthorized Driver',
    'Expired License', 'Expired Registration',
    'No ID / Badge', 'Verbal Abuse', 'Other'
];

let violDriverId   = null;
let violVehicleId  = null;
let violDriverName = null;
let violationType  = null;
let violStep       = 1;

// Build type grid on page load
(function buildViolTypeGrid() {
    let html = '';
    VIOLATION_TYPES.forEach(type => {
        html += `<button type="button" class="viol-type-btn" data-type="${escapeHtml(type)}">${escapeHtml(type)}</button>`;
    });
    $('#viol-type-grid').html(html);
})();

// ── Show violation modal when button clicked ──
$(document).on('click', '#btn-violate', function() {
    if (!driverPreviewData) return;

    violDriverId   = driverPreviewData.driver_id ?? null;
    violVehicleId  = driverPreviewData.driver_id ?? null; // vehicle_id = driver row id
    violDriverName = driverPreviewData.full_name;
    violationType  = null;
    violStep       = 1;

    // Populate subject card
    $('#viol-subject-name').text(violDriverName);
    $('#viol-subject-info').text((driverPreviewData.plate_number || '--') + ' · ' + (driverPreviewData.service_line || '--'));
    $('#viol-subject-info-2').text((driverPreviewData.plate_number || '--') + ' · ' + (driverPreviewData.service_line || '--'));

    // Reset modal state
    $('#viol-notes').val('');
    $('#viol-reporter').val('Gate Officer');
    $('#viol-step1-next').prop('disabled', true);
    $('.viol-type-btn').removeClass('selected');
    goViolStep(1);

    $('#violation-modal').addClass('open');
});

// ── Type grid selection ──
$(document).on('click', '.viol-type-btn', function() {
    $('.viol-type-btn').removeClass('selected');
    $(this).addClass('selected');
    violationType = $(this).data('type');
    $('#viol-step1-next').prop('disabled', false);
});

// ── Step navigation ──
$('#viol-step1-next').on('click', function() {
    if (!violationType) return;
    $('#viol-selected-type-display').text(violationType);
    goViolStep(2);
});

$('#viol-step2-back').on('click', function() { goViolStep(1); });

$('#viol-step2-next').on('click', function() {
    const notes      = $('#viol-notes').val().trim();
    const reportedBy = $('#viol-reporter').val().trim() || 'Gate Officer';

    $(this).prop('disabled', true).text('Saving…');

    $.ajax({
        url: '<?= base_url('admin/saveViolation') ?>',
        method: 'POST',
        data: {
            driver_id:      violDriverId,
            vehicle_id:     violVehicleId,
            violation_type: violationType,
            notes:          notes,
            reported_by:    reportedBy,
        },
        success: function(res) {
            $('#viol-step2-next').prop('disabled', false).text('Submit Report');
            if (res.success) {
                // Fill summary
                const now = new Date();
                const timeStr = now.toLocaleTimeString('en-PH', {hour:'2-digit', minute:'2-digit'});
                $('#viol-summary-box').html(
                    `<strong>Driver:</strong> ${escapeHtml(violDriverName)}<br>` +
                    `<strong>Violation:</strong> ${escapeHtml(violationType)}<br>` +
                    (notes ? `<strong>Notes:</strong> ${escapeHtml(notes)}<br>` : '') +
                    `<strong>Reported by:</strong> ${escapeHtml(reportedBy)}<br>` +
                    `<strong>Time:</strong> ${timeStr}`
                );
                goViolStep(3);
            } else {
                alert('Failed to save: ' + (res.message || 'Unknown error'));
            }
        },
        error: function() {
            $('#viol-step2-next').prop('disabled', false).text('Submit Report');
            alert('Connection error. Please try again.');
        }
    });
});

$('#viol-done-btn').on('click', closeViolModal);
$('#viol-close-btn, #viol-cancel-btn').on('click', closeViolModal);

// Close modal on backdrop click
$('#violation-modal').on('click', function(e) {
    if ($(e.target).is('#violation-modal')) closeViolModal();
});

function goViolStep(step) {
    violStep = step;
    $('.viol-panel').removeClass('active');
    $('#vstep-' + step).addClass('active');

    // Update step bars
    for (let i = 1; i <= 3; i++) {
        const bar = $('#vstep-bar-' + i);
        bar.removeClass('active done');
        if (i < step)       bar.addClass('done');
        else if (i === step) bar.addClass('active');
    }
}

function closeViolModal() {
    $('#violation-modal').removeClass('open');
    violationType  = null;
    violDriverId   = null;
}

// ── Show/hide the violate button with the driver card ──
// Patch: show violate-row when driver card is shown, hide on reset

// We hook into the existing driverCard show/hide flow:
const _origFadeIn = $.fn.fadeIn;
// Instead, just watch for driverCard visibility in the existing AJAX callbacks:
// We need to add show/hide calls inside the existing success handler.
// Since we can't monkey-patch easily, we use a MutationObserver:
const _driverCardEl = document.getElementById('driver-details');
if (_driverCardEl) {
    const obs = new MutationObserver(() => {
        const visible = _driverCardEl.style.display !== 'none' && _driverCardEl.style.display !== '';
        document.getElementById('violate-row').style.display = visible ? 'flex' : 'none';
    });
    obs.observe(_driverCardEl, { attributes: true, attributeFilter: ['style'] });
}
</script>
</body>
</html>