<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar') ?>

<div class="container-fluid px-0">

    <!-- ── Page Header ── -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <p style="font-family:'DM Mono',monospace;font-size:0.68rem;letter-spacing:2px;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;">iTRAK · Terminal Operations</p>
            <h1 style="font-size:1.5rem;font-weight:600;letter-spacing:-0.5px;color:var(--text);margin:0;">Driver Management</h1>
            <p style="font-size:0.78rem;color:var(--text-muted);margin:4px 0 0;font-family:'DM Mono',monospace;">
                <?= date('l, F j, Y') ?> &nbsp;·&nbsp; <strong><?= number_format($total) ?></strong> total records
            </p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <button type="button" class="btn-andar-outline btn-danger-outline" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                <i class="fas fa-trash-alt" style="font-size:0.75rem;"></i> Delete All
            </button>
            <button class="btn-andar-outline" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel" style="font-size:0.75rem;"></i> Import Excel
            </button>
            <a href="<?= base_url('admin/addDriver') ?>" class="btn-andar">
                <i class="fas fa-plus" style="font-size:0.78rem;"></i> Register Driver
            </a>
        </div>
    </div>

    <!-- ── Flash Messages ── -->
    <?php if(session()->getFlashdata('msg')): ?>
        <div class="flash-alert flash-success mb-4">
            <i class="fas fa-check-circle"></i>
            <?= session()->getFlashdata('msg') ?>
            <button type="button" onclick="this.parentElement.remove()" class="flash-close">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="flash-alert flash-error mb-4">
            <i class="fas fa-exclamation-triangle"></i>
            <?= session()->getFlashdata('error') ?>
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
                <input type="text" id="searchInput" class="dm-search" placeholder="Search drivers, MMOA, RFID…">
            </div>
        </div>

        <!-- Table -->
        <div class="dm-table-wrap">
            <table class="dm-table" id="driversTable">
                <thead>
                    <tr>
                        <th style="width:44px;">#</th>
                        <th>Driver/Vehicle Info</th>
                        <th>Service Line</th>
                        <th>MMOA No.</th>
                        <th>Vehicle Info</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th style="width:90px;">Action</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php 
                    $start = $pager ? (($pager->currentPage - 1) * $pager->perPage) + 1 : 1;
                    $i = $start; 
                    foreach($drivers as $d): 
                        $hasProfileImage = !empty($d['profile_image']) && file_exists(FCPATH . 'uploads/profile_images/' . $d['profile_image']);
                        $profileImageUrl = base_url('uploads/profile_images/' . $d['profile_image']);
                        $authDriversCount = isset($d['authorized_drivers']) ? count($d['authorized_drivers']) : 0;
                    ?>
                    <tr class="driver-row" data-driver-id="<?= $d['id'] ?>" data-has-auth="<?= $authDriversCount > 0 ? 'true' : 'false' ?>">
                        <td class="dm-idx"><?= $i++ ?></td>
                        <td>
                            <div class="dm-driver-cell">
                                <!-- Profile Image -->
                                <div class="dm-avatar-wrapper">
                                    <?php if($hasProfileImage): ?>
                                        <img src="<?= $profileImageUrl ?>" alt="Profile" class="dm-avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="dm-avatar-fallback" style="display:none;">
                                            <?php
                                                $parts = explode(', ', ($d['surname'] ?? '') . ', ' . ($d['name'] ?? ''));
                                                if (count($parts) >= 2) {
                                                    echo strtoupper(substr($parts[1], 0, 1) . substr($parts[0], 0, 1));
                                                } else {
                                                    echo strtoupper(substr($d['name'] ?? 'U', 0, 2));
                                                }
                                            ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="dm-avatar">
                                            <?php
                                                $parts = explode(', ', ($d['surname'] ?? '') . ', ' . ($d['name'] ?? ''));
                                                if (count($parts) >= 2) {
                                                    echo strtoupper(substr($parts[1], 0, 1) . substr($parts[0], 0, 1));
                                                } else {
                                                    echo strtoupper(substr($d['name'] ?? 'U', 0, 2));
                                                }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="dm-driver-info-cell">
                                    <div class="dm-driver-name">
                                        <?= esc(($d['surname'] ?? '') . ', ' . ($d['name'] ?? '')) ?>
                                        <?php if($authDriversCount > 0): ?>
                                            <span class="auth-drivers-count-badge">
                                                <i class="fas fa-users"></i> <?= $authDriversCount ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if(!empty($d['unit_no'])): ?>
                                        <div class="dm-unit-info">Unit: <?= esc($d['unit_no']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php $sl = $d['service_line'] ?? '-'; ?>
                            <span class="dm-service-line"><?= esc($sl) ?></span>
                        </td>
                        <td><span class="dm-mono"><?= esc($d['mmoa_no'] ?? '') ?></span></td>
                        <td>
                            <?php 
                            $vehicleInfo = [];
                            if (!empty($d['expires'] ?? '')) $vehicleInfo[] = esc($d['expires']);
                            if (!empty($d['year'] ?? '')) $vehicleInfo[] = esc($d['year']);
                            echo !empty($vehicleInfo) ? '<span class="dm-vehicle">' . implode('<br>', $vehicleInfo) . '</span>' : '<span class="dm-empty">—</span>';
                            ?>
                        </td>
                        <td style="max-width:160px;"><span class="dm-address"><?= esc($d['address'] ?? '') ?></span></td>
                        <td><span class="dm-mono"><?= esc($d['contact_info'] ?? $d['contact_no'] ?? '') ?></span></td>
                        <td>
                            <?php $status = $d['status'] ?? 'ACTIVE'; ?>
                            <span class="dm-status-badge <?= $status == 'ACTIVE' ? 'dm-status-active' : 'dm-status-inactive' ?>">
                                <?= esc($status) ?>
                            </span>
                        </td>
                        <td>
                            <div class="dm-action-group">
                                <a href="<?= base_url('admin/editDriver/'.$d['id']) ?>" class="dm-action-btn dm-action-edit" title="Edit Driver">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('admin/deleteDriver/'.$d['id']) ?>" class="dm-action-btn dm-action-del" title="Delete Driver" onclick="return confirm('Delete this driver?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if(empty($drivers)): ?>
                    <tr>
                        <td colspan="10" class="dm-empty-state">
                            <i class="fas fa-user-slash" style="font-size:1.8rem;margin-bottom:10px;display:block;opacity:0.3;"></i>
                            No drivers found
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
                Showing <strong><?= $start ?></strong> to <strong><?= min($start + count($drivers) - 1, $pager->total) ?></strong> of <strong><?= number_format($pager->total) ?></strong> entries
            </div>
            <nav>
                <ul class="dm-pager">
                    <li class="<?= $pager->currentPage == 1 ? 'disabled' : '' ?>">
                        <a href="?perPage=<?= $currentPerPage ?>&page=1"><i class="fas fa-angle-double-left"></i></a>
                    </li>
                    <li class="<?= $pager->currentPage == 1 ? 'disabled' : '' ?>">
                        <a href="?perPage=<?= $currentPerPage ?>&page=<?= $pager->currentPage - 1 ?>"><i class="fas fa-angle-left"></i></a>
                    </li>

                    <?php
                    $startPage = max(1, $pager->currentPage - 2);
                    $endPage   = min($pager->lastPage, $pager->currentPage + 2);
                    if($startPage > 1): ?><li class="disabled"><span>…</span></li><?php endif;
                    for($page = $startPage; $page <= $endPage; $page++): ?>
                        <li class="<?= $page == $pager->currentPage ? 'active' : '' ?>">
                            <a href="?perPage=<?= $currentPerPage ?>&page=<?= $page ?>"><?= $page ?></a>
                        </li>
                    <?php endfor;
                    if($endPage < $pager->lastPage): ?><li class="disabled"><span>…</span></li><?php endif; ?>

                    <li class="<?= $pager->currentPage == $pager->lastPage ? 'disabled' : '' ?>">
                        <a href="?perPage=<?= $currentPerPage ?>&page=<?= $pager->currentPage + 1 ?>"><i class="fas fa-angle-right"></i></a>
                    </li>
                    <li class="<?= $pager->currentPage == $pager->lastPage ? 'disabled' : '' ?>">
                        <a href="?perPage=<?= $currentPerPage ?>&page=<?= $pager->lastPage ?>"><i class="fas fa-angle-double-right"></i></a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- ── Import Modal ── -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="importForm" action="<?= base_url('admin/importDrivers') ?>" method="post" enctype="multipart/form-data" class="modal-content dm-modal-content">
            <?= csrf_field() ?>
            <div class="dm-modal-header">
                <div>
                    <p class="dm-modal-eyebrow">Import</p>
                    <h5 class="dm-modal-title"><i class="fas fa-file-excel" style="color:#059669;margin-right:8px;"></i>Import from Excel</h5>
                </div>
                <button type="button" class="dm-modal-close" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="dm-modal-body">
                <label for="import_file" id="dropZone" class="dm-dropzone">
                    <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:#059669;margin-bottom:10px;display:block;"></i>
                    <p style="font-weight:600;font-size:0.88rem;margin-bottom:4px;color:var(--ink);">Click to browse or drag &amp; drop</p>
                    <p style="font-size:0.72rem;color:var(--ink-muted);margin:0;">Accepted formats: .xlsx, .xls</p>
                    <input type="file" id="import_file" name="import_file" accept=".xlsx,.xls" required
                           style="position:absolute;width:1px;height:1px;opacity:0;overflow:hidden;">
                    <div id="fileInfo" style="display:none;margin-top:12px;">
                        <span class="dm-badge dm-badge-green"><i class="fas fa-file-excel me-1"></i><span id="fileName"></span></span>
                    </div>
                </label>
                <div class="dm-info-box">
                    <i class="fas fa-info-circle" style="color:#3B82F6;flex-shrink:0;"></i>
                    <span><strong>Note:</strong> Must follow the MOTORELA Excel format (SURNAME, NAME, MMOA NO., etc.).
                    Imported rows get a temporary <code>IMPORT-XXXXXXXXXX</code> RFID tag — assign real tags via <em>Edit</em>.
                    Duplicates are skipped automatically.</span>
                </div>
            </div>
            <div class="dm-modal-footer">
                <button type="button" class="btn-andar-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn-andar" id="importBtn" disabled style="background:#059669;">
                    <i class="fas fa-upload" style="font-size:0.78rem;"></i> Import
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ── Delete All Modal ── -->
<div class="modal fade" id="deleteAllModal" tabindex="-1" aria-labelledby="deleteAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content dm-modal-content">
            <div class="dm-modal-header" style="border-bottom-color:rgba(220,38,38,0.15);">
                <div>
                    <p class="dm-modal-eyebrow" style="color:#DC2626;">Danger Zone</p>
                    <h5 class="dm-modal-title"><i class="fas fa-exclamation-triangle" style="color:#DC2626;margin-right:8px;"></i>Delete All Drivers</h5>
                </div>
                <button type="button" class="dm-modal-close" data-bs-dismiss="modal">&times;</button>
            </div>
            <form id="deleteAllForm" action="<?= base_url('admin/deleteAllDrivers') ?>" method="post">
                <?= csrf_field() ?>
                <div class="dm-modal-body">
                    <div class="dm-warn-box">
                        <i class="fas fa-exclamation-circle" style="color:#D97706;flex-shrink:0;font-size:1rem;"></i>
                        <div>
                            <strong>This action cannot be undone.</strong><br>
                            <span style="font-size:0.8rem;">You are about to permanently delete <strong>ALL <?= number_format($total) ?></strong> drivers from the database, including all RFID assignments and vehicle associations.</span>
                        </div>
                    </div>

                    <div class="dm-check-item">
                        <input class="dm-checkbox" type="checkbox" id="confirmDeleteCheckbox">
                        <label for="confirmDeleteCheckbox" style="color:#DC2626;font-weight:600;font-size:0.82rem;">
                            I understand this will delete ALL driver records and cannot be undone.
                        </label>
                    </div>
                    <div class="dm-check-item">
                        <input class="dm-checkbox" type="checkbox" id="backupConfirmCheckbox">
                        <label for="backupConfirmCheckbox" style="font-size:0.82rem;">
                            I have backed up my data or understand the consequences.
                        </label>
                    </div>
                </div>
                <div class="dm-modal-footer">
                    <button type="button" class="btn-andar-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-andar" id="confirmDeleteBtn" disabled style="background:#DC2626;">
                        <i class="fas fa-trash-alt" style="font-size:0.78rem;"></i> Permanently Delete All
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ── Authorized Drivers Modal ── -->
<div class="modal fade" id="authDriversModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content dm-modal-content">
            <div class="dm-modal-header">
                <div>
                    <p class="dm-modal-eyebrow">Vehicle</p>
                    <h5 class="dm-modal-title" id="authModalTitle">
                        <i class="fas fa-id-card" style="color:var(--blue);margin-right:8px;"></i>
                        <span id="authModalDriverName">Authorized Drivers</span>
                    </h5>
                </div>
                <button type="button" class="dm-modal-close" data-bs-dismiss="modal">&times;</button>
            </div>
            <div class="dm-modal-body" style="padding:0;">
                <div id="authModalContainer" style="padding:16px 20px;">
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                        <span class="ms-2" style="font-size:0.82rem;color:var(--ink-muted);">Loading…</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Styles ── -->
<style>
    /* ── Inherit dashboard design tokens ── */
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

    body { font-family: 'Inter', sans-serif; background: var(--surface); color: var(--ink); }

    h1, h2, h3 { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -0.3px; }

    /* ── Buttons (matching dashboard) ── */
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
    .btn-danger-outline { border-color: rgba(220,38,38,0.25); color: #DC2626; }
    .btn-danger-outline:hover { border-color: #DC2626; background: rgba(220,38,38,0.06); color: #DC2626; }

    /* ── Flash alerts ── */
    .flash-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; border-radius: 10px; font-size: 0.82rem; font-weight: 500;
        position: relative;
    }
    .flash-success { background: rgba(22,163,74,0.08); border: 1px solid rgba(22,163,74,0.2); color: #15803D; }
    .flash-error   { background: rgba(220,38,38,0.07); border: 1px solid rgba(220,38,38,0.2); color: #DC2626; }
    .flash-close { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.1rem; color: inherit; opacity: 0.6; }
    .flash-close:hover { opacity: 1; }

    /* ── Main Card ── */
    .dm-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    /* ── Card Header ── */
    .dm-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 14px 20px; border-bottom: 1px solid var(--border);
        flex-wrap: wrap; gap: 12px;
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

    /* ── Table ── */
    .dm-table-wrap { overflow-x: auto; }
    .dm-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
    .dm-table thead th {
        font-size: 0.63rem; font-weight: 600; letter-spacing: 0.9px;
        text-transform: uppercase; color: var(--ink-muted);
        padding: 11px 16px; background: var(--surface);
        border-bottom: 1px solid var(--border); white-space: nowrap;
    }
    .dm-table tbody td { padding: 12px 16px; border-bottom: 1px solid rgba(0,0,0,0.04); vertical-align: middle; }
    .dm-table tbody tr.driver-row { transition: background 0.15s; cursor: pointer; }
    .dm-table tbody tr.driver-row:hover { background: var(--surface); }
    .dm-table tbody tr.driver-row:last-child td { border-bottom: none; }
    
    
    /* Authorized Drivers Container */
    .auth-drivers-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .auth-driver-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: var(--surface);
        border-radius: 10px;
        transition: all 0.2s;
        border: 1px solid var(--border);
    }
    .auth-driver-item:hover {
        background: var(--primary-lt);
        border-color: var(--primary);
    }
    .auth-driver-avatar {
        flex-shrink: 0;
        width: 48px;
        height: 48px;
    }
    .auth-driver-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid var(--border);
    }
    .auth-driver-initials {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        font-family: 'DM Mono', monospace;
    }
    .auth-driver-info {
        flex: 1;
        min-width: 0;
    }
    .auth-driver-name {
        font-weight: 600;
        color: var(--ink);
        font-size: 0.88rem;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .primary-badge {
        display: inline-block;
        padding: 2px 6px;
        background: #FFD200;
        color: #0A0E1A;
        border-radius: 4px;
        font-size: 0.6rem;
        font-weight: 700;
        font-family: 'DM Mono', monospace;
    }
    .auth-driver-license {
        font-size: 0.72rem;
        color: var(--ink-muted);
        font-family: 'DM Mono', monospace;
        margin-bottom: 2px;
    }
    .auth-driver-address {
        font-size: 0.72rem;
        color: var(--ink-soft);
        line-height: 1.4;
    }

    /* ── Driver Cell with Image and Info ── */
    .dm-driver-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .dm-avatar-wrapper {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
    }
    .dm-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid var(--border);
        background: var(--surface);
    }
    .dm-avatar, .dm-avatar-fallback {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: var(--primary-lt);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        font-family: 'DM Mono', monospace;
        border: 2px solid var(--border);
    }
    .dm-driver-info-cell {
        flex: 1;
        min-width: 0;
    }
    .dm-driver-name {
        font-weight: 600;
        color: var(--ink);
        font-size: 0.85rem;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .dm-unit-info {
        font-size: 0.7rem;
        color: var(--ink-muted);
        font-family: 'DM Mono', monospace;
    }
    
    /* Authorized Drivers Count Badge */
    .auth-drivers-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        background: var(--primary-lt);
        color: var(--primary);
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 600;
        font-family: 'DM Mono', monospace;
        pointer-events: none;
    }

    /* ── Cell Types ── */
    .dm-idx { font-family: 'DM Mono', monospace; font-size: 0.7rem; color: var(--ink-muted); }
    .dm-mono { font-family: 'DM Mono', monospace; font-size: 0.75rem; color: var(--ink); font-weight: 500; }
    .dm-empty { color: var(--ink-muted); font-size: 0.75rem; }
    .dm-address { font-size: 0.78rem; color: var(--ink-soft); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .dm-vehicle { font-size: 0.78rem; color: var(--ink); line-height: 1.5; }

    /* Service line tag */
    .dm-service-line {
        display: inline-flex; align-items: center;
        padding: 2px 8px; border-radius: 6px; font-size: 0.68rem; font-weight: 600;
        background: var(--primary-lt); color: var(--primary);
        font-family: 'DM Mono', monospace; letter-spacing: 0.3px;
    }

    /* RFID */
    .dm-rfid-cell { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .dm-rfid {
        font-family: 'DM Mono', monospace; font-size: 0.7rem;
        background: var(--surface); color: var(--ink);
        padding: 2px 6px; border-radius: 4px; border: 1px solid var(--border);
    }
    .dm-rfid-unassigned { color: #D97706; border-color: rgba(217,119,6,0.3); background: #FFFBEB; }

    /* Badges */
    .dm-badge {
        display: inline-flex; align-items: center; padding: 2px 8px;
        border-radius: 20px; font-size: 0.63rem; font-weight: 700;
        letter-spacing: 0.4px; font-family: 'DM Mono', monospace;
    }
    .dm-badge-warn { background: #FEF3C7; color: #D97706; border: 1px solid rgba(217,119,6,0.2); }
    .dm-badge-green { background: rgba(5,150,105,0.1); color: #059669; border: 1px solid rgba(5,150,105,0.2); }

    /* Status */
    .dm-status-badge {
        display: inline-flex; align-items: center; padding: 3px 10px;
        border-radius: 20px; font-size: 0.65rem; font-weight: 700;
        letter-spacing: 0.5px; font-family: 'DM Mono', monospace;
    }
    .dm-status-active  { background: rgba(22,163,74,0.08); color: #16A34A; border: 1px solid rgba(22,163,74,0.2); }
    .dm-status-inactive{ background: rgba(107,114,128,0.08); color: #6B7280; border: 1px solid rgba(107,114,128,0.2); }

    /* Action buttons */
    .dm-action-group { display: flex; align-items: center; gap: 6px; }
    .dm-action-btn {
        width: 30px; height: 30px; border-radius: 7px; display: flex; align-items: center; justify-content: center;
        font-size: 0.72rem; text-decoration: none; transition: all 0.15s; border: 1px solid var(--border);
    }
    .dm-action-edit { background: var(--surface); color: var(--primary); }
    .dm-action-edit:hover { background: var(--primary-lt); border-color: var(--blue); color: var(--blue); }
    .dm-action-del { background: var(--surface); color: #DC2626; }
    .dm-action-del:hover { background: rgba(220,38,38,0.07); border-color: rgba(220,38,38,0.3); color: #DC2626; }

    /* Empty state */
    .dm-empty-state { text-align: center; padding: 48px 16px; color: var(--ink-muted); font-size: 0.85rem; }

    /* ── Pagination ── */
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

    /* ── Modal (Import/Delete) ── */
    .dm-modal-content { border: none; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.12); }
    .dm-modal-header {
        display: flex; align-items: flex-start; justify-content: space-between;
        padding: 20px 24px; border-bottom: 1px solid var(--border);
    }
    .dm-modal-eyebrow { font-family: 'DM Mono', monospace; font-size: 0.63rem; letter-spacing: 2px; text-transform: uppercase; color: var(--ink-muted); margin: 0 0 4px; }
    .dm-modal-title { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.05rem; font-weight: 600; color: var(--ink); margin: 0; }
    .dm-modal-close {
        background: var(--surface); border: 1px solid var(--border); border-radius: 8px;
        width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem; cursor: pointer; color: var(--ink-muted); line-height: 1;
        transition: all 0.15s; flex-shrink: 0;
    }
    .dm-modal-close:hover { background: var(--border); color: var(--ink); }
    .dm-modal-body { padding: 20px 24px; }
    .dm-modal-footer { display: flex; justify-content: flex-end; gap: 8px; padding: 16px 24px; border-top: 1px solid var(--border); }

    /* Dropzone */
    .dm-dropzone {
        display: block; position: relative; border: 2px dashed rgba(5,150,105,0.35);
        border-radius: 12px; padding: 28px 20px; text-align: center;
        cursor: pointer; transition: all 0.2s; background: rgba(5,150,105,0.03);
    }
    .dm-dropzone:hover { background: rgba(5,150,105,0.07); border-color: #059669; }

    /* Info / warn boxes */
    .dm-info-box {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 12px 14px; border-radius: 10px; font-size: 0.78rem;
        background: rgba(59,130,246,0.06); border: 1px solid rgba(59,130,246,0.2);
        color: var(--ink-soft); margin-top: 14px; line-height: 1.5;
    }
    .dm-warn-box {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 16px; border-radius: 10px; font-size: 0.82rem;
        background: rgba(245,158,11,0.07); border: 1px solid rgba(245,158,11,0.25);
        color: var(--ink); margin-bottom: 18px; line-height: 1.5;
    }

    /* Checkboxes */
    .dm-check-item { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; }
    .dm-checkbox { width: 16px; height: 16px; margin-top: 1px; accent-color: var(--blue); cursor: pointer; flex-shrink: 0; }

    /* Responsive */
    @media (max-width: 768px) {
        .dm-card-header { flex-direction: column; align-items: flex-start; }
        .dm-search { width: 100%; }
        .dm-search:focus { width: 100%; }
        .dm-pagination-row { flex-direction: column; align-items: flex-start; }
    }

    /* ── Authorized Drivers Table ── */
    .auth-drivers-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
    }
    .auth-drivers-table thead th {
        font-size: 0.62rem;
        font-weight: 600;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--ink-muted);
        padding: 8px 12px;
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .auth-drivers-table tbody tr {
        border-bottom: 1px solid rgba(0,0,0,0.04);
        transition: background 0.12s;
    }
    .auth-drivers-table tbody tr:last-child { border-bottom: none; }
    .auth-drivers-table tbody tr:hover { background: var(--primary-lt); }
    .auth-drivers-table tbody td {
        padding: 10px 12px;
        vertical-align: middle;
    }
    .auth-tbl-img {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border);
        display: block;
    }
    .auth-tbl-initials {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        font-family: 'DM Mono', monospace;
    }
    .auth-tbl-name {
        font-weight: 600;
        color: var(--ink);
    }
    .auth-tbl-addr {
        color: var(--ink-soft);
        max-width: 200px;
    }
    .auth-tbl-mono {
        font-family: 'DM Mono', monospace;
        font-size: 0.75rem;
        color: var(--ink);
    }
    .auth-tbl-rfid {
        font-family: 'DM Mono', monospace;
        font-size: 0.72rem;
        padding: 2px 8px;
        border-radius: 5px;
        background: var(--surface);
        border: 1px solid var(--border);
        color: var(--ink);
        white-space: nowrap;
    }
    .auth-tbl-rfid-none {
        color: #D97706;
        background: #FFFBEB;
        border-color: rgba(217,119,6,0.3);
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    
    // Per-page select
    $('#perPageSelect').on('change', function() {
        window.location.href = '<?= base_url('admin/manageDrivers') ?>?perPage=' + $(this).val();
    });

    // Client-side search filter
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#tableBody tr.driver-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    
// REPLACE WITH:
    // Row click handler - open authorized drivers modal
    $('.driver-row').on('click', function(e) {
        if ($(e.target).closest('.dm-action-group, .dm-action-btn, a').length) return;

        var driverId  = $(this).data('driver-id');
        var driverName = $(this).find('.dm-driver-name').contents().filter(function() {
            return this.nodeType === 3; // text node only, skip badge
        }).text().trim();

        // Set modal title
        $('#authModalDriverName').text(driverName || 'Authorized Drivers');

        // Reset container to loading state
        $('#authModalContainer').html(
            '<div class="text-center py-4">' +
            '<div class="spinner-border spinner-border-sm text-primary"></div>' +
            '<span class="ms-2" style="font-size:0.82rem;color:var(--ink-muted);">Loading…</span>' +
            '</div>'
        );

        // Open modal
        var modal = new bootstrap.Modal(document.getElementById('authDriversModal'));
        modal.show();

        // Fetch authorized drivers
        $.ajax({
            url: '<?= base_url('admin/getAuthorizedDriversList') ?>/' + driverId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success && response.count > 0) {
                    $('#authModalContainer').html(response.html);
                } else {
                    $('#authModalContainer').html(
                        '<div class="text-center py-5" style="color:var(--ink-muted);font-size:0.85rem;">' +
                        '<i class="fas fa-user-slash" style="font-size:1.6rem;display:block;margin-bottom:10px;opacity:0.3;"></i>' +
                        'No authorized drivers registered for this vehicle.</div>'
                    );
                }
            },
            error: function() {
                $('#authModalContainer').html(
                    '<div class="text-center py-4" style="color:#DC2626;font-size:0.82rem;">' +
                    '<i class="fas fa-exclamation-circle me-2"></i>An error occurred while loading data.</div>'
                );
            }
        });
    });

    // Import modal – file input
    const fileInput  = document.getElementById('import_file');
    const importBtn  = document.getElementById('importBtn');
    const fileInfo   = document.getElementById('fileInfo');
    const fileNameEl = document.getElementById('fileName');
    const dropZone   = document.getElementById('dropZone');

    fileInput.addEventListener('change', function () {
        if (this.files && this.files.length > 0) {
            fileNameEl.textContent = this.files[0].name;
            fileInfo.style.display = 'block';
            importBtn.disabled = false;
            dropZone.style.background = 'rgba(5,150,105,0.09)';
        }
    });

    dropZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.style.background = 'rgba(5,150,105,0.12)';
    });
    dropZone.addEventListener('dragleave', function () {
        this.style.background = '';
    });
    dropZone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.style.background = '';
        const file = e.dataTransfer.files[0];
        if (!file) return;
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['xlsx', 'xls'].includes(ext)) { alert('Please drop an Excel file (.xlsx or .xls).'); return; }
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;
        fileNameEl.textContent = file.name;
        fileInfo.style.display = 'block';
        importBtn.disabled = false;
        dropZone.style.background = 'rgba(5,150,105,0.09)';
    });

    $('#importForm').on('submit', function () {
        importBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Importing…';
        importBtn.disabled = true;
    });
    $('#importModal').on('hidden.bs.modal', function () {
        fileInput.value = '';
        fileNameEl.textContent = '';
        fileInfo.style.display = 'none';
        importBtn.disabled = true;
        importBtn.innerHTML = '<i class="fas fa-upload" style="font-size:0.78rem;"></i> Import';
        dropZone.style.background = '';
    });

    // Delete all – checkbox validation
    const confirmDeleteCheckbox = document.getElementById('confirmDeleteCheckbox');
    const backupConfirmCheckbox = document.getElementById('backupConfirmCheckbox');
    const confirmDeleteBtn      = document.getElementById('confirmDeleteBtn');

    function validateDeleteAll() {
        if (confirmDeleteCheckbox && backupConfirmCheckbox && confirmDeleteBtn) {
            confirmDeleteBtn.disabled = !(confirmDeleteCheckbox.checked && backupConfirmCheckbox.checked);
        }
    }
    if (confirmDeleteCheckbox) confirmDeleteCheckbox.addEventListener('change', validateDeleteAll);
    if (backupConfirmCheckbox)  backupConfirmCheckbox.addEventListener('change', validateDeleteAll);

    $('#deleteAllModal').on('hidden.bs.modal', function () {
        if (confirmDeleteCheckbox) confirmDeleteCheckbox.checked = false;
        if (backupConfirmCheckbox)  backupConfirmCheckbox.checked = false;
        if (confirmDeleteBtn) confirmDeleteBtn.disabled = true;
    });

    $('#deleteAllForm').on('submit', function () {
        const btn = document.getElementById('confirmDeleteBtn');
        if (btn) {
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Deleting…';
            btn.disabled = true;
        }
    });
    
});
</script>

<?= $this->include('layouts/footer') ?>