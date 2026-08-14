<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTRAK | Fleet Management Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:       #003A8F;
            --primary-dk:    #00276A;
            --primary-lt:    #E8F0FC;
            --primary-mid:   rgba(0, 58, 143, 0.08);
            --secondary:     #6C757D;
            --text:          #1A1A1A;
            --text-muted:    #6C757D;
            --bg:            #F5F7FA;
            --bg-card:       #FFFFFF;
            --border:        #E4E8EF;
            --sidebar-bg:    #001D54;
            --sidebar-dk:    #00133A;
            --sidebar-hover: rgba(255,255,255,0.06);
            --sidebar-active:rgba(255,255,255,0.10);
            --sidebar-text:  rgba(255,255,255,0.55);
            --sidebar-head:  rgba(255,255,255,0.20);
            --topbar-h:      62px;
            --sidebar-w:     248px;
            --radius:        10px;
            --radius-sm:     6px;
            --shadow-sm:     0 1px 4px rgba(0,0,0,0.07);
            --shadow-md:     0 4px 16px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            font-size: 0.925rem;
        }

        /* ── Wrapper ── */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ── Topbar ── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-w);
            right: 0;
            height: var(--topbar-h);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            z-index: 100;
            gap: 16px;
        }

        .topbar-greeting {
            font-size: 0.88rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        .topbar-greeting strong {
            color: var(--text);
            font-weight: 600;
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'DM Mono', monospace;
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            color: #1A6B3A;
            background: #EAFAF1;
            border: 1px solid rgba(26, 107, 58, 0.2);
            border-radius: 100px;
            padding: 5px 12px;
        }

        .status-pill::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #22C55E;
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.4; }
        }

        .topbar-user {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 600;
            color: white;
            letter-spacing: 0.5px;
        }

        /* ── Content area ── */
        #content {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            width: calc(100% - var(--sidebar-w));
            padding: 28px 32px;
            min-height: calc(100vh - var(--topbar-h));
        }

        /* ── Shared card styles (used across pages) ── */
        .andar-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .andar-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .andar-card-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.1px;
        }

        .andar-card-body {
            padding: 20px;
        }

        /* Stat cards */
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            display: flex;
            align-items: flex-start;
            gap: 16px;
            transition: box-shadow 0.2s;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.1rem;
        }

        .stat-icon.blue   { background: var(--primary-lt); color: var(--primary); }
        .stat-icon.green  { background: #EAFAF1; color: #16A34A; }
        .stat-icon.orange { background: #FFF7ED; color: #EA580C; }
        .stat-icon.teal   { background: #E6F7F7; color: #0E7490; }

        .stat-label {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 1.55rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -0.8px;
            line-height: 1;
        }

        .stat-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* Tables */
        .andar-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .andar-table thead th {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--text-muted);
            padding: 10px 16px;
            background: var(--bg);
            border-bottom: 1px solid var(--border);
        }

        .andar-table tbody td {
            padding: 11px 16px;
            border-bottom: 1px solid #F0F2F5;
            color: var(--text);
            vertical-align: middle;
        }

        .andar-table tbody tr:last-child td { border-bottom: none; }
        .andar-table tbody tr:hover td { background: var(--primary-mid); }

        /* Badges */
        .badge-in {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 100px;
            background: #EAFAF1;
            color: #16A34A;
            border: 1px solid rgba(22, 163, 74, 0.2);
        }

        .badge-out {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 100px;
            background: #FFF5F5;
            color: #DC2626;
            border: 1px solid rgba(220, 38, 38, 0.15);
        }

        .badge-in::before, .badge-out::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
        }

        .badge-in::before  { background: #22C55E; }
        .badge-out::before { background: #EF4444; }

        /* Buttons */
        .btn-andar {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            background: var(--primary);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.83rem;
            font-weight: 500;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s, transform 0.14s;
        }

        .btn-andar:hover {
            background: var(--primary-dk);
            color: white;
            transform: translateY(-1px);
        }

        .btn-andar-ghost {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            background: transparent;
            color: var(--primary);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.83rem;
            font-weight: 500;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s, border-color 0.18s;
        }

        .btn-andar-ghost:hover {
            background: var(--primary-lt);
            border-color: rgba(0,58,143,0.25);
            color: var(--primary);
        }

        /* Alert overrides */
        .alert {
            border-radius: var(--radius-sm);
            font-size: 0.85rem;
            border: 1px solid;
        }
    </style>
</head>
<body>
<div class="wrapper">