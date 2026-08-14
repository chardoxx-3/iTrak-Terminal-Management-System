<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid px-0">

    <!-- Page Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <p style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">ANDAR · RFID Monitoring</p>
            <h1 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.5px;color:var(--text);margin:0;">RFID Activity Log</h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:4px 0 0;font-family:'DM Mono',monospace;">
                View and filter tap activity records
            </p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <button onclick="window.print()" class="btn-andar-outline">
                <i class="fas fa-print"></i> Print
            </button>
            <a href="<?= base_url('admin') ?>" class="btn-andar">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="andar-card mb-4">
        <div class="andar-card-header">
            <span class="andar-card-title">Filter Records</span>
            <span style="font-family:'DM Mono',monospace;font-size:0.68rem;color:var(--text-muted);">Adjust date range</span>
        </div>
        <div class="andar-card-body">
            <form method="GET" action="<?= base_url('admin/rfidActivity') ?>" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label style="font-size:0.72rem;font-weight:600;font-family:'DM Mono',monospace;color:var(--text-muted);margin-bottom:5px;display:block;">Start Date</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="<?= $start_date ?>">
                </div>
                <div class="col-md-3">
                    <label style="font-size:0.72rem;font-weight:600;font-family:'DM Mono',monospace;color:var(--text-muted);margin-bottom:5px;display:block;">End Date</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="<?= $end_date ?>">
                </div>
                <div class="col-md-2">
                    <label style="font-size:0.72rem;font-weight:600;font-family:'DM Mono',monospace;color:var(--text-muted);margin-bottom:5px;display:block;">Route</label>
                    <select name="route" class="form-select form-select-sm">
                        <option value="">All Routes</option>
                        <option value="R-1" <?= $route_filter == 'R-1' ? 'selected' : '' ?>>R-1 Poblacion</option>
                        <option value="R-2" <?= $route_filter == 'R-2' ? 'selected' : '' ?>>R-2 Tupsan</option>
                        <option value="R-3" <?= $route_filter == 'R-3' ? 'selected' : '' ?>>R-3 Naasag</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label style="font-size:0.72rem;font-weight:600;font-family:'DM Mono',monospace;color:var(--text-muted);margin-bottom:5px;display:block;">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="IN" <?= $status_filter == 'IN' ? 'selected' : '' ?>>IN</option>
                        <option value="OUT" <?= $status_filter == 'OUT' ? 'selected' : '' ?>>OUT</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn-andar w-100" style="padding:6px 12px;">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                </div>
            </form>
            
            <!-- Quick Date Presets -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex gap-2 flex-wrap">
                        <span style="font-size:0.7rem;color:var(--text-muted);margin-right:5px;">Quick:</span>
                        <a href="?start_date=<?= date('Y-m-d') ?>&end_date=<?= date('Y-m-d') ?>" class="date-preset">Today</a>
                        <a href="?start_date=<?= date('Y-m-d', strtotime('-1 day')) ?>&end_date=<?= date('Y-m-d', strtotime('-1 day')) ?>" class="date-preset">Yesterday</a>
                        <a href="?start_date=<?= date('Y-m-d', strtotime('-7 days')) ?>&end_date=<?= date('Y-m-d') ?>" class="date-preset">Last 7 Days</a>
                        <a href="?start_date=<?= date('Y-m-d', strtotime('-30 days')) ?>&end_date=<?= date('Y-m-d') ?>" class="date-preset">Last 30 Days</a>
                        <a href="?start_date=<?= date('Y-m-01') ?>&end_date=<?= date('Y-m-t') ?>" class="date-preset">This Month</a>
                        <a href="?start_date=<?= date('Y-m-d', strtotime('first day of January')) ?>&end_date=<?= date('Y-m-d') ?>" class="date-preset">Year to Date</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card" style="padding:12px 16px;">
                <div class="stat-icon" style="background:rgba(0,58,143,0.1);color:#003A8F;">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <div>
                    <p class="stat-label" style="margin-bottom:0;">Total Taps</p>
                    <p class="stat-value" style="font-size:1.3rem;"><?= $total_taps ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="padding:12px 16px;">
                <div class="stat-icon" style="background:rgba(22,163,74,0.1);color:#16A34A;">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <div>
                    <p class="stat-label" style="margin-bottom:0;">IN Records</p>
                    <p class="stat-value" style="font-size:1.3rem;"><?= $in_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="padding:12px 16px;">
                <div class="stat-icon" style="background:rgba(220,38,38,0.1);color:#DC2626;">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div>
                    <p class="stat-label" style="margin-bottom:0;">OUT Records</p>
                    <p class="stat-value" style="font-size:1.3rem;"><?= $out_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card" style="padding:12px 16px;">
                <div class="stat-icon" style="background:rgba(245,158,11,0.1);color:#D97706;">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="stat-label" style="margin-bottom:0;">Unique Drivers</p>
                    <p class="stat-value" style="font-size:1.3rem;"><?= $unique_drivers ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Table -->
    <div class="andar-card">
        <div class="andar-card-header">
            <span class="andar-card-title">RFID Tap Records</span>
            <span style="display:inline-flex;align-items:center;gap:5px;font-size:0.72rem;color:var(--text-muted);">
                <i class="fas fa-clock"></i> 
                <?= count($activities) ?> records found
            </span>
        </div>
        <div style="overflow-x:auto;">
            <table class="andar-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Driver</th>
                        <th>Route</th>
                        <th>Status</th>
                        <th>Date</th>
<th>Time</th>
<th>Who Tapped</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($activities)): ?>
                        <?php foreach ($activities as $i => $activity): ?>
                            <tr>
                                <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:0.72rem;">
                                    <?= ($current_page - 1) * $per_page + $i + 1 ?>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div style="width:32px;height:32px;border-radius:50%;background:var(--primary-lt);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;flex-shrink:0;">
                                            <?php
                                                $initials = '';
                                                $parts = explode(', ', $activity['driver_name'] ?? '');
                                                if (count($parts) >= 2) {
                                                    $initials = strtoupper(substr($parts[1], 0, 1) . substr($parts[0], 0, 1));
                                                } else {
                                                    $initials = strtoupper(substr($activity['driver_name'] ?? 'U', 0, 2));
                                                }
                                                echo $initials;
                                            ?>
                                        </div>
                                        <div>
                                            <span style="font-size:0.85rem;font-weight:500;"><?= esc($activity['driver_name'] ?? '—') ?></span>
                                            <br>
                                            <span style="font-size:0.65rem;font-family:'DM Mono',monospace;color:var(--text-muted);"><?= esc($activity['mmoa_no'] ?? '') ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
<?php
    $routeClass = '';
    $routeText = isset($activity['service_line']) && !empty($activity['service_line']) 
        ? esc($activity['service_line']) 
        : '—';
    
    if (strpos($routeText, 'R-1') !== false) {
        $routeClass = 'badge-r1';
    } elseif (strpos($routeText, 'R-2') !== false) {
        $routeClass = 'badge-r2';
    } elseif (strpos($routeText, 'R-3') !== false) {
        $routeClass = 'badge-r3';
    }
?>
                                    <span class="route-badge-sm <?= $routeClass ?>"><?= $routeText ?></span>
                                </td>
                                <td>
                                    <?php if ($activity['status'] === 'IN'): ?>
                                        <span class="badge-in">IN</span>
                                    <?php else: ?>
                                        <span class="badge-out">OUT</span>
                                    <?php endif; ?>
                                </td>
                                <td style="font-family:'DM Mono',monospace;font-size:0.78rem;color:var(--text-muted);">
                                    <?= date('M j, Y', strtotime($activity['timestamp'])) ?>
                                </td>
<td style="font-family:'DM Mono',monospace;font-size:0.85rem;font-weight:500;">
                                    <?= date('h:i:s A', strtotime($activity['timestamp'])) ?>
                                </td>
                                <td>
                                    <?php if (!empty($activity['tapper_name'])): ?>
                                    <button class="btn btn-sm btn-tap-info"
                                        style="background:rgba(49,130,206,0.1);color:#2B6CB0;border:1px solid rgba(49,130,206,0.3);border-radius:20px;font-size:0.72rem;padding:4px 12px;font-weight:600;white-space:nowrap;"
                                        onclick="showTapModal(<?= esc(json_encode([
                                            'tapper_name'            => $activity['tapper_name'],
                                            'tapper_address'         => $activity['tapper_address'],
                                            'tapper_license_no'      => $activity['tapper_license_no'],
                                            'tapper_license_expiry'  => $activity['tapper_license_expiry'],
                                            'tapper_profile_image'   => $activity['tapper_profile_image'],
                                            'tapper_is_primary'      => $activity['tapper_is_primary'],
                                            'status'                 => $activity['status'],
                                            'timestamp'              => $activity['timestamp'],
                                        ]), 'attr') ?>)">
                                        <i class="fas fa-id-card me-1"></i>Who Tapped
                                    </button>
                                    <?php else: ?>
                                    <span style="color:var(--text-muted);font-size:0.75rem;">No tap record</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center;color:var(--text-muted);padding:40px;font-size:0.85rem;">
                                <i class="fas fa-inbox" style="font-size:2rem;margin-bottom:10px;display:block;opacity:0.5;"></i>
                                No RFID activity found for the selected filters.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($pager && $pager->getTotal() > $per_page): ?>
        <div class="andar-card-body" style="border-top:1px solid var(--border);">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div style="font-size:0.75rem;color:var(--text-muted);">
                    Showing <?= (($current_page - 1) * $per_page) + 1 ?> to <?= min($current_page * $per_page, $pager->getTotal()) ?> of <?= $pager->getTotal() ?> records
                </div>
                <div>
                    <?= $pager->links() ?>
                </div>
                <div>
                    <form method="GET" action="<?= base_url('admin/rfidActivity') ?>" class="d-flex align-items-center gap-2">
                        <input type="hidden" name="start_date" value="<?= $start_date ?>">
                        <input type="hidden" name="end_date" value="<?= $end_date ?>">
                        <input type="hidden" name="route" value="<?= $route_filter ?>">
                        <input type="hidden" name="status" value="<?= $status_filter ?>">
                        <label style="font-size:0.7rem;color:var(--text-muted);">Show:</label>
                        <select name="per_page" class="form-select form-select-sm" style="width:70px;" onchange="this.form.submit()">
                            <option value="20" <?= $per_page == 20 ? 'selected' : '' ?>>20</option>
                            <option value="50" <?= $per_page == 50 ? 'selected' : '' ?>>50</option>
                            <option value="100" <?= $per_page == 100 ? 'selected' : '' ?>>100</option>
                            <option value="200" <?= $per_page == 200 ? 'selected' : '' ?>>200</option>
                            <option value="500" <?= $per_page == 500 ? 'selected' : '' ?>>500</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- Tap Info Modal -->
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
                        <div id="tapperExpiry" style="font-size:0.875rem;font-weight:600;color:var(--ink);"></div>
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

<script>
function showTapModal(tap) {
    const img = document.getElementById('tapperPhoto');
    const placeholder = document.getElementById('tapperPhotoPlaceholder');
    if (tap.tapper_profile_image) {
        img.src = '<?= base_url('uploads/profile_images/') ?>' + tap.tapper_profile_image;
        img.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        img.style.display = 'none';
        placeholder.style.display = 'flex';
    }

    const badge = document.getElementById('tapperBadge');
    badge.style.cssText = '';
    if (tap.tapper_is_primary == 1 || tap.tapper_is_primary === true) {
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
        expEl.textContent = new Date(tap.tapper_license_expiry).toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'});
        expEl.style.color = isExpired ? '#E53E3E' : 'var(--ink)';
    } else {
        expEl.textContent = '—';
        expEl.style.color = 'var(--ink)';
    }

    const statusEl = document.getElementById('tapperStatus');
    statusEl.textContent = tap.status || '—';
    statusEl.style.color = tap.status === 'IN' ? '#0D9E6B' : '#E53E3E';

    document.getElementById('tapperTime').textContent = tap.timestamp
        ? new Date(tap.timestamp).toLocaleString('en-PH', {month:'short',day:'numeric',hour:'numeric',minute:'2-digit',hour12:true})
        : '—';

    new bootstrap.Modal(document.getElementById('tapInfoModal')).show();
}
</script>

<style>
.date-preset {
    display: inline-block;
    padding: 4px 12px;
    font-size: 0.7rem;
    font-family: 'DM Mono', monospace;
    color: var(--text-muted);
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.2s;
}
.date-preset:hover {
    background: var(--primary-lt);
    border-color: var(--primary);
    color: var(--primary);
}
.route-badge-sm {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.68rem;
    font-weight: 600;
    font-family: 'DM Mono', monospace;
}
.badge-r1 { background: rgba(0,58,143,0.1); color: #003A8F; }
.badge-r2 { background: rgba(5,150,105,0.1); color: #059669; }
.badge-r3 { background: rgba(124,58,237,0.1); color: #7C3AED; }
.form-control-sm, .form-select-sm {
    font-size: 0.78rem;
    border-radius: 6px;
    border-color: var(--border);
}
.form-control-sm:focus, .form-select-sm:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(0,58,143,0.1);
}
</style>

<!-- Custom Pagination Style -->
<style>
.pagination {
    margin: 0;
    gap: 4px;
}
.page-link {
    padding: 5px 10px;
    font-size: 0.75rem;
    font-family: 'DM Mono', monospace;
    color: var(--text);
    border: 1px solid var(--border);
    border-radius: 6px;
    background: var(--bg-card);
}
.page-link:hover {
    background: var(--primary-lt);
    border-color: var(--primary);
    color: var(--primary);
}
.page-item.active .page-link {
    background: var(--primary);
    border-color: var(--primary);
    color: white;
}
.page-item.disabled .page-link {
    color: var(--text-muted);
    background: var(--bg);
}
</style>

<?= $this->include('layouts/footer') ?>