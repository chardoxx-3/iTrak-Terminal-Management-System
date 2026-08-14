<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid px-0">

    <!-- ── Page Header ── -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <p style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">iTRAK · Terminal Operations</p>
            <h1 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.5px;color:var(--text);margin:0;">System Overview</h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:4px 0 0;font-family:'DM Mono',monospace;">
                <?= date('l, F j, Y') ?> &nbsp;·&nbsp; Last refreshed <span id="last-refresh">just now</span>
            </p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <button onclick="location.reload()" class="btn-andar-outline">
                <i class="fas fa-sync-alt" style="font-size:0.75rem;"></i> Refresh
            </button>
            <a href="<?= base_url('reports') ?>" class="btn-andar">
                <i class="fas fa-download" style="font-size:0.78rem;"></i> Generate Report
            </a>
        </div>
    </div>

    <!-- ── ROW 1: Primary KPI Strip ── -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact purple"><i class="fas fa-wifi"></i></div>
                <div>
                    <p class="stat-label-compact">Today's Taps</p>
                    <p class="stat-value-compact"><?= $today_taps ?></p>
                    <p class="stat-sub-compact">
                        <?php if ($tap_change_pct >= 0): ?>
                            <i class="fas fa-arrow-up" style="color:#16A34A;font-size:0.55rem;"></i>
                            <span style="color:#16A34A;"><?= abs($tap_change_pct) ?>%</span>
                        <?php else: ?>
                            <i class="fas fa-arrow-down" style="color:#DC2626;font-size:0.55rem;"></i>
                            <span style="color:#DC2626;"><?= abs($tap_change_pct) ?>%</span>
                        <?php endif; ?>
                        vs yesterday
                    </p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact indigo"><i class="fas fa-id-card"></i></div>
                <div>
                    <p class="stat-label-compact">Total Drivers</p>
                    <p class="stat-value-compact"><?= $total_drivers ?></p>
                    <p class="stat-sub-compact"><?= $active_drivers ?> active · <?= $inactive_drivers ?> inactive</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact green"><i class="fas fa-check-circle"></i></div>
                <div>
                    <p class="stat-label-compact">Compliant Today</p>
                    <p class="stat-value-compact"><?= $compliant_today ?></p>
                    <p class="stat-sub-compact">≥ 4 cycles completed</p>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 col-6">
            <div class="stat-card-compact">
                <div class="stat-icon-compact orange"><i class="fas fa-exclamation-circle"></i></div>
                <div>
                    <p class="stat-label-compact">Non-Compliant</p>
                    <p class="stat-value-compact"><?= $non_compliant_today ?></p>
                    <p class="stat-sub-compact">Below 4 cycles today</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ── ROW 2: Route Cards (Equal Size, Color-Coded) ── -->
    <div class="row g-3 mb-4">
        <!-- R-1 Poblacion - Yellow Theme -->
        <div class="col-xl-4 col-md-4">
            <div class="route-card">
                <div class="route-header">
                    <div class="route-badge" style="background:#FEF3C7; color:#D97706;">R-1</div>
                    <span class="route-name">Poblacion</span>
                    <span class="route-live-dot"></span>
                </div>
                <div class="route-stat-row">
                    <div class="route-stat-block">
                        <span class="route-stat-num"><?= $r1_total_drivers ?? 0 ?></span>
                        <span class="route-stat-lbl">Assigned</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#16A34A;"><?= $r1_active ?? 0 ?></span>
                        <span class="route-stat-lbl">Active</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#DC2626;"><?= $r1_inactive ?? 0 ?></span>
                        <span class="route-stat-lbl">Inactive</span>
                    </div>
                </div>
                <div class="route-terminal-row" style="background:rgba(217,119,6,0.08); border-color:rgba(217,119,6,0.15); opacity:0.6;">
                    <i class="fas fa-map-marker-alt" style="font-size:0.68rem;color:#D97706;"></i>
                    <span>Terminal Status</span>
                    <span class="route-terminal-count" style="background:rgba(217,119,6,0.15); color:#D97706;">—</span>
                </div>
            </div>
        </div>

        <!-- R-2 Tupsan - Green Theme -->
        <div class="col-xl-4 col-md-4">
            <div class="route-card">
                <div class="route-header">
                    <div class="route-badge" style="background:#D1FAE5; color:#059669;">R-2</div>
                    <span class="route-name">Tupsan</span>
                    <span class="route-live-dot"></span>
                </div>
                <div class="route-stat-row">
                    <div class="route-stat-block">
                        <span class="route-stat-num"><?= $r2_total_drivers ?? 0 ?></span>
                        <span class="route-stat-lbl">Assigned</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#16A34A;"><?= $r2_active ?? 0 ?></span>
                        <span class="route-stat-lbl">Active</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#DC2626;"><?= $r2_inactive ?? 0 ?></span>
                        <span class="route-stat-lbl">Inactive</span>
                    </div>
                </div>
                <div class="route-terminal-row" style="background:rgba(5,150,105,0.08); border-color:rgba(5,150,105,0.15);">
                    <i class="fas fa-map-marker-alt" style="font-size:0.68rem;color:#059669;"></i>
                    <span>Inside Terminal</span>
                    <span class="route-terminal-count" style="background:rgba(5,150,105,0.15); color:#059669;"><?= $r2_inside ?? 0 ?></span>
                </div>
            </div>
        </div>

        <!-- R-3 Naasag - Orange Theme -->
        <div class="col-xl-4 col-md-4">
            <div class="route-card">
                <div class="route-header">
                    <div class="route-badge" style="background:#FFEDD5; color:#EA580C;">R-3</div>
                    <span class="route-name">Naasag</span>
                    <span class="route-live-dot"></span>
                </div>
                <div class="route-stat-row">
                    <div class="route-stat-block">
                        <span class="route-stat-num"><?= $r3_total_drivers ?? 0 ?></span>
                        <span class="route-stat-lbl">Assigned</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#16A34A;"><?= $r3_active ?? 0 ?></span>
                        <span class="route-stat-lbl">Active</span>
                    </div>
                    <div class="route-stat-block">
                        <span class="route-stat-num" style="color:#DC2626;"><?= $r3_inactive ?? 0 ?></span>
                        <span class="route-stat-lbl">Inactive</span>
                    </div>
                </div>
                <div class="route-terminal-row" style="background:rgba(234,88,12,0.08); border-color:rgba(234,88,12,0.15);">
                    <i class="fas fa-map-marker-alt" style="font-size:0.68rem;color:#EA580C;"></i>
                    <span>Inside Terminal</span>
                    <span class="route-terminal-count" style="background:rgba(234,88,12,0.15); color:#EA580C;"><?= $r3_inside ?? 0 ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── ROW 3: Charts (Expanded) ── -->
    <div class="row g-3 mb-4">
        <!-- Hourly Activity Chart - Expanded -->
        <div class="col-xl-7 col-lg-12">
            <div class="chart-card">
                <div class="chart-header">
                    <span class="chart-title">Weekly's Hourly Activity</span>
                    <span class="chart-badge">DRIVERS/HR</span>
                </div>
                <div class="chart-body">
                    <canvas id="hourlyChart" style="height:280px;width:100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- 7-Day Trend - Expanded -->
        <div class="col-xl-5 col-lg-12">
            <div class="chart-card">
                <div class="chart-header">
                    <span class="chart-title">7-Day Tap Trend</span>
                    <span class="chart-badge">WEEKLY</span>
                </div>
                <div class="chart-body">
                    <canvas id="weeklyChart" style="height:280px;width:100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- ── ROW 4: Recent RFID Activity + Top Drivers + Quick Actions ── -->
    <div class="row g-3">
        <!-- Recent RFID Activity -->
        <div class="col-xl-5 col-lg-12">
            <div class="activity-card">
                <div class="activity-header">
                    <span class="activity-title">Recent RFID Activity</span>
                    <span class="live-badge">
                        <span class="live-dot"></span>
                        Live
                    </span>
                </div>
                <div class="activity-table-wrapper">
                    <table class="activity-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Driver</th>
                                <th>MMOA No.</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_taps)): ?>
                                <?php foreach ($recent_taps as $i => $tap): ?>
                                    <tr>
                                        <td class="table-index"><?= $i + 1 ?></td>
                                        <td>
                                            <div class="driver-cell">
                                                <div class="driver-avatar"><?php
                                                    $parts = explode(', ', $tap['driver_name'] ?? '');
                                                    if (count($parts) >= 2) {
                                                        echo strtoupper(substr($parts[1], 0, 1) . substr($parts[0], 0, 1));
                                                    } else {
                                                        echo strtoupper(substr($tap['driver_name'] ?? 'U', 0, 2));
                                                    }
                                                ?></div>
                                                <span class="driver-name"><?= esc($tap['driver_name'] ?? '—') ?></span>
                                            </div>
                                        </td>
                                        <td class="table-mmoa"><?= esc($tap['mmoa_no'] ?? '—') ?></td>
                                        <td>
                                            <?php if ($tap['status'] === 'IN'): ?>
                                                <span class="status-badge status-in">IN</span>
                                            <?php else: ?>
                                                <span class="status-badge status-out">OUT</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="table-time">
                                            <?= date('h:i A', strtotime($tap['timestamp'])) ?>
                                            <span class="table-date"><?= date('M j', strtotime($tap['timestamp'])) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="empty-state">No activity recorded yet today.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Drivers + Quick Actions Column -->
        <div class="col-xl-7 col-lg-12">
            <div class="row g-3">
                <!-- Top Drivers R-2 Tupsan -->
                <div class="col-xl-6 col-md-6">
                    <div class="topdrivers-card">
                        <div class="topdrivers-header" style="border-left-color:#059669;">
                            <span class="topdrivers-title">Top Drivers Today</span>
                            <span class="route-badge-small" style="background:#D1FAE5; color:#059669;">R-2 TUPSAN</span>
                        </div>
                        <div class="topdrivers-body">
                            <?php if (!empty($r2_top_drivers)): ?>
                                <?php 
                                    $r2Max = max(array_column($r2_top_drivers, 'cycles')) ?: 1;
                                    $rankColors = ['#F59E0B','#9CA3AF','#CD7C54','#059669','#6B7280'];
                                ?>
                                <?php foreach ($r2_top_drivers as $rank => $driver): ?>
                                    <?php if ($driver['cycles'] == 0) continue; ?>
                                    <div class="topdriver-item">
                                        <div class="topdriver-rank" style="background:<?= $rankColors[$rank] ?? '#9CA3AF' ?>;"><?= $rank + 1 ?></div>
                                        <div class="topdriver-info">
                                            <div class="topdriver-name-row">
                                                <span class="topdriver-name"><?= esc($driver['driver_name']) ?></span>
                                                <span class="topdriver-cycles"><?= $driver['cycles'] ?> trips</span>
                                            </div>
                                            <div class="topdriver-bar">
                                                <div class="topdriver-fill" style="width: <?= round(($driver['cycles'] / $r2Max) * 100) ?>%; background:#059669;"></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="empty-drivers">No trips recorded today.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Top Drivers R-3 Naasag -->
                <div class="col-xl-6 col-md-6">
                    <div class="topdrivers-card">
                        <div class="topdrivers-header" style="border-left-color:#EA580C;">
                            <span class="topdrivers-title">Top Drivers Today</span>
                            <span class="route-badge-small" style="background:#FFEDD5; color:#EA580C;">R-3 NAASAG</span>
                        </div>
                        <div class="topdrivers-body">
                            <?php if (!empty($r3_top_drivers)): ?>
                                <?php 
                                    $r3Max = max(array_column($r3_top_drivers, 'cycles')) ?: 1;
                                    $rankColors = ['#F59E0B','#9CA3AF','#CD7C54','#7C3AED','#6B7280'];
                                ?>
                                <?php foreach ($r3_top_drivers as $rank => $driver): ?>
                                    <?php if ($driver['cycles'] == 0) continue; ?>
                                    <div class="topdriver-item">
                                        <div class="topdriver-rank" style="background:<?= $rankColors[$rank] ?? '#9CA3AF' ?>;"><?= $rank + 1 ?></div>
                                        <div class="topdriver-info">
                                            <div class="topdriver-name-row">
                                                <span class="topdriver-name"><?= esc($driver['driver_name']) ?></span>
                                                <span class="topdriver-cycles"><?= $driver['cycles'] ?> trips</span>
                                            </div>
                                            <div class="topdriver-bar">
                                                <div class="topdriver-fill" style="width: <?= round(($driver['cycles'] / $r3Max) * 100) ?>%; background:#EA580C;"></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="empty-drivers">No trips recorded today.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions - Full Width Below Top Drivers -->
                <div class="col-12">
                    <div class="quick-actions-card">
                        <div class="quick-header">Quick Actions</div>
                        <div class="quick-body horizontal">
                            <a href="<?= base_url('admin/addDriver') ?>" class="shortcut-item">
                                <div class="shortcut-icon-wrap" style="background:#E8F0FC; color:#003A8F;"><i class="fas fa-user-plus"></i></div>
                                <div class="shortcut-info">
                                    <p class="shortcut-title">Add Driver</p>
                                    <p class="shortcut-sub">Register new driver & unit</p>
                                </div>
                                <i class="fas fa-chevron-right shortcut-arrow"></i>
                            </a>
                            <a href="<?= base_url('admin/manageDrivers') ?>" class="shortcut-item">
                                <div class="shortcut-icon-wrap" style="background:#EFF6FF; color:#3B82F6;"><i class="fas fa-users"></i></div>
                                <div class="shortcut-info">
                                    <p class="shortcut-title">Manage Drivers</p>
                                    <p class="shortcut-sub">View, edit or remove drivers</p>
                                </div>
                                <i class="fas fa-chevron-right shortcut-arrow"></i>
                            </a>
                            <a href="<?= base_url('admin/manageUnits') ?>" class="shortcut-item">
                                <div class="shortcut-icon-wrap" style="background:#F0FDFA; color:#0D9488;"><i class="fas fa-bus"></i></div>
                                <div class="shortcut-info">
                                    <p class="shortcut-title">Manage Units</p>
                                    <p class="shortcut-sub">Fleet unit assignment</p>
                                </div>
                                <i class="fas fa-chevron-right shortcut-arrow"></i>
                            </a>
                            <a href="<?= base_url('reports') ?>" class="shortcut-item">
                                <div class="shortcut-icon-wrap" style="background:#FFF7ED; color:#D97706;"><i class="fas fa-chart-bar"></i></div>
                                <div class="shortcut-info">
                                    <p class="shortcut-title">View Reports</p>
                                    <p class="shortcut-sub">Daily summary & compliance</p>
                                </div>
                                <i class="fas fa-chevron-right shortcut-arrow"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ── Styles (Matched to Login Page) ── -->
<style>
    /* Login Page Color Palette & Fonts */
    :root {
        --blue:       #003A8F;
        --blue-dk:    #0040CC;
        --blue-glow:  rgba(0, 87, 255, 0.25);
        --yellow:     #FFD200;
        --yellow-lt:  #FFF9D6;
        --ink:        #0A0E1A;
        --ink-soft:   #3A4160;
        --ink-muted:  #7B84A3;
        --surface:    #F4F6FB;
        --white:      #FFFFFF;
        --border:     rgba(0,0,0,0.07);
        --input-bg:   #F0F2F9;
        --error:      #E53E3E;
        --primary:    #003A8F;
        --primary-lt: rgba(0,58,143,0.08);
        --bg:         #F4F6FB;
        --bg-card:    #FFFFFF;
        --text:       #0A0E1A;
        --text-muted: #7B84A3;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--surface);
        color: var(--ink);
    }

    /* Typography - Matching Login Page */
    h1, h2, h3, .stat-value-compact, .route-name, .shortcut-title {
        font-family: 'Bricolage Grotesque', sans-serif;
        letter-spacing: -0.3px;
    }

    /* Compact Stat Cards - Refined */
    .stat-card-compact {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: box-shadow 0.2s;
    }
    .stat-card-compact:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    .stat-icon-compact {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .stat-icon-compact.purple { background: rgba(124,58,237,0.1); color: #7C3AED; }
    .stat-icon-compact.indigo { background: rgba(79,70,229,0.1); color: #4F46E5; }
    .stat-icon-compact.green { background: rgba(22,163,74,0.08); color: #16A34A; }
    .stat-icon-compact.orange { background: rgba(245,158,11,0.1); color: #D97706; }
    .stat-label-compact { font-size: 0.7rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 4px; }
    .stat-value-compact { font-size: 1.6rem; font-weight: 700; color: var(--ink); line-height: 1.1; letter-spacing: -0.5px; }
    .stat-sub-compact { font-size: 0.7rem; color: var(--ink-muted); margin-top: 4px; }

    /* Route Cards - Matching Card Style */
    .route-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px 18px;
        transition: box-shadow 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .route-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    .route-header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
    .route-badge {
        width: 34px; height: 34px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 800; font-family: 'DM Mono', monospace;
        flex-shrink: 0;
    }
    .route-name { font-size: 0.95rem; font-weight: 600; color: var(--ink); flex: 1; }
    .route-live-dot { width: 7px; height: 7px; border-radius: 50%; background: #22C55E; animation: pulse-dot 2s infinite; }
    .route-stat-row { display: flex; gap: 8px; margin-bottom: 12px; }
    .route-stat-block { flex: 1; text-align: center; padding: 6px 4px; background: var(--surface); border-radius: 8px; border: 1px solid var(--border); }
    .route-stat-num { display: block; font-size: 1.2rem; font-weight: 700; color: var(--ink); line-height: 1.2; }
    .route-stat-lbl { display: block; font-size: 0.6rem; font-family: 'DM Mono', monospace; color: var(--ink-muted); margin-top: 2px; }
    .route-terminal-row { display: flex; align-items: center; gap: 8px; padding: 6px 10px; border-radius: 8px; font-size: 0.73rem; margin-top: auto; }
    .route-terminal-row span:first-of-type { flex: 1; }
    .route-terminal-count { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 20px; padding: 0 6px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; font-family: 'DM Mono', monospace; }

    /* Quick Actions Card - Login Page Blue */
    .quick-actions-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }
    .quick-header {
        padding: 14px 18px;
        font-size: 0.85rem;
        font-weight: 600;
        border-bottom: 1px solid var(--border);
        color: var(--ink);
        font-family: 'Bricolage Grotesque', sans-serif;
    }
    .quick-body {
        padding: 14px 16px;
        display: flex;
        flex-direction: row;
        gap: 12px;
        flex-wrap: wrap;
    }
    .quick-body.horizontal {
        flex-direction: row;
        justify-content: space-between;
    }
    .shortcut-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        border-radius: 10px;
        background: var(--surface);
        border: 1px solid var(--border);
        text-decoration: none;
        transition: all 0.2s;
        flex: 1;
        min-width: 180px;
    }
    .shortcut-item:hover { border-color: var(--blue); background: var(--primary-lt); transform: translateY(-2px); }
    .shortcut-icon-wrap { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; flex-shrink: 0; }
    .shortcut-info { flex: 1; }
    .shortcut-title { font-size: 0.82rem; font-weight: 600; margin: 0; color: var(--ink); }
    .shortcut-sub { font-size: 0.66rem; color: var(--ink-muted); margin: 2px 0 0; }
    .shortcut-arrow { font-size: 0.7rem; color: var(--ink-muted); }

    /* Chart Cards - Clean White */
    .chart-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }
    .chart-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border);
    }
    .chart-title { font-size: 0.85rem; font-weight: 600; color: var(--ink); }
    .chart-badge { font-family: 'DM Mono', monospace; font-size: 0.68rem; color: var(--ink-muted); }
    .chart-body { padding: 16px; }

    /* Activity Card - Matching Style */
    .activity-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
    }
    .activity-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border);
    }
    .activity-title { font-size: 0.85rem; font-weight: 600; color: var(--ink); }
    .live-badge { display: inline-flex; align-items: center; gap: 6px; font-size: 0.7rem; font-weight: 500; color: #16A34A; background: rgba(22,163,74,0.1); padding: 4px 10px; border-radius: 20px; }
    .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #22C55E; animation: pulse-dot 2s infinite; }
    .activity-table-wrapper { overflow-x: auto; }
    .activity-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    .activity-table thead th { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.8px; text-transform: uppercase; color: var(--ink-muted); padding: 12px 16px; background: var(--surface); border-bottom: 1px solid var(--border); }
    .activity-table tbody td { padding: 12px 16px; border-bottom: 1px solid #F0F2F5; vertical-align: middle; }
    .table-index { font-family: 'DM Mono', monospace; font-size: 0.7rem; color: var(--ink-muted); width: 40px; }
    .driver-cell { display: flex; align-items: center; gap: 10px; }
    .driver-avatar { width: 28px; height: 28px; border-radius: 50%; background: var(--primary-lt); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700; flex-shrink: 0; }
    .driver-name { font-weight: 500; color: var(--ink); }
    .table-mmoa { font-family: 'DM Mono', monospace; font-size: 0.75rem; font-weight: 500; color: var(--ink); }
    .status-badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 20px; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.5px; font-family: 'DM Mono', monospace; }
    .status-in { background: #EAFAF1; color: #16A34A; border: 1px solid rgba(22,163,74,0.2); }
    .status-out { background: #FFF5F5; color: #DC2626; border: 1px solid rgba(220,38,38,0.15); }
    .table-time { font-family: 'DM Mono', monospace; font-size: 0.72rem; color: var(--ink-muted); }
    .table-date { display: block; font-size: 0.62rem; color: var(--ink-muted); margin-top: 2px; }
    .empty-state { text-align: center; padding: 32px; color: var(--ink-muted); }

    /* Top Drivers Cards */
    .topdrivers-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
    }
    .topdrivers-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        border-bottom: 1px solid var(--border);
        border-left: 3px solid;
    }
    .topdrivers-title { font-size: 0.85rem; font-weight: 600; color: var(--ink); }
    .route-badge-small { padding: 4px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 600; font-family: 'DM Mono', monospace; }
    .topdrivers-body { padding: 12px 14px; min-height: 280px; }
    .topdriver-item { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .topdriver-rank { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700; color: white; flex-shrink: 0; }
    .topdriver-info { flex: 1; }
    .topdriver-name-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px; }
    .topdriver-name { font-size: 0.78rem; font-weight: 500; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 130px; }
    .topdriver-cycles { font-size: 0.7rem; font-weight: 600; font-family: 'DM Mono', monospace; }
    .topdriver-bar { height: 4px; background: var(--border); border-radius: 2px; overflow: hidden; }
    .topdriver-fill { height: 100%; border-radius: 2px; transition: width 0.3s; }
    .empty-drivers { text-align: center; padding: 24px; color: var(--ink-muted); font-size: 0.78rem; }

    /* Button Styles Matching Login */
    .btn-andar, .btn-andar-outline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-andar {
        background: var(--blue);
        color: white;
        border: none;
    }
    .btn-andar:hover {
        background: var(--blue-dk);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 87, 255, 0.3);
        color: white;
    }
    .btn-andar-outline {
        background: transparent;
        border: 1px solid var(--border);
        color: var(--ink);
    }
    .btn-andar-outline:hover {
        border-color: var(--blue);
        color: var(--blue);
        background: var(--primary-lt);
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .quick-body.horizontal { flex-direction: column; }
        .shortcut-item { min-width: auto; }
        .topdriver-name { max-width: 100px; }
    }
    @media (max-width: 1200px) {
        .quick-body.horizontal { flex-wrap: wrap; }
        .shortcut-item { min-width: calc(50% - 12px); }
    }
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ============================================================
// MOCKUP DATA - Hourly Activity (R-2 and R-3)
// ============================================================
const mockHourlyR2 = [
    {hour: 6, count: 4}, {hour: 7, count: 12}, {hour: 8, count: 18},
    {hour: 9, count: 15}, {hour: 10, count: 10}, {hour: 11, count: 8},
    {hour: 12, count: 5}, {hour: 13, count: 6}, {hour: 14, count: 9},
    {hour: 15, count: 14}, {hour: 16, count: 20}, {hour: 17, count: 16},
    {hour: 18, count: 8}, {hour: 19, count: 3}, {hour: 20, count: 2}
];

const mockHourlyR3 = [
    {hour: 6, count: 2}, {hour: 7, count: 8}, {hour: 8, count: 14},
    {hour: 9, count: 12}, {hour: 10, count: 7}, {hour: 11, count: 6},
    {hour: 12, count: 4}, {hour: 13, count: 5}, {hour: 14, count: 8},
    {hour: 15, count: 11}, {hour: 16, count: 15}, {hour: 17, count: 12},
    {hour: 18, count: 6}, {hour: 19, count: 2}, {hour: 20, count: 1}
];

// Build full 24-hour arrays
const mapR2 = {}, mapR3 = {};
mockHourlyR2.forEach(r => { mapR2[parseInt(r.hour)] = parseInt(r.count); });
mockHourlyR3.forEach(r => { mapR3[parseInt(r.hour)] = parseInt(r.count); });

const labels = [], r2Data = [], r3Data = [];
for (let h = 0; h < 24; h++) {
    labels.push(h === 0 ? '12am' : h < 12 ? h+'am' : h === 12 ? '12pm' : (h-12)+'pm');
    r2Data.push(mapR2[h] || 0);
    r3Data.push(mapR3[h] || 0);
}

new Chart(document.getElementById('hourlyChart').getContext('2d'), {
    type: 'bar',
    data: { 
        labels, 
        datasets: [
            { label: 'R-2 Tupsan', data: r2Data, backgroundColor: 'rgba(5,150,105,0.7)', borderRadius: 4 },
            { label: 'R-3 Naasag', data: r3Data, backgroundColor: 'rgba(234,88,12,0.7)', borderRadius: 4 }
        ] 
    },
    options: { 
        maintainAspectRatio: false, 
        responsive: true,
        plugins: { 
            legend: { position: 'top', labels: { boxWidth: 10, font: { size: 9 } } },
            tooltip: { callbacks: { label: i => i.dataset.label + ': ' + i.raw + ' drivers' } } 
        },
        scales: { 
            x: { ticks: { font: { size: 8 }, maxRotation: 0, autoSkip: true, maxTicksLimit: 8 } },
            y: { ticks: { precision: 0 }, title: { display: true, text: 'Drivers per Hour', font: { size: 9 } } } 
        } 
    }
});

// ============================================================
// MOCKUP DATA - 7-Day Tap Trend
// ============================================================
const mockWeeklyTrends = [
    { date: '2026-04-27', total_taps: 145 },
    { date: '2026-04-28', total_taps: 168 },
    { date: '2026-04-29', total_taps: 192 },
    { date: '2026-04-30', total_taps: 210 },
    { date: '2026-05-01', total_taps: 187 },
    { date: '2026-05-02', total_taps: 156 },
    { date: '2026-05-03', total_taps: 203 }
];

const weeklyLabels = mockWeeklyTrends.map(r => {
    const d = new Date(r.date);
    return d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
});
const weeklyData = mockWeeklyTrends.map(r => parseInt(r.total_taps));

new Chart(document.getElementById('weeklyChart').getContext('2d'), {
    type: 'line',
    data: { 
        labels: weeklyLabels, 
        datasets: [{ 
            label: 'Total Taps', 
            data: weeklyData, 
            borderColor: '#003A8F', 
            backgroundColor: 'rgba(0,58,143,0.05)', 
            borderWidth: 2, 
            pointBackgroundColor: '#003A8F', 
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true, 
            tension: 0.3 
        }] 
    },
    options: { 
        maintainAspectRatio: false, 
        plugins: { 
            legend: { display: false }, 
            tooltip: { callbacks: { label: i => i.raw + ' taps' } } 
        },
        scales: { 
            x: { ticks: { font: { size: 9 }, maxRotation: 30 } }, 
            y: { ticks: { precision: 0 }, title: { display: true, text: 'Total Taps', font: { size: 9 } } } 
        } 
    }
});

// Keep original refresh timer
(function(){
    let secs = 0;
    setInterval(() => {
        secs++;
        const el = document.getElementById('last-refresh');
        if(el) el.textContent = secs < 60 ? secs + 's ago' : secs < 3600 ? Math.floor(secs/60) + 'm ago' : Math.floor(secs/3600) + 'h ago';
    }, 1000);
})();
</script>

<?= $this->include('layouts/footer') ?>