<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTRAK · Live Terminal Display</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700;800&family=Inter:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --blue:       #003A8F;
            --blue-dk:    #0040CC;
            --ink:        #0A0E1A;
            --ink-soft:   #3A4160;
            --ink-muted:  #7B84A3;
            --surface:    #F4F6FB;
            --border:     rgba(0,0,0,0.07);
            --primary-lt: rgba(0,58,143,0.08);
            --bg-card:    #FFFFFF;
            --r2-color:   #059669;
            --r3-color:   #EA580C;
            --cat-color:  #7C3AED;
            --cat-light:  rgba(124,58,237,0.1);
            --ben-color:  #0284C7;
            --ben-light:  rgba(2,132,199,0.1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--ink);
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        /* ── TOP BAR ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            height: 56px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
            gap: 12px;
        }

        .topbar-brand { display: flex; align-items: center; gap: 12px; }

        .topbar-logo {
            width: 34px; height: 34px; border-radius: 9px;
            background: var(--blue); display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .topbar-logo i { color: #fff; font-size: 0.85rem; }

        .topbar-text {}
        .topbar-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.55rem; letter-spacing: 2px;
            text-transform: uppercase; color: var(--ink-muted);
            line-height: 1;
        }
        .topbar-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1rem; font-weight: 700;
            color: var(--ink); letter-spacing: -0.3px;
            line-height: 1.2;
        }
        .topbar-title span { color: var(--blue); }

        .topbar-right { display: flex; align-items: center; gap: 16px; }

        .live-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px;
            background: rgba(22,163,74,0.08);
            border: 1px solid rgba(22,163,74,0.2);
            border-radius: 20px;
            font-size: 0.65rem; font-weight: 600;
            color: #16A34A;
            font-family: 'DM Mono', monospace; letter-spacing: 1.5px;
        }
        .live-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: #22C55E;
            animation: pulse-dot 1.4s infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity:1; transform:scale(1); }
            50%       { opacity:0.5; transform:scale(0.75); }
        }

        #clock {
            font-family: 'DM Mono', monospace;
            font-size: 0.85rem; color: var(--ink-muted); letter-spacing: 2px;
        }

        /* ── STATUS STRIP ── */
        .status-strip {
            display: flex;
            background: var(--bg-card);
            border-bottom: 1.5px solid var(--border);
            flex-shrink: 0;
        }
        .status-item {
            flex: 1; display: flex; align-items: center; gap: 10px;
            padding: 9px 16px;
            border-right: 1px solid var(--border);
        }
        .status-item:last-child { border-right: none; }

        .status-item-icon {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; flex-shrink: 0;
        }
        .status-item-icon.green  { background: rgba(5,150,105,0.1);  color: var(--r2-color); }
        .status-item-icon.orange { background: rgba(234,88,12,0.1);   color: var(--r3-color); }
        .status-item-icon.purple { background: var(--cat-light);      color: var(--cat-color); }
        .status-item-icon.blue   { background: var(--ben-light);      color: var(--ben-color); }

        .status-text { display: flex; flex-direction: column; gap: 1px; }
        .status-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.55rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--ink-muted);
        }
        .status-value {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.95rem; font-weight: 700; line-height: 1;
        }
        .status-value.green  { color: var(--r2-color); }
        .status-value.orange { color: var(--r3-color); }
        .status-value.purple { color: var(--cat-color); }
        .status-value.blue   { color: var(--ben-color); }
        .status-value.navy   { color: var(--blue); }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 10px 14px 8px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
            overflow: hidden;
            min-height: 0;
        }

        /* ── MAIN LAYOUT ── */
        .main-layout {
            display: grid;
            grid-template-columns: 1fr 296px;
            gap: 8px;
            flex: 1;
            min-height: 0;
            overflow: hidden;
        }

        .cards-col {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-height: 0;
            overflow: hidden;
        }

        /* ── COUNT CARD BASE ── */
        .count-card {
            flex: 1;
            border-radius: 16px;
            border: 1.5px solid var(--border);
            background: var(--bg-card);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            min-width: 0;
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        /* Colored left bar */
        .count-card::before {
            content: '';
            position: absolute; top: 0; left: 0; bottom: 0;
            width: 4px;
            border-radius: 16px 0 0 16px;
        }
        .count-card.r2::before  { background: var(--r2-color); }
        .count-card.r3::before  { background: var(--r3-color); }
        .count-card.cat::before { background: var(--cat-color); }
        .count-card.ben::before { background: var(--ben-color); }

        /* Subtle tinted bg */
        .count-card.r2  { background: linear-gradient(135deg, #ffffff 60%, rgba(5,150,105,0.03) 100%); }
        .count-card.r3  { background: linear-gradient(135deg, #ffffff 60%, rgba(234,88,12,0.03) 100%); }
        .count-card.cat { background: linear-gradient(135deg, #ffffff 60%, rgba(124,58,237,0.03) 100%); }
        .count-card.ben { background: linear-gradient(135deg, #ffffff 60%, rgba(2,132,199,0.03) 100%); }

        .count-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.10);
        }

        /* Flash animation on update */
        .count-card.updated { animation: card-flash 0.5s ease; }
        @keyframes card-flash {
            0%   { filter: brightness(1); }
            40%  { filter: brightness(1.04); }
            100% { filter: brightness(1); }
        }

        /* Active filter — solid tinted border + lifted shadow */
        .count-card.active-filter {
            transform: translateY(-3px);
        }
        .count-card.r2.active-filter  {
            border-color: rgba(5,150,105,0.45);
            box-shadow: 0 8px 32px rgba(5,150,105,0.18);
            background: linear-gradient(135deg, #f0fdf8 60%, rgba(5,150,105,0.06) 100%);
        }
        .count-card.r3.active-filter  {
            border-color: rgba(234,88,12,0.45);
            box-shadow: 0 8px 32px rgba(234,88,12,0.18);
            background: linear-gradient(135deg, #fff7f0 60%, rgba(234,88,12,0.06) 100%);
        }
        .count-card.cat.active-filter {
            border-color: rgba(124,58,237,0.45);
            box-shadow: 0 8px 32px rgba(124,58,237,0.18);
            background: linear-gradient(135deg, #faf5ff 60%, rgba(124,58,237,0.06) 100%);
        }
        .count-card.ben.active-filter {
            border-color: rgba(2,132,199,0.45);
            box-shadow: 0 8px 32px rgba(2,132,199,0.18);
            background: linear-gradient(135deg, #f0f9ff 60%, rgba(2,132,199,0.06) 100%);
        }

        /* ── COUNT CARD INNER ── */
        .count-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px 14px 24px;
            flex: 1;
        }

        .count-main-left { display: flex; flex-direction: column; }

        .count-route-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.6rem; letter-spacing: 2.5px;
            text-transform: uppercase;
            font-weight: 500; margin-bottom: 4px;
        }
        .count-card.r2 .count-route-label { color: var(--r2-color); }
        .count-card.r3 .count-route-label { color: var(--r3-color); }

        .count-number {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: clamp(3rem, 6vw, 6.5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -4px;
        }
        .count-card.r2 .count-number { color: var(--r2-color); }
        .count-card.r3 .count-number { color: var(--r3-color); }

        .count-number.bump { animation: bump 0.35s ease; }
        @keyframes bump {
            0%   { transform: scale(1); }
            50%  { transform: scale(1.07); }
            100% { transform: scale(1); }
        }

        .count-footer-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.56rem; letter-spacing: 1.8px;
            text-transform: uppercase; color: var(--ink-muted);
            margin-top: 5px;
        }

        /* Icon — circular, no background box */
        .count-icon {
            width: 56px; height: 56px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; flex-shrink: 0;
            align-self: center;
            opacity: 0.18;
        }
        .count-card.r2  .count-icon { color: var(--r2-color); }
        .count-card.r3  .count-icon { color: var(--r3-color); }

        /* Stats row */
        .count-stats {
            display: flex;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,0.015);
        }
        .count-stat {
            flex: 1; padding: 9px 14px 9px 18px;
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column; gap: 2px;
        }
        .count-stat:last-child { border-right: none; }
        .count-stat-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.5rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--ink-muted);
        }
        .count-stat-value {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.92rem; font-weight: 700; color: var(--ink);
        }
        .count-stat-value.green  { color: var(--r2-color); }
        .count-stat-value.orange { color: var(--r3-color); }

        /* ── ROWS ── */
        .moto-row { display: flex; gap: 8px; flex: 1; min-height: 0; }
        .jeep-row { display: flex; gap: 8px; flex: 1; min-height: 0; }

        /* Jeep card inherits count-card styles */
        .jeep-card { flex: 1; }

        /* ── QUEUE PANEL ── */
        .queue-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            min-height: 0;
        }
        .queue-panel::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px; background: var(--blue);
        }

        .queue-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 16px 12px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .queue-header-left { display: flex; flex-direction: column; gap: 3px; }
        .queue-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.9rem; font-weight: 700; color: var(--ink);
            display: flex; align-items: center; gap: 7px;
        }
        .queue-title i { font-size: 0.8rem; color: var(--blue); }
        .queue-route-indicator {
            font-family: 'DM Mono', monospace;
            font-size: 0.55rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--ink-muted);
        }
        .queue-badge {
            font-family: 'DM Mono', monospace;
            font-size: 0.58rem; font-weight: 600; letter-spacing: 1px;
            padding: 4px 10px; border-radius: 20px;
            background: var(--primary-lt); color: var(--blue);
            flex-shrink: 0;
        }

        .queue-list {
            flex: 1; overflow-y: auto; padding: 10px 12px;
            display: flex; flex-direction: column; gap: 7px;
            scrollbar-width: thin; scrollbar-color: var(--border) transparent;
        }

        .queue-entry {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 10px;
            background: var(--bg-card);
            border: 1.5px solid var(--border);
            border-left: 4px solid transparent;
            transition: background 0.1s;
        }
        .queue-entry.r2  { border-left-color: var(--r2-color); }
        .queue-entry.r3  { border-left-color: var(--r3-color); }
        .queue-entry.cat { border-left-color: var(--cat-color); }
        .queue-entry.ben { border-left-color: var(--ben-color); }

        .queue-num {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.2rem; font-weight: 800;
            min-width: 28px; text-align: center; line-height: 1;
        }
        .queue-entry.r2  .queue-num { color: var(--r2-color); }
        .queue-entry.r3  .queue-num { color: var(--r3-color); }
        .queue-entry.cat .queue-num { color: var(--cat-color); }
        .queue-entry.ben .queue-num { color: var(--ben-color); }

        .queue-info { flex: 1; min-width: 0; }
        .queue-unit {
            font-weight: 600; font-size: 0.82rem; color: var(--ink);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .queue-route-tag {
            font-family: 'DM Mono', monospace;
            font-size: 0.52rem; font-weight: 700;
            padding: 2px 7px; border-radius: 20px;
            letter-spacing: 1px; flex-shrink: 0;
        }
        .queue-entry.r2  .queue-route-tag { background: rgba(5,150,105,0.1);  color: var(--r2-color); }
        .queue-entry.r3  .queue-route-tag { background: rgba(234,88,12,0.1);  color: var(--r3-color); }
        .queue-entry.cat .queue-route-tag { background: var(--cat-light);     color: var(--cat-color); }
        .queue-entry.ben .queue-route-tag { background: var(--ben-light);     color: var(--ben-color); }

        .queue-footer {
            padding: 10px 16px;
            border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            flex-shrink: 0;
        }
        .queue-footer-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.58rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--ink-muted);
        }
        .queue-total {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1rem; font-weight: 700; color: var(--blue);
        }
        .queue-empty {
            text-align: center; padding: 30px 16px;
            font-family: 'DM Mono', monospace;
            font-size: 0.68rem; color: var(--ink-muted); letter-spacing: 1.2px;
        }

        /* ── TICKER ── */
        .ticker {
            background: var(--blue);
            padding: 9px 0;
            font-size: 0.78rem; letter-spacing: 1.5px; font-weight: 500;
            white-space: nowrap; overflow: hidden;
            font-family: 'DM Mono', monospace;
            color: rgba(255,255,255,0.85);
            position: sticky; bottom: 0; flex-shrink: 0;
        }
        .ticker-inner {
            display: inline-block;
            animation: ticker 35s linear infinite;
            padding-left: 100%;
        }
        @keyframes ticker {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            .main-layout { grid-template-columns: 1fr; }
            .queue-panel  { min-height: 200px; flex: 0 0 200px; }
        }
        @media (max-width: 768px) {
            .topbar       { padding: 0 12px; }
            #clock        { display: none; }
            .page-body    { padding: 8px 8px 6px; gap: 6px; }
            .count-main   { padding: 12px 14px 10px; }
            .count-number { letter-spacing: -2px; }
            .count-icon   { width: 38px; height: 38px; font-size: 1rem; }
            .status-strip { display: none; }
        }
        @media (max-width: 480px) {
            .topbar-eyebrow { display: none; }
        }
    </style>
</head>
<body>

<!-- ── TOP BAR ── -->
<div class="topbar">
    <div class="topbar-brand">
        <div class="topbar-logo"><i class="fa-solid fa-terminal"></i></div>
        <div class="topbar-text">
            <div class="topbar-eyebrow">iTRAK · Terminal Operations</div>
            <div class="topbar-title">Smart <span>Terminal</span> Display</div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="live-pill">
            <div class="live-dot"></div>
            LIVE
        </div>
        <div id="clock">--:--:--</div>
    </div>
</div>

<!-- ── STATUS STRIP ── -->
<div class="status-strip">
    <div class="status-item">
        <div class="status-item-icon green"><i class="fa-solid fa-motorcycle"></i></div>
        <div class="status-text">
            <div class="status-label">R-2 Tupsan</div>
            <div class="status-value green" id="strip-r2">—</div>
        </div>
    </div>
    <div class="status-item">
        <div class="status-item-icon orange"><i class="fa-solid fa-motorcycle"></i></div>
        <div class="status-text">
            <div class="status-label">R-3 Naasag</div>
            <div class="status-value orange" id="strip-r3">—</div>
        </div>
    </div>
    <div class="status-item">
        <div class="status-item-icon purple"><i class="fa-solid fa-bus-simple"></i></div>
        <div class="status-text">
            <div class="status-label">Jeep Catarman</div>
            <div class="status-value purple" id="strip-cat">—</div>
        </div>
    </div>
    <div class="status-item">
        <div class="status-item-icon blue"><i class="fa-solid fa-bus-simple"></i></div>
        <div class="status-text">
            <div class="status-label">Jeep Benoni</div>
            <div class="status-value blue" id="strip-ben">—</div>
        </div>
    </div>
    <div class="status-item">
        <div class="status-item-icon" style="background:var(--primary-lt);color:var(--blue);">
            <i class="fa-solid fa-chart-line"></i>
        </div>
        <div class="status-text">
            <div class="status-label">Total Ready</div>
            <div class="status-value navy" id="strip-total">—</div>
        </div>
    </div>
</div>

<!-- ── PAGE BODY ── -->
<div class="page-body">
<div class="main-layout">

  <!-- LEFT: Vehicle Cards -->
  <div class="cards-col">

    <!-- ROW 1: Motorela Counts -->
    <div class="moto-row">
        <div class="count-card r2" id="r2-card" data-route="r2" onclick="filterQueue('r2')">
            <div class="count-main">
                <div class="count-main-left">
                    <div class="count-route-label">R-2 Tupsan</div>
                    <div class="count-number" id="r2-count"><?= (int)($r2_tupsan_available ?? 0) ?></div>
                    <div class="count-footer-label">Motorelas Ready</div>
                </div>
                <div class="count-icon"><i class="fa-solid fa-motorcycle"></i></div>
            </div>
            <div class="count-stats">
                <div class="count-stat">
                    <div class="count-stat-label">On Route</div>
                    <div class="count-stat-value green" id="r2-enroute">—</div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Today Total</div>
                    <div class="count-stat-value" id="r2-total-day">—</div>
                </div>
            </div>
        </div>

        <div class="count-card r3" id="r3-card" data-route="r3" onclick="filterQueue('r3')">
            <div class="count-main">
                <div class="count-main-left">
                    <div class="count-route-label">R-3 Naasag</div>
                    <div class="count-number" id="r3-count"><?= (int)($r3_naasag_available ?? 0) ?></div>
                    <div class="count-footer-label">Motorelas Ready</div>
                </div>
                <div class="count-icon"><i class="fa-solid fa-motorcycle"></i></div>
            </div>
            <div class="count-stats">
                <div class="count-stat">
                    <div class="count-stat-label">On Route</div>
                    <div class="count-stat-value orange" id="r3-enroute">—</div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Today Total</div>
                    <div class="count-stat-value" id="r3-total-day">—</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: Jeep Cards -->
    <?php
    $catUnits = array_values(array_filter($available_units ?? [], fn($u) => ($u['side'] ?? '') === 'Jeep Catarman'));
    $benUnits = array_values(array_filter($available_units ?? [], fn($u) => ($u['side'] ?? '') === 'Jeep Benoni'));
    ?>
    <div class="jeep-row">

        <!-- Jeep Catarman -->
        <div class="count-card jeep-card cat" id="cat-card" data-route="cat" onclick="filterQueue('cat')">
            <div class="count-main">
                <div class="count-main-left">
                    <div class="count-route-label" style="color:var(--cat-color);">Jeep Catarman</div>
                    <div class="count-number" id="cat-count" style="color:var(--cat-color);"><?= count($catUnits) ?></div>
                    <div class="count-footer-label">Jeepneys Ready</div>
                </div>
                <div class="count-icon" style="color:var(--cat-color);">
                    <i class="fa-solid fa-bus-simple"></i>
                </div>
            </div>
            <div class="count-stats">
                <div class="count-stat">
                    <div class="count-stat-label">Waiting</div>
                    <div class="count-stat-value" style="color:var(--cat-color);" id="cat-waiting"><?= count($catUnits) ?></div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Dispatched</div>
                    <div class="count-stat-value" id="cat-dispatched">—</div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Status</div>
                    <div class="count-stat-value" style="color:var(--r2-color);font-size:0.75rem;">ACTIVE</div>
                </div>
            </div>
        </div>

        <!-- Jeep Benoni -->
        <div class="count-card jeep-card ben" id="ben-card" data-route="ben" onclick="filterQueue('ben')">
            <div class="count-main">
                <div class="count-main-left">
                    <div class="count-route-label" style="color:var(--ben-color);">Jeep Benoni</div>
                    <div class="count-number" id="ben-count" style="color:var(--ben-color);"><?= count($benUnits) ?></div>
                    <div class="count-footer-label">Jeepneys Ready</div>
                </div>
                <div class="count-icon" style="color:var(--ben-color);">
                    <i class="fa-solid fa-bus-simple"></i>
                </div>
            </div>
            <div class="count-stats">
                <div class="count-stat">
                    <div class="count-stat-label">Waiting</div>
                    <div class="count-stat-value" style="color:var(--ben-color);" id="ben-waiting"><?= count($benUnits) ?></div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Dispatched</div>
                    <div class="count-stat-value" id="ben-dispatched">—</div>
                </div>
                <div class="count-stat">
                    <div class="count-stat-label">Status</div>
                    <div class="count-stat-value" style="color:var(--r2-color);font-size:0.75rem;">ACTIVE</div>
                </div>
            </div>
        </div>

    </div><!-- /jeep-row -->

  </div><!-- /cards-col -->

  <!-- RIGHT: Queue Panel -->
  <div class="queue-panel">
    <div class="queue-header">
        <div class="queue-header-left">
            <div class="queue-title">
                <i class="fa-solid fa-list-ol"></i>
                Terminal Queue
            </div>
            <div class="queue-route-indicator" id="queue-route-indicator">ALL ROUTES</div>
        </div>
        <span class="queue-badge" id="queue-count-badge">0 IN QUEUE</span>
    </div>
    <div class="queue-list" id="queue-list"></div>
    <div class="queue-footer">
        <span class="queue-footer-label">Showing in Terminal</span>
        <span class="queue-total" id="queue-total-count"><?= count($available_units ?? []) ?></span>
    </div>
  </div><!-- /queue-panel -->

</div><!-- /main-layout -->
</div><!-- /page-body -->

<!-- ── TICKER ── -->
<div class="ticker">
    <span class="ticker-inner">
        🛵&nbsp;&nbsp;Welcome to Smart Terminal &nbsp;•&nbsp; Please have your exact fare ready &nbsp;•&nbsp; Wear face masks as per terminal policy &nbsp;•&nbsp; Thank you for your cooperation &nbsp;•&nbsp; Safe travels! &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;🛵&nbsp;&nbsp;Welcome to Smart Terminal &nbsp;•&nbsp; Please have your exact fare ready &nbsp;•&nbsp; Wear face masks as per terminal policy &nbsp;•&nbsp; Thank you for your cooperation &nbsp;•&nbsp; Safe travels!
    </span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// ── Clock ──
(function tickClock() {
    document.getElementById('clock').textContent = new Date().toLocaleTimeString('en-PH', { hour12: false });
    setTimeout(tickClock, 1000);
})();

// ── Live state ──
let prevR2 = <?= (int)($r2_tupsan_available ?? 0) ?>;
let prevR3 = <?= (int)($r3_naasag_available ?? 0) ?>;

// ── All units embedded from PHP ──
const allUnits = <?php
    $units = $available_units ?? [];
// NEW
$mapped = array_map(function($u) {
    $side = $u['side'] ?? '';
    $cls = match(true) {
        str_contains($side, 'Catarman') => 'cat',
        str_contains($side, 'Benoni')   => 'ben',
        str_contains($side, 'R-2') || str_contains($side, 'Tupsan') => 'r2',
        str_contains($side, 'R-3') || str_contains($side, 'Naasag') => 'r3',
        default => 'r2'
    };
    $tag = match($cls) { 'r2'=>'R-2','r3'=>'R-3','cat'=>'CAT','ben'=>'BEN' };
    return [
        'driver' => $u['driver_name'] ?? 'Driver',
        'photo'  => $u['tapper_photo'] ?? null,
        'cls'    => $cls,
        'tag'    => $tag,
    ];
}, $units);
    echo json_encode(array_values($mapped));
?>;

const routeLabels = { r2:'R-2 Tupsan', r3:'R-3 Naasag', cat:'Jeep Catarman', ben:'Jeep Benoni', all:'All Routes' };
let activeRoute = 'all';

function renderQueue(route) {
    const list      = document.getElementById('queue-list');
    const filtered  = route === 'all' ? allUnits : allUnits.filter(u => u.cls === route);
    const badge     = document.getElementById('queue-count-badge');
    const total     = document.getElementById('queue-total-count');
    const indicator = document.getElementById('queue-route-indicator');

    badge.textContent     = filtered.length + ' IN QUEUE';
    total.textContent     = filtered.length;
    indicator.textContent = routeLabels[route] || 'ALL ROUTES';

    if (filtered.length === 0) {
        list.innerHTML = '<div class="queue-empty">NO UNITS FOR THIS ROUTE</div>';
        return;
    }
// NEW
list.innerHTML = filtered.map((u, i) => {
    const baseUrl = '<?= base_url('uploads/profile_images/') ?>';
    const avatarHtml = u.photo
        ? `<img src="${baseUrl}${u.photo}" style="width:28px;height:28px;border-radius:50%;object-fit:cover;flex-shrink:0;" onerror="this.style.display='none'">`
        : `<i class="fas fa-user-circle" style="font-size:1.4rem;color:var(--ink-muted);flex-shrink:0;"></i>`;
    return `
        <div class="queue-entry ${u.cls}">
            <div class="queue-num">${i + 1}</div>
            ${avatarHtml}
            <div class="queue-info">
                <div class="queue-unit">${u.driver}</div>
            </div>
            <div class="queue-route-tag">${u.tag}</div>
        </div>
    `;
}).join('');
}

function filterQueue(route) {
    if (activeRoute === route) {
        activeRoute = 'all';
    } else {
        activeRoute = route;
    }
    document.querySelectorAll('.count-card').forEach(c => c.classList.remove('active-filter'));
    if (activeRoute !== 'all') {
        const el = document.querySelector(`.count-card[data-route="${activeRoute}"]`);
        if (el) el.classList.add('active-filter');
    }
    renderQueue(activeRoute);
}

// ── Initial queue render ──
renderQueue('all');

// ── Mock data ──
let prevCatCount = <?= count(array_filter($available_units ?? [], fn($u) => ($u['side'] ?? '') === 'Jeep Catarman')) ?>;
let prevBenCount = <?= count(array_filter($available_units ?? [], fn($u) => ($u['side'] ?? '') === 'Jeep Benoni')) ?>;

let mockCatCount  = prevCatCount || 1;
let mockBenCount  = prevBenCount || 2;
let mockR2Enroute = 3, mockR3Enroute = 2;
let mockR2Total   = 8, mockR3Total   = 1;
let mockCatDisp   = 3, mockBenDisp   = 2;

function randomizeMockJeepCounts() {
    mockCatCount  = Math.min(15, Math.max(2,  mockCatCount  + Math.floor(Math.random() * 5) - 2));
    mockBenCount  = Math.min(12, Math.max(1,  mockBenCount  + Math.floor(Math.random() * 5) - 2));
    mockR2Enroute = Math.min(10, Math.max(0,  mockR2Enroute + (Math.random() > 0.5 ? 1 : -1)));
    mockR3Enroute = Math.min(8,  Math.max(0,  mockR3Enroute + (Math.random() > 0.5 ? 1 : -1)));
    mockCatDisp   = Math.min(20, Math.max(0,  mockCatDisp   + (Math.random() > 0.4 ? 1 : 0)));
    mockBenDisp   = Math.min(18, Math.max(0,  mockBenDisp   + (Math.random() > 0.4 ? 1 : 0)));
    mockR2Total  += (Math.random() > 0.6 ? 1 : 0);
    mockR3Total  += (Math.random() > 0.7 ? 1 : 0);
}

function setText(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
}

function animateCount(elId, cardId, newVal, prevVal) {
    if (newVal !== prevVal) {
        const el   = document.getElementById(elId);
        const card = cardId ? document.getElementById(cardId) : null;
        if (!el) return;
        el.classList.remove('bump');
        if (card) card.classList.remove('updated');
        void el.offsetWidth;
        el.textContent = newVal;
        el.classList.add('bump');
        if (card) card.classList.add('updated');
    }
}

function updateStatusStrip(r2, r3, cat, ben) {
    setText('strip-r2',    r2  + ' ready');
    setText('strip-r3',    r3  + ' ready');
    setText('strip-cat',   cat + ' ready');
    setText('strip-ben',   ben + ' ready');
    setText('strip-total', (r2 + r3 + cat + ben) + ' units');
}

function updateSupplementary() {
    setText('r2-enroute',     mockR2Enroute);
    setText('r3-enroute',     mockR3Enroute);
    setText('r2-total-day',   mockR2Total);
    setText('r3-total-day',   mockR3Total);
    setText('cat-waiting',    mockCatCount);
    setText('cat-dispatched', mockCatDisp);
    setText('ben-waiting',    mockBenCount);
    setText('ben-dispatched', mockBenDisp);
}

function refresh() {
    $.getJSON('<?= base_url('passenger/getLiveStats') ?>', function(data) {
        animateCount('r2-count', 'r2-card', data.r2_tupsan, prevR2);
        animateCount('r3-count', 'r3-card', data.r3_naasag, prevR3);
        prevR2 = data.r2_tupsan;
        prevR3 = data.r3_naasag;
        updateStatusStrip(prevR2, prevR3, mockCatCount, mockBenCount);
    }).fail(function() {
        updateStatusStrip(prevR2, prevR3, mockCatCount, mockBenCount);
    });
    randomizeMockJeepCounts();
    animateCount('cat-count', 'cat-card', mockCatCount, prevCatCount);
    animateCount('ben-count', 'ben-card', mockBenCount, prevBenCount);
    prevCatCount = mockCatCount;
    prevBenCount = mockBenCount;
    updateSupplementary();
}

document.getElementById('cat-count').textContent = mockCatCount;
document.getElementById('ben-count').textContent = mockBenCount;
updateSupplementary();
updateStatusStrip(prevR2, prevR3, mockCatCount, mockBenCount);

setInterval(refresh, 300000000000000);
</script>

</body>
</html>