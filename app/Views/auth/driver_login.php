<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iTRAK · Driver Login</title>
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
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            font-family: 'Inter', sans-serif;
            background: var(--surface);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 24px 16px;
        }

        /* Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            justify-content: center;
        }
        .brand-logo {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--blue);
            display: flex; align-items: center; justify-content: center;
        }
        .brand-logo i { color: #fff; font-size: 1rem; }
        .brand-text {}
        .brand-eyebrow {
            font-family: 'DM Mono', monospace;
            font-size: 0.55rem; letter-spacing: 2px;
            text-transform: uppercase; color: var(--ink-muted);
        }
        .brand-title {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.15rem; font-weight: 700; color: var(--ink); letter-spacing: -0.3px;
            line-height: 1.2;
        }
        .brand-title span { color: var(--blue); }

        /* Card */
        .card {
            background: var(--bg-card);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 32px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .card-header { margin-bottom: 24px; }
        .card-header h2 {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 1.3rem; font-weight: 700; color: var(--ink); letter-spacing: -0.3px;
        }
        .card-header p {
            font-size: 0.82rem; color: var(--ink-muted); margin-top: 4px;
        }

        /* Alert */
        .alert {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.82rem;
            color: #B91C1C;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        /* Form */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 0.78rem; font-weight: 600;
            color: var(--ink-soft);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 12px; top: 50%; transform: translateY(-50%);
            color: var(--ink-muted); font-size: 0.85rem;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--ink);
            background: var(--surface);
            outline: none;
            transition: border-color 0.15s;
        }
        .form-control:focus {
            border-color: var(--blue);
            background: #fff;
        }
        .form-control::placeholder { color: var(--ink-muted); }

        /* RFID field mono */
        .form-control.mono {
            font-family: 'DM Mono', monospace;
            letter-spacing: 1px;
        }

        .hint {
            font-size: 0.75rem; color: var(--ink-muted); margin-top: 5px;
        }

        /* Submit */
        .btn-login {
            width: 100%;
            padding: 11px;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-size: 0.95rem; font-weight: 700;
            cursor: pointer;
            transition: opacity 0.15s;
            margin-top: 4px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { opacity: 0.9; }

        /* Footer link */
        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem; color: var(--ink-muted);
        }
        .back-link a {
            color: var(--blue); text-decoration: none; font-weight: 600;
        }
        .back-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-wrap">

    <div class="brand">
        <div class="brand-logo"><i class="fas fa-route"></i></div>
        <div class="brand-text">
            <div class="brand-eyebrow">Terminal System</div>
            <div class="brand-title">i<span>TRAK</span></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Driver Portal</h2>
            <p>Sign in to view the terminal queue</p>
        </div>

        <?php if (session()->getFlashdata('msg')): ?>
        <div class="alert">
            <i class="fas fa-circle-exclamation"></i>
            <?= esc(session()->getFlashdata('msg')) ?>
        </div>
        <?php endif; ?>

        <form action="<?= base_url('driver/loginProcess') ?>" method="POST">
            <?= csrf_field() ?>

            <div class="form-group">
                <label class="form-label">Driver Name</label>
                <div class="input-wrap">
                    <i class="fas fa-user"></i>
                    <input
                        type="text"
                        name="driver_name"
                        class="form-control"
                        placeholder="As registered in the system"
                        value="<?= esc(old('driver_name')) ?>"
                        required
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">RFID Tag ID</label>
                <div class="input-wrap">
                    <i class="fas fa-id-card"></i>
                    <input
                        type="password"
                        name="rfid_tag"
                        class="form-control mono"
                        placeholder="Your RFID card number"
                        required
                        autocomplete="off"
                    >
                </div>
                <div class="hint">Use your physical RFID card number as the password.</div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i>
                Sign In
            </button>
        </form>
    </div>

    <div class="back-link">
        Staff login? <a href="<?= base_url('auth') ?>">Go to Admin Portal</a>
    </div>

</div>

</body>
</html>