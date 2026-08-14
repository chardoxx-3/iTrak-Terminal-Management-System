<style>
    /* ── Sidebar ── */
    #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: var(--sidebar-w);
        height: 100vh;
        background: var(--sidebar-bg);
        display: flex;
        flex-direction: column;
        z-index: 200;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Scrollbar */
    #sidebar::-webkit-scrollbar { width: 4px; }
    #sidebar::-webkit-scrollbar-track { background: transparent; }
    #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

    /* Brand */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 20px 18px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        text-decoration: none;
        flex-shrink: 0;
        transition: background 0.2s ease;
    }

    .sidebar-brand:hover {
        background: rgba(255,255,255,0.03);
    }

    /* Logo image - white background */
    .sidebar-logo-img {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #FFFFFF;  /* White background */
        border-radius: 8px;
        padding: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .sidebar-logo-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .sidebar-brand:hover .sidebar-logo-img {
        transform: scale(1.02);
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .sidebar-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1;
    }

    .sidebar-brand-name {
        font-size: 1.05rem;
        font-weight: 600;
        color: #ffffff;
        letter-spacing: -0.3px;
    }

    .sidebar-brand-version {
        font-family: 'DM Mono', monospace;
        font-size: 0.62rem;
        color: rgba(255,255,255,0.32);
        letter-spacing: 0.5px;
        margin-top: 3px;
    }

    /* Nav sections */
    .sidebar-nav {
        flex: 1;
        padding: 12px 0 20px;
        list-style: none;
    }

    .sidebar-section-label {
        font-family: 'DM Mono', monospace;
        font-size: 0.62rem;
        font-weight: 500;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.22);
        padding: 16px 20px 6px;
        display: block;
    }

    .sidebar-item {
        padding: 1px 10px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 7px;
        color: rgba(255,255,255,0.55);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 400;
        transition: background 0.15s, color 0.15s;
        position: relative;
    }

    .sidebar-link:hover {
        background: var(--sidebar-hover);
        color: rgba(255,255,255,0.88);
    }

    .sidebar-item.active .sidebar-link {
        background: var(--sidebar-active);
        color: #ffffff;
        font-weight: 500;
    }

    .sidebar-item.active .sidebar-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 6px;
        bottom: 6px;
        width: 3px;
        background: var(--primary);
        border-radius: 0 3px 3px 0;
        margin-left: -12px;
    }

    .sidebar-link-icon {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        opacity: 0.7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }

    .sidebar-item.active .sidebar-link .sidebar-link-icon,
    .sidebar-link:hover .sidebar-link-icon {
        opacity: 1;
    }

    .sidebar-link-ext {
        margin-left: auto;
        font-size: 0.65rem;
        opacity: 0.3;
    }

    /* Powered by section - small text, left aligned */
    .sidebar-powered {
        padding: 12px 20px 10px;
        border-top: 1px solid rgba(255,255,255,0.07);
        margin-top: 8px;
        text-align: left;
    }

    .powered-text {
        font-family: 'DM Mono', monospace;
        font-size: 0.58rem;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.25);
        margin-bottom: 3px;
    }

    .powered-by {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.65rem;
        font-weight: 400;
        color: rgba(255,255,255,0.35);
        letter-spacing: 0.2px;
    }

    .powered-by strong {
        color: rgba(255,210,0,0.7);
        font-weight: 500;
    }

    /* Bottom logout */
    .sidebar-footer {
        padding: 6px 10px 20px;
        flex-shrink: 0;
    }

    .sidebar-logout {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 7px;
        color: rgba(255,255,255,0.45);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 400;
        transition: background 0.15s, color 0.15s;
        width: 100%;
        border: none;
        background: transparent;
        cursor: pointer;
    }

    .sidebar-logout:hover {
        background: rgba(220, 38, 38, 0.12);
        color: #FCA5A5;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .sidebar-logo-img {
            width: 34px;
            height: 34px;
        }
        .sidebar-brand-name {
            font-size: 0.9rem;
        }
        .powered-text, .powered-by {
            font-size: 0.55rem;
        }
    }
</style>

<nav id="sidebar">
    <!-- Brand with Logo Image - White Background -->
    <a href="<?= base_url('admin') ?>" class="sidebar-brand">
        <div class="sidebar-logo-img">
            <img src="/uploads/logo.png" alt="iTrak Logo">
        </div>
        <div class="sidebar-brand-text">
        </div>
    </a>

    <!-- Navigation -->
    <ul class="sidebar-nav">

        <li class="sidebar-item <?= (uri_string() == 'admin') ? 'active' : '' ?>">
            <a href="<?= base_url('admin') ?>" class="sidebar-link">
                <span class="sidebar-link-icon"><i class="fas fa-chart-pie"></i></span>
                Dashboard
            </a>
        </li>

        <span class="sidebar-section-label">Management</span>

        <li class="sidebar-item <?= (uri_string() == 'admin/manageDrivers') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/manageDrivers') ?>" class="sidebar-link">
                <span class="sidebar-link-icon"><i class="fas fa-id-card"></i></span>
                Drivers &amp; Units
            </a>
        </li>

        <span class="sidebar-section-label">Monitoring</span>

        <li class="sidebar-item <?= (uri_string() == 'admin/rfidActivity') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/rfidActivity') ?>" class="sidebar-link">
                <span class="sidebar-link-icon"><i class="fas fa-history"></i></span>
                RFID Activity Log
            </a>
        </li>

        <li class="sidebar-item <?= (uri_string() == 'reports') ? 'active' : '' ?>">
            <a href="<?= base_url('reports') ?>" class="sidebar-link">
                <span class="sidebar-link-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                Daily Payments
            </a>
        </li>

        <li class="sidebar-item <?= (uri_string() == 'reports/compliance') ? 'active' : '' ?>">
            <a href="<?= base_url('reports/compliance') ?>" class="sidebar-link">
                <span class="sidebar-link-icon"><i class="fas fa-clipboard-check"></i></span>
                Compliance Log
            </a>
        </li>

        <li class="sidebar-item <?= (uri_string() == 'admin/violatorsReport') ? 'active' : '' ?>">
    <a href="<?= base_url('admin/violatorsReport') ?>" class="sidebar-link">
        <span class="sidebar-link-icon"><i class="fas fa-triangle-exclamation"></i></span>
        Violators Report
    </a>
</li>

        <span class="sidebar-section-label">Public</span>

        <li class="sidebar-item">
            <a href="<?= base_url('passenger') ?>" class="sidebar-link" target="_blank">
                <span class="sidebar-link-icon"><i class="fas fa-display"></i></span>
                Passenger View
                <span class="sidebar-link-ext"><i class="fas fa-arrow-up-right-from-square"></i></span>
            </a>
        </li>

    </ul>

    <!-- Powered by Section (small text, left aligned, above sign out) -->
    <div class="sidebar-powered">
        <div class="powered-text">Powered by</div>
        <div class="powered-by"><strong>internix</strong></div>
    </div>

    <!-- Logout -->
    <div class="sidebar-footer">
        <a href="<?= base_url('auth/logout') ?>" class="sidebar-logout">
            <span class="sidebar-link-icon"><i class="fas fa-arrow-right-from-bracket"></i></span>
            Sign Out
        </a>
    </div>
</nav>

<!-- Start Content Wrapper -->
<div id="content">
    <!-- Topbar -->
    <nav class="topbar">
        <p class="topbar-greeting">
            Welcome back, <strong><?= session()->get('username') ?></strong>
        </p>
        <div class="topbar-right">
            <span class="status-pill">System Online</span>
            <div class="topbar-user" title="<?= session()->get('username') ?>">
                <?= strtoupper(substr(session()->get('username'), 0, 2)) ?>
            </div>
        </div>
    </nav>