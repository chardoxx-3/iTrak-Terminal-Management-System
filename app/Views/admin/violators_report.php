<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="page-header" style="margin-bottom:28px;">
    <div>
        <h1 style="font-size:1.6rem;font-weight:800;color:var(--ink);margin-bottom:4px;">
            <i class="fas fa-triangle-exclamation" style="color:#E53E3E;margin-right:8px;"></i>Violators Report
        </h1>
        <p style="color:var(--text-muted);font-size:0.875rem;">Violations filed by gate officers at the terminal</p>
    </div>
    <a href="<?= base_url('admin/rfidActivity') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-history me-1"></i> RFID Activity
    </a>
</div>

<!-- Filter bar -->
<form method="get" class="card mb-4" style="border-radius:16px;border:1px solid var(--border);">
    <div class="card-body d-flex flex-wrap gap-3 align-items-end" style="padding:20px 24px;">
        <div>
            <label class="form-label fw-bold" style="font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);">From</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="<?= esc($start_date) ?>">
        </div>
        <div>
            <label class="form-label fw-bold" style="font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);">To</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="<?= esc($end_date) ?>">
        </div>
        <div>
            <label class="form-label fw-bold" style="font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);">Type</label>
            <select name="type" class="form-select form-select-sm" style="min-width:180px;">
                <option value="">All Types</option>
                <?php foreach ($violation_types as $vt): ?>
                    <option value="<?= esc($vt) ?>" <?= $type_filter === $vt ? 'selected' : '' ?>><?= esc($vt) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fas fa-filter me-1"></i>Apply
        </button>
        <a href="<?= base_url('admin/violatorsReport') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
</form>

<!-- Summary badges -->
<div class="d-flex flex-wrap gap-3 mb-4">
    <div class="stat-badge">
        <span class="stat-badge-num"><?= $total ?></span>
        <span class="stat-badge-label">Total Violations</span>
    </div>
    <?php foreach (array_slice($type_counts, 0, 4, true) as $type => $cnt): ?>
    <div class="stat-badge" style="border-color:rgba(229,62,62,0.3);background:rgba(229,62,62,0.05);">
        <span class="stat-badge-num" style="color:#E53E3E;"><?= $cnt ?></span>
        <span class="stat-badge-label"><?= esc($type) ?></span>
    </div>
    <?php endforeach; ?>
</div>

<!-- Table -->
<div class="card" style="border-radius:16px;border:1px solid var(--border);overflow:hidden;">
    <?php if (empty($violations)): ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-check-circle fa-2x mb-3" style="color:#0D9E6B;opacity:0.5;"></i>
            <p class="mb-0">No violations found for the selected period.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:0.875rem;">
            <thead style="background:var(--surface);font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);">
                <tr>
                    <th style="padding:14px 20px;">#</th>
                    <th>Date &amp; Time</th>
                    <th>Driver / Vehicle</th>
                    <th>Plate</th>
                    <th>Route</th>
                    <th>Violation Type</th>
                    <th>Notes</th>
                    <th>Reported By</th>
                    <th>Tap Info</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($violations as $i => $v): ?>
                <tr>
                    <td style="padding:14px 20px;color:var(--text-muted);"><?= $i + 1 ?></td>
                    <td style="white-space:nowrap;">
                        <strong><?= date('M j, Y', strtotime($v['reported_at'])) ?></strong><br>
                        <span style="color:var(--text-muted);font-size:0.8rem;"><?= date('h:i A', strtotime($v['reported_at'])) ?></span>
                    </td>
                    <td>
                        <strong><?= esc($v['driver_name'] ?? 'Unknown') ?></strong><br>
                        <span style="color:var(--text-muted);font-size:0.78rem;">MMOA <?= esc($v['mmoa_no'] ?? '--') ?></span>
                    </td>
                    <td><?= esc($v['plate_number'] ?? '--') ?></td>
                    <td><?= esc($v['service_line'] ?? '--') ?></td>
                    <td>
                        <span class="badge" style="background:rgba(229,62,62,0.12);color:#C53030;font-size:0.75rem;padding:5px 12px;border-radius:20px;font-weight:600;">
                            <?= esc($v['violation_type']) ?>
                        </span>
                    </td>
                    <td style="max-width:200px;color:var(--text-muted);">
                        <?= esc($v['notes'] ?: '—') ?>
                    </td>
                    <td style="white-space:nowrap;"><?= esc($v['reported_by']) ?></td>
                    <td>
                        <?php if (!empty($v['tap_info'])): ?>
                        <button class="btn btn-sm btn-tap-info" style="background:rgba(49,130,206,0.1);color:#2B6CB0;border:1px solid rgba(49,130,206,0.3);border-radius:20px;font-size:0.72rem;padding:4px 12px;font-weight:600;white-space:nowrap;"
                            onclick="showTapModal(<?= esc(json_encode($v['tap_info']), 'attr') ?>, <?= esc(json_encode($v), 'attr') ?>)">
                            <i class="fas fa-id-card me-1"></i>Who Tapped
                        </button>
                        <?php else: ?>
                        <span style="color:var(--text-muted);font-size:0.75rem;">No tap record</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<style>
.stat-badge {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 14px 20px;
    min-width: 120px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.stat-badge-num   { font-size: 1.6rem; font-weight: 800; color: var(--ink); line-height: 1; }
.stat-badge-label { font-size: 0.72rem; font-weight: 600; color: var(--text-muted); letter-spacing: 0.5px; }
</style>

<!-- Tap Info Modal -->
<div class="modal fade" id="tapInfoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:20px;border:1px solid var(--border);overflow:hidden;">
            <div class="modal-header" style="background:var(--surface);border-bottom:1px solid var(--border);padding:18px 24px;">
                <div>
                    <h6 class="modal-title mb-0" style="font-weight:800;font-size:1rem;color:var(--ink);">
                        <i class="fas fa-id-card me-2" style="color:var(--blue);"></i>Driver Who Tapped
                    </h6>
                    <p class="mb-0 mt-1" style="font-size:0.75rem;color:var(--text-muted);" id="tapViolationContext"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:24px;">

                <!-- Tapper card -->
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div id="tapperPhotoWrap" style="flex-shrink:0;">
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

                <!-- Details grid -->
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
function showTapModal(tap, violation) {
    // Context line
    document.getElementById('tapViolationContext').textContent =
        'Violation: ' + violation.violation_type + ' — ' +
        new Date(violation.reported_at).toLocaleString('en-PH', {month:'short',day:'numeric',hour:'numeric',minute:'2-digit'});

    // Photo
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

    // Badge: Primary / Alternate
    const badge = document.getElementById('tapperBadge');
    if (tap.tapper_is_primary == 1 || tap.tapper_is_primary === true) {
        badge.textContent = 'Primary Driver';
        badge.style.cssText += ';background:rgba(13,158,107,0.12);color:#0D9E6B;';
    } else {
        badge.textContent = 'Alternate Driver';
        badge.style.cssText += ';background:rgba(237,137,54,0.12);color:#C05621;';
    }

    document.getElementById('tapperName').textContent    = tap.tapper_name    || '—';
    document.getElementById('tapperAddress').textContent = tap.tapper_address  || '—';
    document.getElementById('tapperLicense').textContent = tap.tapper_license_no || '—';

    // Expiry with color if expired
    const expEl = document.getElementById('tapperExpiry');
    const expiry = tap.tapper_license_expiry;
    if (expiry) {
        const isExpired = new Date(expiry) < new Date();
        expEl.textContent = new Date(expiry).toLocaleDateString('en-PH', {year:'numeric',month:'short',day:'numeric'});
        expEl.style.color = isExpired ? '#E53E3E' : 'var(--ink)';
    } else {
        expEl.textContent = '—';
        expEl.style.color = 'var(--ink)';
    }

    // Status chip
    const statusEl = document.getElementById('tapperStatus');
    statusEl.textContent = tap.status || '—';
    statusEl.style.color = tap.status === 'IN' ? '#0D9E6B' : '#E53E3E';

    // Tap time
    const tapTime = tap.timestamp ? new Date(tap.timestamp).toLocaleString('en-PH', {
        month:'short', day:'numeric', hour:'numeric', minute:'2-digit', hour12:true
    }) : '—';
    document.getElementById('tapperTime').textContent = tapTime;

    new bootstrap.Modal(document.getElementById('tapInfoModal')).show();
}
</script>

<?= $this->include('layouts/footer') ?>