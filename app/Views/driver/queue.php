<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTRAK · Driver Queue</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700;800&family=Inter:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --blue:      #003A8F;
            --ink:       #0A0E1A;
            --ink-soft:  #3A4160;
            --ink-muted: #7B84A3;
            --surface:   #F4F6FB;
            --border:    rgba(0,0,0,0.07);
            --bg-card:   #FFFFFF;
            --r2-color:  #059669;
            --r3-color:  #EA580C;
            --out-color: #2563EB;
            --in-color:  #059669;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            height: 56px;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            gap: 12px;
            position: sticky; top: 0; z-index: 10;
        }

        .topbar-brand { display: flex; align-items: center; gap: 10px; }
        .topbar-logo {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--blue);
            display: flex; align-items: center; justify-content: center;
        }
        .topbar-logo i { color: #fff; font-size: 0.8rem; }
        .topbar-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.5rem; letter-spacing: 2px;
            text-transform: uppercase; color: var(--ink-muted); line-height: 1;
        }
        .topbar-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.95rem; font-weight: 700; color: var(--ink); letter-spacing: -0.3px;
        }
        .topbar-title span { color: var(--blue); }

        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .live-pill {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px;
            background: rgba(22,163,74,0.08);
            border: 1px solid rgba(22,163,74,0.2);
            border-radius: 20px;
            font-size: 0.6rem; font-weight: 600;
            color: #16A34A;
            font-family: 'DM Mono', monospace; letter-spacing: 1.5px;
        }
        .live-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22C55E;
            animation: pulse-dot 1.4s infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity:1; transform:scale(1); }
            50%       { opacity:0.5; transform:scale(0.75); }
        }

        #clock {
            font-family: 'DM Mono', monospace;
            font-size: 0.8rem; color: var(--ink-muted); letter-spacing: 1.5px;
        }

        .btn-logout {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 12px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.78rem; color: var(--ink-soft);
            cursor: pointer; text-decoration: none;
            transition: background 0.15s;
        }
        .btn-logout:hover { background: var(--surface); }

        /* ── MY POSITION BANNER ── */
        .my-banner {
            margin: 16px 16px 0;
            padding: 14px 18px;
            border-radius: 12px;
            display: flex; align-items: center; gap: 14px;
        }
        .my-banner.on-road {
            background: rgba(37,99,235,0.06);
            border: 1px solid rgba(37,99,235,0.18);
        }
        .my-banner.in-terminal {
            background: rgba(5,150,105,0.06);
            border: 1px solid rgba(5,150,105,0.18);
        }
        .my-banner.not-tapped {
            background: rgba(123,132,163,0.06);
            border: 1px solid var(--border);
        }

        .my-banner-icon {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .on-road .my-banner-icon   { background: rgba(37,99,235,0.12); color: #2563EB; }
        .in-terminal .my-banner-icon { background: rgba(5,150,105,0.12); color: var(--in-color); }
        .not-tapped .my-banner-icon { background: rgba(123,132,163,0.1); color: var(--ink-muted); }

        .my-banner-body { flex: 1; }
        .my-banner-name {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.95rem; font-weight: 700; color: var(--ink);
        }
        .my-banner-sub {
            font-size: 0.78rem; color: var(--ink-muted); margin-top: 2px;
        }

        .my-position-badge {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.6rem; font-weight: 800;
            line-height: 1;
            color: #2563EB;
        }
        .my-position-label {
            font-family: 'DM Mono', monospace;
            font-size: 0.5rem; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--ink-muted);
            text-align: center;
        }

        /* ── PAGE BODY ── */
        .page-body {
            padding: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media (max-width: 640px) {
            .page-body { grid-template-columns: 1fr; }
        }

        /* ── PANEL ── */
        .panel {
            background: var(--bg-card);
            border-radius: 14px;
            border: 1.5px solid var(--border);
            overflow: hidden;
        }

        .panel-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title-wrap { display: flex; align-items: center; gap: 10px; }
        .panel-icon {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; flex-shrink: 0;
        }
        .panel-icon.out { background: rgba(37,99,235,0.1); color: #2563EB; }
        .panel-icon.in  { background: rgba(5,150,105,0.1); color: var(--in-color); }

        .panel-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.95rem; font-weight: 700; color: var(--ink);
        }
        .panel-sub {
            font-size: 0.72rem; color: var(--ink-muted); margin-top: 1px;
        }

        .panel-count {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.4rem; font-weight: 800;
        }
        .panel-count.out { color: #2563EB; }
        .panel-count.in  { color: var(--in-color); }

        /* ── QUEUE LIST ── */
        .queue-list { padding: 8px 0; }

        .queue-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 16px;
            transition: background 0.12s;
        }
        .queue-item:hover { background: var(--surface); }
        .queue-item.is-me {
            background: rgba(37,99,235,0.05);
            border-left: 3px solid #2563EB;
        }
        .queue-item.is-me.in-side {
            background: rgba(5,150,105,0.05);
            border-left: 3px solid var(--in-color);
        }

        /* Position number */
        .queue-pos {
            font-family: 'DM Mono', monospace;
            font-size: 0.7rem; font-weight: 500;
            color: var(--ink-muted);
            width: 22px; text-align: center; flex-shrink: 0;
        }
        .queue-pos.first {
            color: #2563EB; font-weight: 700;
        }

        /* Avatar */
        .queue-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--surface); border: 1.5px solid var(--border);
            overflow: hidden; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.8rem; font-weight: 700; color: var(--ink-muted);
        }
        .queue-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .queue-avatar.me-avatar { border-color: #2563EB; }
        .in-side .queue-avatar.me-avatar { border-color: var(--in-color); }

        /* Info */
        .queue-info { flex: 1; min-width: 0; }
        .queue-name {
            font-size: 0.85rem; font-weight: 600; color: var(--ink);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .queue-meta {
            font-family: 'DM Mono', monospace;
            font-size: 0.65rem; color: var(--ink-muted); margin-top: 1px;
        }

        /* Time */
        .queue-time {
            font-family: 'DM Mono', monospace;
            font-size: 0.65rem; color: var(--ink-muted);
            text-align: right; flex-shrink: 0;
        }
        .queue-time .elapsed {
            font-size: 0.6rem; color: var(--ink-muted);
        }

        /* Next badge */
        .next-badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 7px;
            background: rgba(37,99,235,0.1);
            border-radius: 20px;
            font-size: 0.6rem; font-weight: 700;
            color: #2563EB;
            font-family: 'DM Mono', monospace; letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* Me badge */
        .me-badge {
            display: inline-flex; align-items: center;
            padding: 2px 7px;
            background: rgba(37,99,235,0.12);
            border-radius: 20px;
            font-size: 0.58rem; font-weight: 700;
            color: #2563EB;
            font-family: 'DM Mono', monospace;
            flex-shrink: 0;
        }
        .in-side .me-badge {
            background: rgba(5,150,105,0.12);
            color: var(--in-color);
        }

        /* Empty */
        .queue-empty {
            padding: 28px 16px;
            text-align: center;
            color: var(--ink-muted);
            font-size: 0.82rem;
        }
        .queue-empty i { font-size: 1.5rem; margin-bottom: 8px; opacity: 0.4; display: block; }

        /* Divider between queue items */
        .queue-item + .queue-item {
            border-top: 1px solid var(--border);
        }

        /* ── REFRESH NOTE ── */
        .refresh-note {
            text-align: center;
            font-size: 0.72rem; color: var(--ink-muted);
            padding: 12px 0 20px;
            font-family: 'DM Mono', monospace;
            letter-spacing: 0.5px;
        }
        .refresh-note span { color: var(--blue); font-weight: 600; }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="topbar-brand">
        <div class="topbar-logo"><i class="fas fa-route"></i></div>
        <div>
            <div class="topbar-eyebrow">Terminal System</div>
            <div class="topbar-title">i<span>TRAK</span></div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="live-pill"><div class="live-dot"></div>LIVE</div>
        <div id="clock"></div>
        <a href="<?= base_url('auth/driverLogout') ?>" class="btn-logout">
            <i class="fas fa-right-from-bracket"></i> Sign Out
        </a>
    </div>
</div>

<?php
    $vehicleId   = session()->get('vehicle_id');
    $driverName  = session()->get('driver_name');

$myOnRoad = false;
    $myQueuePos = 0;
    foreach ($on_road as $i => $q) {
        if ((int)$q['vehicle_id'] === (int)$vehicleId) { $myOnRoad = true; $myQueuePos = $i + 1; break; }
    }

    $myInTerminal = false;
    foreach ($in_terminal as $t) {
        if ((int)$t['vehicle_id'] === (int)$vehicleId) { $myInTerminal = true; break; }
    }

    $routeLabel = $service_line ?? 'Route';
?>

<!-- MY STATUS BANNER -->
<div class="my-banner <?= $myOnRoad ? 'on-road' : ($myInTerminal ? 'in-terminal' : 'not-tapped') ?>">
    <div class="my-banner-icon">
        <i class="fas <?= $myOnRoad ? 'fa-car-side' : ($myInTerminal ? 'fa-square-parking' : 'fa-circle-question') ?>"></i>
    </div>
    <div class="my-banner-body">
        <div class="my-banner-name"><?= esc($driverName) ?></div>
        <div class="my-banner-sub">
            <?php if ($myOnRoad): ?>
                You are currently <strong>on the road</strong> — Queue position #<?= $myQueuePos ?> · <?= esc($routeLabel) ?>
            <?php elseif ($myInTerminal): ?>
                You are currently <strong>in the terminal</strong> · <?= esc($routeLabel) ?>
            <?php else: ?>
                You have not tapped in yet today · <?= esc($routeLabel) ?>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($myOnRoad && $myQueuePos): ?>
    <div>
        <div class="my-position-badge"><?= $myQueuePos ?></div>
        <div class="my-position-label">IN QUEUE</div>
    </div>
    <?php endif; ?>
</div>

<!-- PANELS -->
<div class="page-body">

    <!-- MY ROUTE — In Terminal (highlighted) -->
    <div class="panel" id="panel-my-terminal">
        <div class="panel-header">
            <div class="panel-title-wrap">
                <div class="panel-icon in"><i class="fas fa-square-parking"></i></div>
                <div>
                    <div class="panel-title"><?= esc($routeLabel) ?> — Terminal</div>
                    <div class="panel-sub">Your route · currently parked</div>
                </div>
            </div>
            <div class="panel-count in" id="count-my"><?= count($in_terminal) ?></div>
        </div>
        <div class="queue-list" id="my-terminal-list">
            <?php if (empty($in_terminal)): ?>
                <div class="queue-empty">
                    <i class="fas fa-square-parking"></i>
                    No motorelas currently in terminal
                </div>
            <?php else: ?>
                <?php foreach ($in_terminal as $i => $row):
                    $isMe    = (int)$row['vehicle_id'] === (int)$vehicleId;
                    $initials = strtoupper(substr($row['driver_name'], 0, 2));
                    $elapsed  = '';
                    if (!empty($row['in_time'])) {
                        $mins = round((time() - strtotime($row['in_time'])) / 60);
                        $elapsed = $mins < 60 ? $mins . 'm ago' : floor($mins/60) . 'h ' . ($mins%60) . 'm ago';
                    }
                ?>
                <div class="queue-item in-side <?= $isMe ? 'is-me' : '' ?>">
                    <div class="queue-pos"><?= $i + 1 ?></div>
                    <div class="queue-avatar <?= $isMe ? 'me-avatar' : '' ?>">
                        <?php if (!empty($row['profile_image'])): ?>
                            <img src="<?= base_url('uploads/profile_images/' . $row['profile_image']) ?>" alt="">
                        <?php else: ?>
                            <?= $initials ?>
                        <?php endif; ?>
                    </div>
                    <div class="queue-info">
                        <div class="queue-name"><?= esc($row['driver_name']) ?></div>
                        <div class="queue-meta">
                            <?= esc($row['unit_number'] ?? 'N/A') ?> · <?= esc($row['plate_number'] ?? '—') ?>
                            <?php if (!empty($row['mmoa_no'])): ?> · #<?= esc($row['mmoa_no']) ?><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <div class="queue-time"><?= !empty($row['in_time']) ? date('h:i A', strtotime($row['in_time'])) : '—' ?></div>
                        <div class="queue-time elapsed"><?= $elapsed ?></div>
                        <?php if ($isMe): ?>
                            <div class="me-badge in-side">YOU</div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- OTHER ROUTE — In Terminal (read-only reference) -->
    <div class="panel" id="panel-other-terminal">
        <div class="panel-header">
            <div class="panel-title-wrap">
                <div class="panel-icon" style="background:rgba(123,132,163,0.1);color:var(--ink-muted)">
                    <i class="fas fa-square-parking"></i>
                </div>
                <div>
                    <div class="panel-title"><?= esc($other_route_label) ?> — Terminal</div>
                    <div class="panel-sub">Other route · currently parked</div>
                </div>
            </div>
            <div class="panel-count" style="color:var(--ink-muted)" id="count-other"><?= count($other_terminal) ?></div>
        </div>
        <div class="queue-list" id="other-terminal-list">
            <?php if (empty($other_terminal)): ?>
                <div class="queue-empty">
                    <i class="fas fa-square-parking"></i>
                    No motorelas currently in terminal
                </div>
            <?php else: ?>
                <?php foreach ($other_terminal as $i => $row):
                    $initials = strtoupper(substr($row['driver_name'], 0, 2));
                    $elapsed  = '';
                    if (!empty($row['in_time'])) {
                        $mins = round((time() - strtotime($row['in_time'])) / 60);
                        $elapsed = $mins < 60 ? $mins . 'm ago' : floor($mins/60) . 'h ' . ($mins%60) . 'm ago';
                    }
                ?>
                <div class="queue-item in-side">
                    <div class="queue-pos"><?= $i + 1 ?></div>
                    <div class="queue-avatar">
                        <?php if (!empty($row['profile_image'])): ?>
                            <img src="<?= base_url('uploads/profile_images/' . $row['profile_image']) ?>" alt="">
                        <?php else: ?>
                            <?= $initials ?>
                        <?php endif; ?>
                    </div>
                    <div class="queue-info">
                        <div class="queue-name"><?= esc($row['driver_name']) ?></div>
                        <div class="queue-meta">
                            <?= esc($row['unit_number'] ?? 'N/A') ?> · <?= esc($row['plate_number'] ?? '—') ?>
                            <?php if (!empty($row['mmoa_no'])): ?> · #<?= esc($row['mmoa_no']) ?><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <div class="queue-time"><?= !empty($row['in_time']) ? date('h:i A', strtotime($row['in_time'])) : '—' ?></div>
                        <div class="queue-time elapsed"><?= $elapsed ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="my-banner <?= $myInTerminal ? 'in-terminal' : 'not-tapped' ?>">
    <div class="my-banner-icon">
        <i class="fas <?= $myInTerminal ? 'fa-square-parking' : 'fa-circle-question' ?>"></i>
    </div>
    <div class="my-banner-body">
        <div class="my-banner-name"><?= esc($driverName) ?></div>
        <div class="my-banner-sub">
            <?php if ($myInTerminal): ?>
                You are currently <strong>in the terminal</strong> · <?= esc($routeLabel) ?>
            <?php else: ?>
                You have not tapped in yet today · <?= esc($routeLabel) ?>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>

<div class="refresh-note">Auto-refreshes every <span>15 seconds</span></div>

<script>
// Clock
function updateClock() {
    const now = new Date();
    const h = now.getHours() % 12 || 12;
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');
    const ampm = now.getHours() >= 12 ? 'PM' : 'AM';
    document.getElementById('clock').textContent = `${h}:${m}:${s} ${ampm}`;
}
setInterval(updateClock, 1000);
updateClock();

// Live refresh via AJAX
function refreshQueue() {
    fetch('<?= base_url('driver/getLiveQueue') ?>')
        .then(r => r.json())
        .then(data => {
            if (data.error) return;
            renderTerminal('my-terminal-list', 'count-my', data.in_terminal, true);
            renderTerminal('other-terminal-list', 'count-other', data.other_terminal, false);
        })
        .catch(() => {});
}

function renderTerminal(listId, countId, list, showMe) {
    const el = document.getElementById(listId);
    document.getElementById(countId).textContent = list.length;
    if (list.length === 0) {
        el.innerHTML = `<div class="queue-empty"><i class="fas fa-square-parking"></i>No motorelas currently in terminal</div>`;
        return;
    }
    el.innerHTML = list.map((row, i) => {
        const isMe    = showMe && parseInt(row.vehicle_id) === MY_VEHICLE_ID;
        const meClass = isMe ? 'me-avatar' : '';
        const inTime  = row.in_time ? new Date(row.in_time).toLocaleTimeString('en-PH', {hour:'2-digit',minute:'2-digit'}) : '—';
        return `
        <div class="queue-item in-side ${isMe ? 'is-me' : ''}">
            <div class="queue-pos">${i+1}</div>
            ${avatarHtml(row, meClass)}
            <div class="queue-info">
                <div class="queue-name">${row.driver_name}</div>
                <div class="queue-meta">${row.unit_number||'N/A'} · ${row.plate_number||'—'}${row.mmoa_no ? ' · #'+row.mmoa_no : ''}</div>
            </div>
            <div>
                <div class="queue-time">${inTime}</div>
                <div class="queue-time elapsed">${elapsed(row.in_time)}</div>
                ${isMe ? '<div class="me-badge in-side">YOU</div>' : ''}
            </div>
        </div>`;
    }).join('');
}

const MY_VEHICLE_ID = <?= (int)$vehicleId ?>;

function avatarHtml(row, isMeClass) {
    const initials = (row.driver_name || '').substring(0, 2).toUpperCase();
    if (row.profile_image) {
        const src = `<?= base_url('uploads/profile_images/') ?>${row.profile_image}`;
        return `<div class="queue-avatar ${isMeClass}"><img src="${src}" alt=""></div>`;
    }
    return `<div class="queue-avatar ${isMeClass}">${initials}</div>`;
}

function elapsed(timeStr) {
    if (!timeStr) return '';
    const mins = Math.round((Date.now() - new Date(timeStr).getTime()) / 60000);
    if (mins < 60) return mins + 'm ago';
    return Math.floor(mins/60) + 'h ' + (mins % 60) + 'm ago';
}

function renderQueue(queue, inTerminal, myPosition) {
    // On-road
    const qList = document.getElementById('queue-list');
    document.getElementById('count-out').textContent = queue.length;
    if (queue.length === 0) {
        qList.innerHTML = `<div class="queue-empty"><i class="fas fa-road"></i>No motorelas currently on the road</div>`;
    } else {
        qList.innerHTML = queue.map((row, i) => {
            const isMe   = parseInt(row.vehicle_id) === MY_VEHICLE_ID;
            const isNext = i === 0;
            const meClass = isMe ? 'me-avatar' : '';
            const outTime = row.out_time ? new Date(row.out_time).toLocaleTimeString('en-PH', {hour:'2-digit',minute:'2-digit'}) : '—';
            return `
            <div class="queue-item ${isMe ? 'is-me' : ''}">
                <div class="queue-pos ${isNext ? 'first' : ''}">${i+1}</div>
                ${avatarHtml(row, meClass)}
                <div class="queue-info">
                    <div class="queue-name">${row.driver_name}</div>
                    <div class="queue-meta">${row.unit_number||'N/A'} · ${row.plate_number||'—'}${row.mmoa_no ? ' · #'+row.mmoa_no : ''}</div>
                    ${isNext ? '<div class="next-badge"><i class="fas fa-arrow-right"></i> PARKS NEXT</div>' : ''}
                </div>
                <div>
                    <div class="queue-time">${outTime}</div>
                    <div class="queue-time elapsed">${elapsed(row.out_time)}</div>
                    ${isMe ? '<div class="me-badge">YOU</div>' : ''}
                </div>
            </div>`;
        }).join('');
    }

    // In terminal
    const tList = document.getElementById('terminal-list');
    document.getElementById('count-in').textContent = inTerminal.length;
    if (inTerminal.length === 0) {
        tList.innerHTML = `<div class="queue-empty"><i class="fas fa-square-parking"></i>No motorelas currently in the terminal</div>`;
    } else {
        tList.innerHTML = inTerminal.map((row, i) => {
            const isMe   = parseInt(row.vehicle_id) === MY_VEHICLE_ID;
            const meClass = isMe ? 'me-avatar' : '';
            const inTime  = row.in_time ? new Date(row.in_time).toLocaleTimeString('en-PH', {hour:'2-digit',minute:'2-digit'}) : '—';
            return `
            <div class="queue-item in-side ${isMe ? 'is-me' : ''}">
                <div class="queue-pos">${i+1}</div>
                ${avatarHtml(row, meClass)}
                <div class="queue-info">
                    <div class="queue-name">${row.driver_name}</div>
                    <div class="queue-meta">${row.unit_number||'N/A'} · ${row.plate_number||'—'}${row.mmoa_no ? ' · #'+row.mmoa_no : ''}</div>
                </div>
                <div>
                    <div class="queue-time">${inTime}</div>
                    <div class="queue-time elapsed">${elapsed(row.in_time)}</div>
                    ${isMe ? '<div class="me-badge in-side">YOU</div>' : ''}
                </div>
            </div>`;
        }).join('');
    }

    // Update my banner
    const myOnRoad    = queue.some(q => parseInt(q.vehicle_id) === MY_VEHICLE_ID);
    const myInTerminal = !myOnRoad && inTerminal.some(t => parseInt(t.vehicle_id) === MY_VEHICLE_ID);
    const banner = document.querySelector('.my-banner');
    if (myOnRoad) {
        banner.className = 'my-banner on-road';
        banner.querySelector('.my-banner-sub').innerHTML =
            `You are currently <strong>on the road</strong> — Queue position #${myPosition} · <?= esc($routeLabel) ?>`;
    } else if (myInTerminal) {
        banner.className = 'my-banner in-terminal';
        banner.querySelector('.my-banner-sub').innerHTML =
            `You are currently <strong>in the terminal</strong> · <?= esc($routeLabel) ?>`;
    } else {
        banner.className = 'my-banner not-tapped';
        banner.querySelector('.my-banner-sub').textContent =
            `You have not tapped in yet today · <?= esc($routeLabel) ?>`;
    }
}

setInterval(refreshQueue, 15000);
</script>

</body>
</html>