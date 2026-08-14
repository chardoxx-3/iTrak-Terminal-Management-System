<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid px-0">

    <!-- ── Page Header ── -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <p style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">iTRAK · Terminal Operations</p>
            <h1 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.5px;color:var(--text);margin:0;">Compliance Monitoring</h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:4px 0 0;font-family:'DM Mono',monospace;">
                Tracking the required <strong style="color:var(--ink);">4 IN/OUT cycles</strong> per day
            </p>
        </div>
        <form method="get" action="<?= base_url('reports/compliance') ?>" class="d-flex align-items-center gap-2">
            <label style="font-family:'DM Mono',monospace;font-size:0.65rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-muted);white-space:nowrap;">Date</label>
            <input type="date" name="date" class="ps-date-input" value="<?= $selected_date ?>">
            <button type="submit" class="btn-andar">
                <i class="fas fa-calendar-alt" style="font-size:0.75rem;"></i> Filter
            </button>
        </form>
    </div>

    <!-- ── Flash Message ── -->
    <?php if(session()->getFlashdata('msg')): ?>
        <div class="flash-alert flash-success mb-4">
            <i class="fas fa-check-circle"></i>
            <?= session()->getFlashdata('msg') ?>
            <button type="button" onclick="this.parentElement.remove()" class="flash-close">&times;</button>
        </div>
    <?php endif; ?>

    <!-- ── Table Card ── -->
    <div class="dm-card">

        <!-- Card Header: Controls -->
        <div class="dm-card-header">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <label style="font-size:0.72rem;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--ink-muted);white-space:nowrap;">Show</label>
                    <select id="perPageSelect" class="dm-select">
                        <?php foreach($perPageOptions as $option): ?>
                            <option value="<?= $option ?>" <?= ($currentPerPage == $option) ? 'selected' : '' ?>>
                                <?= $option === 'all' ? 'All' : $option ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label style="font-size:0.72rem;font-weight:600;letter-spacing:0.8px;text-transform:uppercase;color:var(--ink-muted);">entries</label>
                </div>
                <div class="dm-divider-v"></div>
                <span style="font-size:0.78rem;color:var(--ink-muted);font-family:'DM Mono',monospace;">
                    <strong style="color:var(--ink);"><?= number_format($total) ?></strong> records
                </span>
            </div>
            <div class="dm-search-wrap">
                <i class="fas fa-search dm-search-icon"></i>
                <input type="text" id="searchInput" class="dm-search" placeholder="Search driver name or MMOA…">
            </div>
        </div>

        <!-- Table -->
        <div class="dm-table-wrap">
            <table class="dm-table" id="complianceTable">
                <thead>
                    <tr>
                        <th style="width:44px;">#</th>
                        <th>Driver Details</th>
                        <th>Service Line</th>
                        <th>MMOA No.</th>
                        <th>Daily Goal Progress (4 Cycles)</th>
                        <th>Count</th>
                        <th>Requirement</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php 
                    $start = $pager ? (($pager->currentPage - 1) * $pager->perPage) + 1 : 1;
                    $i = $start; 
                    foreach($compliance_list as $row): 
                        $percentage = ($row['cycle_count'] / 4) * 100;
                        $compliant  = $row['cycle_count'] >= 4;
                    ?>
                    <tr class="compliance-row">
                        <td class="dm-idx"><?= $i++ ?></td>
                        <td>
                            <div class="dm-driver-cell">
                                <div class="dm-avatar"><?php
                                    $parts = explode(' ', trim($row['name'] ?? ''));
                                    $initials = count($parts) >= 2
                                        ? strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1))
                                        : strtoupper(substr($row['name'] ?? 'U', 0, 2));
                                    echo $initials;
                                ?></div>
                                <span class="dm-driver-name"><?= esc($row['name']) ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="dm-service-line"><?= esc($row['service_line'] ?? '-') ?></span>
                        </td>
                        <td>
                            <span class="dm-mono"><?= esc($row['mmoa_no'] ?? 'N/A') ?></span>
                        </td>
                        <td style="min-width:180px;">
                            <div class="cr-progress-wrap">
                                <div class="cr-progress-track">
                                    <div class="cr-progress-fill <?= $compliant ? 'cr-fill-green' : 'cr-fill-orange' ?>"
                                         style="width:<?= min($percentage, 100) ?>%"></div>
                                    <!-- Milestone ticks -->
                                    <div class="cr-tick" style="left:25%"></div>
                                    <div class="cr-tick" style="left:50%"></div>
                                    <div class="cr-tick" style="left:75%"></div>
                                </div>
                                <span class="cr-progress-pct" style="color:<?= $compliant ? '#16A34A' : '#D97706' ?>">
                                    <?= min(round($percentage), 100) ?>%
                                </span>
                            </div>
                        </td>
                        <td>
                            <span style="font-family:'DM Mono',monospace;font-size:0.82rem;font-weight:700;color:var(--ink);"><?= floor($row['cycle_count']) ?></span>
                            <span style="font-family:'DM Mono',monospace;font-size:0.72rem;color:var(--ink-muted);"> / 4</span>
                        </td>
<td>
                            <?php if($compliant): ?>
                                <span class="dm-status-badge dm-status-compliant">
                                    <i class="fas fa-check" style="font-size:0.52rem;margin-right:4px;"></i> Compliant
                                </span>
                            <?php else: ?>
                                <span class="dm-status-badge dm-status-noncompliant">Non-Compliant</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn-view-taps"
                                onclick="openTapsModal(<?= $row['id'] ?>, '<?= esc($row['name']) ?>', '<?= $selected_date ?>')"
                                <i class="fas fa-clock-rotate-left" style="font-size:0.65rem;"></i> View Taps
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if(empty($compliance_list)): ?>
                    <tr>
                        <td colspan="7" class="dm-empty-state">
                            <i class="fas fa-chart-line" style="font-size:1.8rem;margin-bottom:10px;display:block;opacity:0.25;"></i>
                            No attendance records found for this date.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if($pager && $pager->lastPage > 1): ?>
        <div class="dm-pagination-row">
            <div class="dm-pagination-info">
                Showing <strong><?= $start ?></strong> to <strong><?= min($start + count($compliance_list) - 1, $pager->total) ?></strong> of <strong><?= number_format($pager->total) ?></strong> entries
            </div>
            <nav>
                <ul class="dm-pager">
                    <li class="<?= $pager->currentPage == 1 ? 'disabled' : '' ?>">
                        <a href="?date=<?= $selected_date ?>&perPage=<?= $currentPerPage ?>&page=1"><i class="fas fa-angle-double-left"></i></a>
                    </li>
                    <li class="<?= $pager->currentPage == 1 ? 'disabled' : '' ?>">
                        <a href="?date=<?= $selected_date ?>&perPage=<?= $currentPerPage ?>&page=<?= $pager->currentPage - 1 ?>"><i class="fas fa-angle-left"></i></a>
                    </li>

                    <?php
                    $startPage = max(1, $pager->currentPage - 2);
                    $endPage   = min($pager->lastPage, $pager->currentPage + 2);
                    if($startPage > 1): ?><li class="disabled"><span>…</span></li><?php endif;
                    for($page = $startPage; $page <= $endPage; $page++): ?>
                        <li class="<?= $page == $pager->currentPage ? 'active' : '' ?>">
                            <a href="?date=<?= $selected_date ?>&perPage=<?= $currentPerPage ?>&page=<?= $page ?>"><?= $page ?></a>
                        </li>
                    <?php endfor;
                    if($endPage < $pager->lastPage): ?><li class="disabled"><span>…</span></li><?php endif; ?>

                    <li class="<?= $pager->currentPage == $pager->lastPage ? 'disabled' : '' ?>">
                        <a href="?date=<?= $selected_date ?>&perPage=<?= $currentPerPage ?>&page=<?= $pager->currentPage + 1 ?>"><i class="fas fa-angle-right"></i></a>
                    </li>
                    <li class="<?= $pager->currentPage == $pager->lastPage ? 'disabled' : '' ?>">
                        <a href="?date=<?= $selected_date ?>&perPage=<?= $currentPerPage ?>&page=<?= $pager->lastPage ?>"><i class="fas fa-angle-double-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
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

                <!-- Loading state -->
                <div id="tapsLoading" style="padding:40px;text-align:center;color:var(--text-muted);">
                    <i class="fas fa-spinner fa-spin" style="font-size:1.5rem;margin-bottom:10px;display:block;color:var(--blue);opacity:0.6;"></i>
                    Loading tap records…
                </div>

                <!-- Tap rows -->
                <div id="tapsContent" style="display:none;">
                    <div id="tapsList"></div>

                    <!-- Cycle summary footer -->
                    <div id="tapsSummary" style="padding:14px 24px;border-top:1px solid var(--border);background:var(--surface);display:flex;align-items:center;justify-content:space-between;">
                        <span style="font-size:0.75rem;color:var(--text-muted);font-family:'DM Mono',monospace;">Completed Cycles</span>
                        <span id="tapsCycleCount" style="font-size:0.875rem;font-weight:700;color:var(--ink);font-family:'DM Mono',monospace;"></span>
                    </div>
                </div>

                <!-- Empty state -->
                <div id="tapsEmpty" style="display:none;padding:48px;text-align:center;color:var(--text-muted);">
                    <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:10px;display:block;opacity:0.25;"></i>
                    No tap records found for this date.
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Tapper detail modal (nested / reused) -->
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

    /* Date input */
    .ps-date-input {
        padding: 7px 12px; border-radius: 8px; font-size: 0.78rem;
        font-family: 'DM Mono', monospace; border: 1px solid var(--border);
        background: var(--bg-card); color: var(--ink); outline: none; transition: all 0.2s;
    }
    .ps-date-input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px var(--primary-lt); }

    /* Flash */
    .flash-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; border-radius: 10px; font-size: 0.82rem; font-weight: 500; position: relative;
    }
    .flash-success { background: rgba(22,163,74,0.08); border: 1px solid rgba(22,163,74,0.2); color: #15803D; }
    .flash-close { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.1rem; color: inherit; opacity: 0.6; }
    .flash-close:hover { opacity: 1; }

    /* Card */
    .dm-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
    .dm-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; border-bottom: 1px solid var(--border); flex-wrap: wrap; gap: 12px;
    }
    .dm-divider-v { width: 1px; height: 20px; background: var(--border); }
    .dm-select {
        padding: 5px 10px; border-radius: 8px; font-size: 0.78rem; font-family: 'DM Mono', monospace;
        border: 1px solid var(--border); background: var(--surface); color: var(--ink);
        cursor: pointer; outline: none;
    }
    .dm-select:focus { border-color: var(--blue); box-shadow: 0 0 0 3px var(--primary-lt); }
    .dm-search-wrap { position: relative; }
    .dm-search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.75rem; color: var(--ink-muted); pointer-events: none; }
    .dm-search {
        padding: 7px 14px 7px 34px; border-radius: 8px; font-size: 0.82rem;
        border: 1px solid var(--border); background: var(--surface); color: var(--ink);
        width: 260px; outline: none; transition: all 0.2s;
    }
    .dm-search::placeholder { color: var(--ink-muted); }
    .dm-search:focus { border-color: var(--blue); background: white; box-shadow: 0 0 0 3px var(--primary-lt); width: 300px; }

    /* Table */
    .dm-table-wrap { overflow-x: auto; }
    .dm-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    .dm-table thead th {
        font-size: 0.63rem; font-weight: 600; letter-spacing: 0.9px;
        text-transform: uppercase; color: var(--ink-muted);
        padding: 11px 16px; background: var(--surface);
        border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .dm-table tbody td { padding: 12px 16px; border-bottom: 1px solid rgba(0,0,0,0.04); vertical-align: middle; }
    .dm-table tbody tr.compliance-row { transition: background 0.15s; }
    .dm-table tbody tr.compliance-row:hover { background: var(--surface); }
    .dm-table tbody tr:last-child td { border-bottom: none; }

    .dm-idx { font-family: 'DM Mono', monospace; font-size: 0.7rem; color: var(--ink-muted); }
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
        display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 6px;
        font-size: 0.68rem; font-weight: 600; background: var(--primary-lt); color: var(--primary);
        font-family: 'DM Mono', monospace; letter-spacing: 0.3px;
    }

    /* Progress bar */
    .cr-progress-wrap { display: flex; align-items: center; gap: 10px; }
    .cr-progress-track {
        flex: 1; height: 8px; border-radius: 20px;
        background: var(--surface); border: 1px solid var(--border);
        position: relative; overflow: hidden;
    }
    .cr-progress-fill { height: 100%; border-radius: 20px; transition: width 0.4s ease; }
    .cr-fill-green  { background: linear-gradient(90deg, #16A34A, #22C55E); }
    .cr-fill-orange { background: linear-gradient(90deg, #D97706, #F59E0B); }
    .cr-tick {
        position: absolute; top: 0; bottom: 0; width: 1px;
        background: rgba(255,255,255,0.6); z-index: 1;
    }
    .cr-progress-pct { font-family: 'DM Mono', monospace; font-size: 0.68rem; font-weight: 600; white-space: nowrap; }

    /* Status badges */
    .dm-status-badge {
        display: inline-flex; align-items: center; padding: 3px 10px;
        border-radius: 20px; font-size: 0.65rem; font-weight: 700;
        letter-spacing: 0.5px; font-family: 'DM Mono', monospace;
    }
    .dm-status-compliant    { background: rgba(22,163,74,0.08); color: #16A34A; border: 1px solid rgba(22,163,74,0.2); }
    .dm-status-noncompliant { background: rgba(220,38,38,0.07); color: #DC2626; border: 1px solid rgba(220,38,38,0.2); }

    .dm-empty-state { text-align: center; padding: 48px 16px; color: var(--ink-muted); font-size: 0.85rem; }

    /* Pagination */
    .dm-pagination-row {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; border-top: 1px solid var(--border); flex-wrap: wrap; gap: 10px;
    }
    .dm-pagination-info { font-size: 0.75rem; color: var(--ink-muted); font-family: 'DM Mono', monospace; }
    .dm-pager { display: flex; list-style: none; margin: 0; padding: 0; gap: 4px; }
    .dm-pager li a, .dm-pager li span {
        display: flex; align-items: center; justify-content: center;
        min-width: 30px; height: 30px; padding: 0 8px; border-radius: 7px; font-size: 0.78rem;
        border: 1px solid var(--border); color: var(--ink); text-decoration: none;
        transition: all 0.15s; background: var(--bg-card);
    }
    .dm-pager li.active a { background: var(--blue); color: white; border-color: var(--blue); }
    .dm-pager li:not(.disabled):not(.active) a:hover { border-color: var(--blue); color: var(--blue); background: var(--primary-lt); }
    .dm-pager li.disabled a, .dm-pager li.disabled span { opacity: 0.4; pointer-events: none; }

    @media (max-width: 768px) {
        .dm-card-header { flex-direction: column; align-items: flex-start; }
        .dm-search { width: 100%; }
        .dm-search:focus { width: 100%; }
        .dm-pagination-row { flex-direction: column; align-items: flex-start; }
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
    padding: 12px 24px; border-bottom: 1px solid var(--border);
    gap: 12px;
}
.tap-row:last-child { border-bottom: none; }
.tap-time {
    font-family: 'DM Mono', monospace; font-size: 0.85rem;
    font-weight: 600; color: var(--ink); white-space: nowrap;
}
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('#perPageSelect').on('change', function() {
        window.location.href = '<?= base_url('reports/compliance') ?>?date=<?= $selected_date ?>&perPage=' + $(this).val();
    });

    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#tableBody tr.compliance-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});

function openTapsModal(driverId, driverName, date) {
    document.getElementById('modalDriverName').textContent = driverName;
    document.getElementById('modalDateLabel').textContent  = new Date(date + 'T00:00:00').toLocaleDateString('en-PH', {weekday:'long', year:'numeric', month:'long', day:'numeric'});

    // Reset state
    document.getElementById('tapsLoading').style.display  = 'block';
    document.getElementById('tapsContent').style.display  = 'none';
    document.getElementById('tapsEmpty').style.display    = 'none';
    document.getElementById('tapsList').innerHTML         = '';

    new bootstrap.Modal(document.getElementById('tapHistoryModal')).show();

    fetch(`<?= base_url('reports/getDriverTaps') ?>/${driverId}/${date}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('tapsLoading').style.display = 'none';

            if (!data.success || !data.taps.length) {
                document.getElementById('tapsEmpty').style.display = 'block';
                return;
            }

            // Count cycles (each IN+OUT pair = 1 cycle)
            const inCount  = data.taps.filter(t => t.status === 'IN').length;
            const outCount = data.taps.filter(t => t.status === 'OUT').length;
            const cycles   = Math.min(inCount, outCount);

            const list = document.getElementById('tapsList');
            data.taps.forEach(tap => {
                const time = new Date(tap.timestamp).toLocaleString('en-PH', {hour:'numeric', minute:'2-digit', second:'2-digit', hour12:true});
                const statusClass = tap.status === 'IN' ? 'tap-status-in' : 'tap-status-out';

                let tapperBtn = '<span class="no-tapper">No record</span>';
                if (tap.tapper_name) {
                    tapperBtn = `<button class="btn-who-tapped" onclick="showTapperDetail(${JSON.stringify(tap).replace(/"/g, '&quot;')})">
                        <i class="fas fa-id-card"></i> ${tap.tapper_name.split(',')[0]}
                    </button>`;
                }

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

    // Hide tap history modal, show detail modal
    bootstrap.Modal.getInstance(document.getElementById('tapHistoryModal')).hide();
    new bootstrap.Modal(document.getElementById('tapInfoModal')).show();
}
</script>

<?= $this->include('layouts/footer') ?>