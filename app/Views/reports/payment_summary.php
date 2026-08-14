<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid px-0">

    <!-- ── Page Header ── -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <p style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">iTRAK · Terminal Operations</p>
            <h1 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.5px;color:var(--text);margin:0;">Daily Payment Summary</h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:4px 0 0;font-family:'DM Mono',monospace;">
                Tracking the <strong style="color:var(--ink);">₱20.00</strong> daily terminal fee collection
            </p>
        </div>
        <form class="d-flex align-items-center gap-2" method="get">
            <label style="font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-muted);white-space:nowrap;">Date</label>
            <input type="date" name="date" class="ps-date-input" value="<?= $selected_date ?>" onchange="this.form.submit()">
        </form>
    </div>

    <!-- ── Filter Bar ── -->
    <div class="ps-filter-card mb-4">
        <form method="get" class="d-flex align-items-center gap-3 flex-wrap">
            <input type="hidden" name="date" value="<?= $selected_date ?>">
            <label style="font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--ink-muted);white-space:nowrap;">Service Line</label>
            <select name="service_line" class="ps-select" onchange="this.form.submit()">
                <option value="">All Service Lines</option>
                <?php foreach($service_lines as $line): ?>
                    <option value="<?= esc($line['service_line']) ?>" <?= ($selected_service_line == $line['service_line']) ? 'selected' : '' ?>>
                        <?= esc($line['service_line']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if(!empty($selected_service_line)): ?>
                <a href="?date=<?= $selected_date ?>" class="btn-andar-outline" style="font-size:0.75rem;padding:6px 14px;">
                    <i class="fas fa-times" style="font-size:0.65rem;"></i> Clear
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- ── KPI Strip ── -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact green"><i class="fas fa-peso-sign"></i></div>
                <div>
                    <p class="stat-label-compact">Total Collected</p>
                    <p class="stat-value-compact">₱<?= number_format(count($daily_payments) * 20, 2) ?></p>
                    <p class="stat-sub-compact">@ ₱20.00 / driver</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact indigo"><i class="fas fa-users"></i></div>
                <div>
                    <p class="stat-label-compact">Paid Drivers</p>
                    <p class="stat-value-compact"><?= count($daily_payments) ?></p>
                    <p class="stat-sub-compact">for <?= date('M j, Y', strtotime($selected_date)) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Details Table ── -->
    <div class="dm-card">
        <div class="dm-card-header">
            <span style="font-size:0.85rem;font-weight:600;color:var(--ink);font-family:'Bricolage Grotesque',sans-serif;">Payment Records</span>
            <span class="live-badge">
                <span class="live-dot"></span>
                <?= date('F j, Y', strtotime($selected_date)) ?>
            </span>
        </div>
        <div class="dm-table-wrap">
            <table class="dm-table">
                <thead>
                    <tr>
                        <th>Driver Name</th>
                        <th>Service Line</th>
                        <th>Fee Amount</th>
                        <th>MMOA No.</th>
                        <th>Collection Time</th>
<th style="text-align:right;">Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($daily_payments)): ?>
                        <tr>
                            <td colspan="6" class="dm-empty-state">
                                <i class="fas fa-receipt" style="font-size:1.8rem;margin-bottom:10px;display:block;opacity:0.25;"></i>
                                No payments recorded for this date.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($daily_payments as $p): ?>
                        <tr>
                            <td>
                                <div class="dm-driver-cell">
                                    <div class="dm-avatar"><?php
                                        $sn = $p['surname'] ?? '';
                                        $nm = $p['name'] ?? '';
                                        echo strtoupper(substr($nm, 0, 1) . substr($sn, 0, 1));
                                    ?></div>
                                    <span class="dm-driver-name"><?= esc($p['surname'] . ', ' . $p['name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="dm-service-line"><?= esc($p['service_line'] ?: 'N/A') ?></span>
                            </td>
                            <td>
                                <span style="font-family:'DM Mono',monospace;font-size:0.82rem;font-weight:700;color:#16A34A;">₱ 20.00</span>
                            </td>
                            <td><span class="dm-mono"><?= esc($p['mmoa_no'] ?: 'N/A') ?></span></td>
                            <td><span class="dm-mono"><?= date('h:i A', strtotime($p['created_at'])) ?></span></td>
<td style="text-align:right;">
                                <span class="dm-status-badge dm-status-paid">
                                    <i class="fas fa-check" style="font-size:0.55rem;margin-right:4px;"></i> Paid
                                </span>
                            </td>
                            <td>
                                <button class="btn-view-taps"
                                    onclick="openTapsModal(<?= $p['driver_id'] ?>, '<?= esc($p['surname'] . ', ' . $p['name']) ?>', '<?= $selected_date ?>')">
                                    <i class="fas fa-clock-rotate-left" style="font-size:0.65rem;"></i> View Taps
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tap History Modal -->
<div class="modal fade" id="tapHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:540px;">
        <div class="modal-content" style="border-radius:20px;border:1px solid var(--border);overflow:hidden;">
            <div class="modal-header" style="background:var(--surface);border-bottom:1px solid var(--border);padding:18px 24px;">
                <div>
                    <h6 class="modal-title mb-0" style="font-weight:800;font-size:1rem;color:var(--ink);">
                        <i class="fas fa-clock-rotate-left me-2" style="color:var(--blue);"></i>
                        Tap History — <span id="modalDriverName"></span>
                    </h6>
                    <p class="mb-0 mt-1" id="modalDateLabel" style="font-size:0.75rem;color:var(--text-muted);font-family:'DM Mono',monospace;"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:0;">
                <div id="tapsLoading" style="padding:40px;text-align:center;color:var(--text-muted);">
                    <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;margin-bottom:10px;display:block;color:var(--blue);opacity:0.6;"></i>
                    Loading tap records…
                </div>
                <div id="tapsContent" style="display:none;">
                    <div id="tapsList"></div>
                    <div id="tapsSummary" style="padding:14px 24px;border-top:1px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:0.75rem;color:var(--text-muted);font-family:'DM Mono',monospace;">Completed Cycles</span>
                        <span id="tapsCycleCount" style="font-size:0.875rem;font-weight:700;color:var(--ink);font-family:'DM Mono',monospace;"></span>
                    </div>
                </div>
                <div id="tapsEmpty" style="display:none;padding:48px;text-align:center;color:var(--text-muted);">
                    <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:10px;display:block;opacity:0.25;"></i>
                    No tap records found for this date.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tapper Detail Modal -->
<div class="modal fade" id="tapInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:20px;border:1px solid var(--border);overflow:hidden;">
            <div class="modal-header" style="background:var(--surface);border-bottom:1px solid var(--border);padding:18px 24px;">
                <h6 class="modal-title mb-0" style="font-weight:800;font-size:1rem;color:var(--ink);">
                    <i class="fas fa-id-card me-2" style="color:var(--blue);"></i>Driver Who Tapped
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:24px;">
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="flex-shrink:0;">
                        <img id="tapperPhoto" src="" alt="" style="width:80px;height:80px;border-radius:14px;object-fit:cover;border:2px solid var(--border);display:none;">
                        <div id="tapperPhotoPlaceholder" style="width:80px;height:80px;border-radius:14px;background:var(--surface);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-user" style="font-size:2rem;color:var(--text-muted);opacity:0.4;"></i>
                        </div>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div id="tapperBadge" style="display:inline-block;font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:6px;"></div>
                        <div id="tapperName" style="font-size:1.05rem;font-weight:800;color:var(--ink);line-height:1.2;"></div>
                        <div id="tapperAddress" style="font-size:0.78rem;color:var(--text-muted);margin-top:3px;"></div>
                    </div>
                </div>
                <div style="background:var(--surface);border-radius:12px;border:1px solid var(--border);padding:16px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <div style="font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:3px;">License No.</div>
                        <div id="tapperLicense" style="font-size:0.875rem;font-weight:600;color:var(--ink);font-family:'DM Mono',monospace;"></div>
                    </div>
                    <div>
                        <div style="font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:3px;">License Expiry</div>
                        <div id="tapperExpiry" style="font-size:0.875rem;font-weight:600;"></div>
                    </div>
                    <div>
                        <div style="font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:3px;">Tap Status</div>
                        <div id="tapperStatus" style="font-size:0.875rem;font-weight:700;"></div>
                    </div>
                    <div>
                        <div style="font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);margin-bottom:3px;">Tap Time</div>
                        <div id="tapperTime" style="font-size:0.875rem;font-weight:600;color:var(--ink);font-family:'DM Mono',monospace;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --blue:       #003A8F;
        --blue-dk:    #0040CC;
        --blue-glow:  rgba(0, 87, 255, 0.25);
        --ink:        #0A0E1A;
        --ink-soft:   #3A4160;
        --ink-muted:  #7B84A3;
        --surface:    #F4F6FB;
        --border:     rgba(0,0,0,0.07);
        --primary:    #003A8F;
        --primary-lt: rgba(0,58,143,0.08);
        --bg-card:    #FFFFFF;
        --text:       #0A0E1A;
        --text-muted: #7B84A3;
    }

    body { font-family: 'Inter', sans-serif; background: var(--surface); color: var(--ink); }
    h1, h2, h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -0.3px; }

    /* Buttons */
    .btn-andar, .btn-andar-outline {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 16px; border-radius: 8px; font-size: 0.78rem;
        font-weight: 600; font-family: 'Inter', sans-serif;
        cursor: pointer; transition: all 0.2s; text-decoration: none; border: none;
    }
    .btn-andar { background: var(--blue); color: white; }
    .btn-andar:hover { background: var(--blue-dk); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,87,255,0.3); color: white; }
    .btn-andar-outline { background: transparent; border: 1px solid var(--border); color: var(--ink); }
    .btn-andar-outline:hover { border-color: var(--blue); color: var(--blue); background: var(--primary-lt); }

    /* Date input */
    .ps-date-input {
        padding: 7px 12px; border-radius: 8px; font-size: 0.78rem;
        font-family: 'DM Mono', monospace; border: 1px solid var(--border);
        background: var(--bg-card); color: var(--ink); outline: none; transition: all 0.2s;
    }
    .ps-date-input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px var(--primary-lt); }

    /* Filter card */
    .ps-filter-card {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: 12px; padding: 14px 20px;
    }
    .ps-select {
        padding: 6px 12px; border-radius: 8px; font-size: 0.78rem;
        font-family: 'DM Mono', monospace; border: 1px solid var(--border);
        background: var(--surface); color: var(--ink); outline: none; cursor: pointer; transition: all 0.2s;
    }
    .ps-select:focus { border-color: var(--blue); box-shadow: 0 0 0 3px var(--primary-lt); }

    /* KPI Cards */
    .stat-card-compact {
        background: var(--bg-card); border: 1px solid var(--border);
        border-radius: 12px; padding: 14px 18px;
        display: flex; align-items: center; gap: 14px; transition: box-shadow 0.2s;
    }
    .stat-card-compact:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    .stat-icon-compact {
        width: 44px; height: 44px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; flex-shrink: 0;
    }
    .stat-icon-compact.green  { background: rgba(22,163,74,0.08); color: #16A34A; }
    .stat-icon-compact.indigo { background: rgba(79,70,229,0.1);  color: #4F46E5; }
    .stat-label-compact { font-size: 0.68rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 4px; }
    .stat-value-compact { font-size: 1.55rem; font-weight: 700; color: var(--ink); line-height: 1.1; letter-spacing: -0.5px; font-family: 'Bricolage Grotesque', sans-serif; }
    .stat-sub-compact { font-size: 0.7rem; color: var(--ink-muted); margin-top: 4px; }

    /* Table Card */
    .dm-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
    .dm-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; border-bottom: 1px solid var(--border);
    }
    .live-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 0.7rem; font-weight: 500; color: #16A34A; background: rgba(22,163,74,0.1); padding: 4px 10px; border-radius: 20px; font-family: 'DM Mono', monospace; }
    .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #22C55E; animation: pulse-dot 2s infinite; }
    @keyframes pulse-dot { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }

    .dm-table-wrap { overflow-x: auto; }
    .dm-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    .dm-table thead th {
        font-size: 0.63rem; font-weight: 600; letter-spacing: 0.9px;
        text-transform: uppercase; color: var(--ink-muted);
        padding: 11px 16px; background: var(--surface);
        border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .dm-table tbody td { padding: 12px 16px; border-bottom: 1px solid rgba(0,0,0,0.04); vertical-align: middle; }
    .dm-table tbody tr:hover { background: var(--surface); }
    .dm-table tbody tr:last-child td { border-bottom: none; }

    .dm-mono { font-family: 'DM Mono', monospace; font-size: 0.75rem; color: var(--ink); font-weight: 500; }
    .dm-driver-cell { display: flex; align-items: center; gap: 10px; }
    .dm-avatar {
        width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
        background: var(--primary-lt); color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.62rem; font-weight: 700; font-family: 'DM Mono', monospace;
    }
    .dm-driver-name { font-weight: 500; color: var(--ink); font-size: 0.82rem; }
    .dm-service-line {
        display: inline-flex; align-items: center;
        padding: 2px 8px; border-radius: 6px; font-size: 0.68rem; font-weight: 600;
        background: var(--primary-lt); color: var(--primary);
        font-family: 'DM Mono', monospace; letter-spacing: 0.3px;
    }
    .dm-status-badge {
        display: inline-flex; align-items: center; padding: 3px 10px;
        border-radius: 20px; font-size: 0.65rem; font-weight: 700;
        letter-spacing: 0.5px; font-family: 'DM Mono', monospace;
    }
    .dm-status-paid { background: rgba(22,163,74,0.08); color: #16A34A; border: 1px solid rgba(22,163,74,0.2); }
    .dm-empty-state { text-align: center; padding: 48px 16px; color: var(--ink-muted); font-size: 0.85rem; }

    @media (max-width: 768px) {
        .ps-filter-card form { flex-direction: column; align-items: flex-start; }
        .ps-select { width: 100%; }
    }
.btn-view-taps {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--primary-lt); color: var(--primary);
    border: 1px solid rgba(0,58,143,0.2); border-radius: 20px;
    font-size: 0.72rem; font-weight: 600; padding: 4px 12px;
    cursor: pointer; white-space: nowrap; transition: all 0.2s;
    font-family: 'DM Mono', monospace;
}
.btn-view-taps:hover { background: var(--primary); color: white; }
.tap-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 24px; border-bottom: 1px solid var(--border); gap: 12px;
}
.tap-row:last-child { border-bottom: none; }
.tap-time { font-family: 'DM Mono', monospace; font-size: 0.85rem; font-weight: 600; color: var(--ink); white-space: nowrap; }
.tap-status-in  { background: rgba(13,158,107,0.12); color: #0D9E6B; border: 1px solid rgba(13,158,107,0.25); border-radius: 20px; padding: 3px 12px; font-size: 0.72rem; font-weight: 700; font-family: 'DM Mono', monospace; }
.tap-status-out { background: rgba(220,38,38,0.08);  color: #DC2626; border: 1px solid rgba(220,38,38,0.2);  border-radius: 20px; padding: 3px 12px; font-size: 0.72rem; font-weight: 700; font-family: 'DM Mono', monospace; }
.btn-who-tapped {
    display: inline-flex; align-items: center; gap: 4px;
    background: rgba(49,130,206,0.1); color: #2B6CB0;
    border: 1px solid rgba(49,130,206,0.3); border-radius: 20px;
    font-size: 0.68rem; font-weight: 600; padding: 3px 10px;
    cursor: pointer; white-space: nowrap; transition: all 0.15s;
}
.btn-who-tapped:hover { background: rgba(49,130,206,0.2); }
.no-tapper { font-size: 0.72rem; color: var(--text-muted); }
</style>

<script>
function openTapsModal(driverId, driverName, date) {
    document.getElementById('modalDriverName').textContent = driverName;
    document.getElementById('modalDateLabel').textContent  = new Date(date + 'T00:00:00').toLocaleDateString('en-PH', {weekday:'long', year:'numeric', month:'long', day:'numeric'});

    document.getElementById('tapsLoading').style.display = 'block';
    document.getElementById('tapsContent').style.display = 'none';
    document.getElementById('tapsEmpty').style.display   = 'none';
    document.getElementById('tapsList').innerHTML        = '';

    new bootstrap.Modal(document.getElementById('tapHistoryModal')).show();

    fetch(`<?= base_url('reports/getDriverTaps') ?>/${driverId}/${date}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('tapsLoading').style.display = 'none';

            if (!data.success || !data.taps.length) {
                document.getElementById('tapsEmpty').style.display = 'block';
                return;
            }

            const inCount  = data.taps.filter(t => t.status === 'IN').length;
            const outCount = data.taps.filter(t => t.status === 'OUT').length;
            const cycles   = Math.min(inCount, outCount);

            const list = document.getElementById('tapsList');
            data.taps.forEach(tap => {
                const time = new Date(tap.timestamp).toLocaleString('en-PH', {hour:'numeric', minute:'2-digit', second:'2-digit', hour12:true});
                const statusClass = tap.status === 'IN' ? 'tap-status-in' : 'tap-status-out';
                const tapperBtn = tap.tapper_name
                    ? `<button class="btn-who-tapped" onclick='showTapperDetail(${JSON.stringify(tap)})'>
                        <i class="fas fa-id-card"></i> ${tap.tapper_name.split(',')[0]}
                       </button>`
                    : '<span class="no-tapper">No record</span>';

                list.innerHTML += `
                    <div class="tap-row">
                        <span class="tap-time">${time}</span>
                        <span class="${statusClass}">${tap.status}</span>
                        <div>${tapperBtn}</div>
                    </div>`;
            });

            document.getElementById('tapsCycleCount').textContent = `${cycles} / 4 cycles`;
            document.getElementById('tapsContent').style.display = 'block';
        })
        .catch(() => {
            document.getElementById('tapsLoading').style.display = 'none';
            document.getElementById('tapsEmpty').style.display   = 'block';
        });
}

function showTapperDetail(tap) {
    const img = document.getElementById('tapperPhoto');
    const placeholder = document.getElementById('tapperPhotoPlaceholder');
    if (tap.tapper_profile_image) {
        img.src = '<?= base_url('uploads/profile_images/') ?>' + tap.tapper_profile_image;
        img.style.display = 'block'; placeholder.style.display = 'none';
    } else {
        img.style.display = 'none'; placeholder.style.display = 'flex';
    }

    const badge = document.getElementById('tapperBadge');
    if (tap.tapper_is_primary == 1) {
        badge.textContent = 'Primary Driver';
        badge.style.cssText = 'display:inline-block;font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:6px;background:rgba(13,158,107,0.12);color:#0D9E6B;';
    } else {
        badge.textContent = 'Alternate Driver';
        badge.style.cssText = 'display:inline-block;font-size:0.65rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:3px 10px;border-radius:20px;margin-bottom:6px;background:rgba(237,137,54,0.12);color:#C05621;';
    }

    document.getElementById('tapperName').textContent    = tap.tapper_name    || '—';
    document.getElementById('tapperAddress').textContent = tap.tapper_address  || '—';
    document.getElementById('tapperLicense').textContent = tap.tapper_license_no || '—';

    const expEl = document.getElementById('tapperExpiry');
    if (tap.tapper_license_expiry) {
        const isExpired = new Date(tap.tapper_license_expiry) < new Date();
        expEl.textContent = new Date(tap.tapper_license_expiry).toLocaleDateString('en-PH', {year:'numeric', month:'short', day:'numeric'});
        expEl.style.color = isExpired ? '#E53E3E' : 'var(--ink)';
    } else {
        expEl.textContent = '—'; expEl.style.color = 'var(--ink)';
    }

    const statusEl = document.getElementById('tapperStatus');
    statusEl.textContent = tap.status || '—';
    statusEl.style.color = tap.status === 'IN' ? '#0D9E6B' : '#E53E3E';

    document.getElementById('tapperTime').textContent = tap.timestamp
        ? new Date(tap.timestamp).toLocaleString('en-PH', {month:'short', day:'numeric', hour:'numeric', minute:'2-digit', hour12:true})
        : '—';

    bootstrap.Modal.getInstance(document.getElementById('tapHistoryModal')).hide();
    new bootstrap.Modal(document.getElementById('tapInfoModal')).show();
}
</script>

<?= $this->include('layouts/footer') ?>