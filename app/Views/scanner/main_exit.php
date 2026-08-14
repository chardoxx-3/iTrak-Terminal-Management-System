<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Exit | iTrak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --accent:       #D97706;
            --accent-glow:  rgba(217,119,6,0.20);
            --accent-dim:   rgba(217,119,6,0.08);
            --blue:         #003A8F;
            --ink:          #0A0E1A;
            --ink-soft:     #3A4160;
            --ink-muted:    #7B84A3;
            --surface:      #F4F6FB;
            --white:        #FFFFFF;
            --border:       rgba(0,0,0,0.07);
            --border-md:    rgba(0,0,0,0.10);
            --card-bg:      #F9FAFD;
            --success:      #0D9E6B;
            --success-glow: rgba(13,158,107,0.20);
            --success-dim:  rgba(13,158,107,0.08);
            --error:        #E53E3E;
            --error-glow:   rgba(229,62,62,0.20);
            --error-dim:    rgba(229,62,62,0.08);
            --yellow:       #FFD200;
            --yellow-lt:    #FFF9D6;
        }

        html, body { height: 100%; font-family: 'Inter', sans-serif; color: var(--ink); background: var(--surface); }

        /* ── Top bar ── */
        .top-bar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 32px; height: 56px;
            background: var(--white); border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 12px rgba(0,0,0,0.04);
        }
        .top-bar::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--accent) 0%, #FCD34D 100%);
        }
        .logo-wrap { display: flex; align-items: center; gap: 10px; }
        .logo-icon { width: 36px; height: 36px; background: var(--accent); border-radius: 9px; display: flex; align-items: center; justify-content: center; }
        .logo-icon svg { width: 20px; height: 20px; fill: none; stroke: white; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
        .logo-name { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.35rem; font-weight: 800; color: var(--accent); letter-spacing: -0.5px; }
        .page-label { font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--accent); background: var(--accent-dim); border: 1px solid rgba(217,119,6,0.25); border-radius: 30px; padding: 4px 12px; }
        .top-bar-right { display: flex; align-items: center; gap: 16px; }
        .live-clock { font-size: 0.78rem; font-weight: 600; color: var(--ink-soft); letter-spacing: 1px; font-variant-numeric: tabular-nums; }
        .status-pill { display: flex; align-items: center; gap: 6px; background: rgba(13,158,107,0.09); border: 1px solid rgba(13,158,107,0.22); border-radius: 50px; padding: 5px 12px 5px 8px; font-size: 0.65rem; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; color: var(--success); }
        .status-pill::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: var(--success); animation: blink 2s ease-in-out infinite; }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }

        /* ── Layout ── */
        .page-layout { min-height: 100vh; padding-top: 56px; display: flex; align-items: center; justify-content: center; padding-bottom: 40px; }
        .scanner-stage { width: 100%; max-width: 1100px; padding: 40px 20px; display: flex; flex-direction: column; gap: 24px; animation: fadeUp 0.5s ease both; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }

        /* ── RFID input ── */
        .rfid-input-card {
            background: var(--white); border: 1px solid var(--border); border-radius: 20px;
            padding: 20px 24px; display: flex; align-items: center; justify-content: space-between;
            gap: 16px; flex-wrap: wrap; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        }
        .rfid-label { font-weight: 700; font-size: 0.85rem; color: var(--ink-soft); letter-spacing: 1px; }
        .rfid-label i { margin-right: 8px; color: var(--accent); }
        #rfid_input { flex: 1; padding: 12px 16px; border: 1px solid var(--border-md); border-radius: 40px; font-family: monospace; font-size: 1rem; background: var(--surface); transition: 0.2s; }
        #rfid_input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }

        /* ── Driver card ── */
        .driver-card { display: none; background: var(--white); border: 1px solid var(--border); border-radius: 28px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
        .driver-card-inner { display: flex; flex-direction: row; gap: 0; }
        .driver-left-panel { width: 250px; min-width: 250px; display: flex; flex-direction: column; align-items: center; justify-content: flex-start; padding: 28px 20px; border-right: 1px solid var(--border); background: var(--card-bg); gap: 16px; }
        .driver-right-panel { flex: 1; padding: 24px 28px; display: flex; flex-direction: column; gap: 20px; overflow: hidden; }
        .driver-avatar { width: 110px; height: 110px; background: var(--accent-dim); border: 2px solid rgba(217,119,6,0.25); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: var(--accent); }
        .driver-name-wrap { text-align: center; }
        .driver-name-wrap .label { font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 6px; }
        .driver-name-wrap .name { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.3rem; font-weight: 800; color: var(--ink); letter-spacing: -0.5px; }

        /* Left info stack */
        .left-info-stack { width: 100%; display: flex; flex-direction: column; gap: 14px; border-top: 1px solid var(--border); padding-top: 14px; margin-top: 4px; }
        .left-info-item { display: flex; flex-direction: column; gap: 2px; }
        .left-info-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--ink-muted); }
        .left-info-label i { margin-right: 5px; color: var(--accent); font-size: 0.7rem; }
        .left-info-value { font-size: 1.05rem; font-weight: 800; color: var(--ink); }

        /* Stat grid */
        .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .stat-cell { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 16px 20px; }
        .stat-cell .sc-label { font-size: 0.7rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--ink-muted); margin-bottom: 8px; }
        .stat-cell .sc-value { font-size: 1.3rem; font-weight: 700; color: var(--ink); font-variant-numeric: tabular-nums; }
        .stat-cell.in .sc-value  { font-size: 2rem; font-weight: 800; font-family: 'Bricolage Grotesque', sans-serif; color: var(--success); }
        .stat-cell.out .sc-value { font-size: 2rem; font-weight: 800; font-family: 'Bricolage Grotesque', sans-serif; color: var(--accent); }

        .date-indicator { font-size: 0.72rem; font-weight: 600; color: var(--ink-muted); background: var(--surface); border: 1px solid var(--border); border-radius: 30px; padding: 4px 14px; display: inline-block; align-self: flex-start; letter-spacing: 0.5px; white-space: nowrap; }
        .status-message { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 16px 20px; font-size: 1rem; font-weight: 500; color: var(--ink-soft); text-align: center; }

        /* Fee row */
        .fee-row { display: flex; justify-content: space-between; align-items: center; background: var(--yellow-lt); border: 1px solid rgba(255,210,0,0.4); border-radius: 16px; padding: 16px 24px; }
        .fee-row.hidden { display: none; }
        .fee-label { font-size: 0.85rem; font-weight: 700; letter-spacing: 1px; color: var(--ink-soft); }
        .fee-amount { font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.5rem; font-weight: 800; color: #7A5800; }

        /* Action buttons */
        .action-row { display: flex; gap: 16px; margin-top: 8px; }
        .action-row.hidden { display: none; }
        .btn-action { flex: 1; padding: 16px; border: none; border-radius: 60px; font-family: 'Bricolage Grotesque', sans-serif; font-size: 1.1rem; font-weight: 800; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s; }
        .btn-action:active { transform: scale(0.97); }
        .btn-accept { background: var(--accent); color: #fff; }
        .btn-accept:hover { opacity: 0.88; }
        .btn-reject { background: var(--error); color: #fff; }
        .btn-reject:hover { opacity: 0.88; }

        /* Duplicate card */
        .duplicate-card { display: none; background: var(--white); border: 2px solid var(--error); border-radius: 28px; padding: 48px 40px; text-align: center; box-shadow: 0 8px 30px var(--error-glow); animation: fadeUp 0.3s ease both; }
        .duplicate-card .dup-icon { font-size: 4rem; color: var(--error); margin-bottom: 20px; display: block; }
        .duplicate-card .dup-title { font-family: 'Bricolage Grotesque', sans-serif; font-size: 2rem; font-weight: 800; color: var(--error); margin-bottom: 12px; }
        .duplicate-card .dup-message { font-size: 1.1rem; font-weight: 500; color: var(--ink-soft); line-height: 1.6; }

        /* Toast */
        .result-toast { background: var(--white); border-left: 5px solid var(--success); padding: 14px 20px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); font-weight: 500; display: none; align-items: center; gap: 12px; }
        .result-toast.error { border-left-color: var(--error); }
        .result-toast i { font-size: 1.2rem; }

        .info-bar { display: flex; justify-content: space-between; padding: 0 4px; font-size: 0.7rem; color: var(--ink-muted); }
        .info-bar strong { color: var(--ink-soft); }

        @media (max-width: 560px) {
            .scanner-stage { padding: 20px 16px; }
            .driver-card-inner { flex-direction: column; }
            .driver-left-panel { width: 100%; border-right: none; border-bottom: 1px solid var(--border); }
            .stat-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav class="top-bar">
    <div class="logo-wrap">
        <div class="logo-icon">
            <svg viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </div>
        <span class="logo-name">iTrak</span>
    </div>
    <span class="page-label"><i class="fas fa-door-open" style="margin-right:6px;"></i>Main Exit</span>
    <div class="top-bar-right">
        <span class="live-clock" id="live-clock">--:--:--</span>
        <span class="status-pill">Online</span>
    </div>
</nav>

<div class="page-layout">
    <div class="scanner-stage">

        <div class="rfid-input-card">
            <div class="rfid-label"><i class="fas fa-wifi"></i> RFID TAG</div>
            <form id="scanForm" style="flex:1; display:flex; gap:8px;">
                <input type="text" id="rfid_input" placeholder="Tap or type RFID" autofocus autocomplete="off">
                <button type="submit" style="display:none;">Submit</button>
            </form>
            <div class="status-pill" style="background:transparent; border-color:var(--border);">Tap card</div>
        </div>

        <div id="driver-details" class="driver-card">
            <div class="driver-card-inner">

                <div class="driver-left-panel">
                    <div class="driver-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="driver-name-wrap">
                        <div class="label">Driver</div>
                        <div class="name" id="res-fullname">---</div>
                        <div style="font-size:0.8rem;color:var(--ink-muted);margin-top:4px;" id="res-service">--</div>
                    </div>
                    <div class="left-info-stack">
                        <div class="left-info-item">
                            <span class="left-info-label"><i class="fas fa-hashtag"></i> Plate No.</span>
                            <span class="left-info-value" id="res-plate">--</span>
                        </div>
                        <div class="left-info-item">
                            <span class="left-info-label"><i class="fas fa-id-badge"></i> MMOA No.</span>
                            <span class="left-info-value" id="res-mmoa">--</span>
                        </div>
                        <div class="left-info-item">
                            <span class="left-info-label"><i class="fas fa-wifi"></i> RFID Tag</span>
                            <span class="left-info-value" id="res-rfid" style="font-family:monospace;font-size:0.78rem;">--</span>
                        </div>
                    </div>
                </div>

                <div class="driver-right-panel">
                    <div class="date-indicator" id="res-date">--</div>
                    <div class="stat-grid">
                        <div class="stat-cell in">
                            <div class="sc-label">IN Time</div>
                            <div class="sc-value" id="res-in-time">--:-- --</div>
                        </div>
                        <div class="stat-cell out">
                            <div class="sc-label">OUT Time</div>
                            <div class="sc-value" id="res-out-time">--:-- --</div>
                        </div>
                    </div>

                    <div class="status-message" id="res-message">--</div>

                    <div class="fee-row hidden" id="fee-container">
                        <span class="fee-label"><i class="fas fa-receipt"></i> Fare Charged</span>
                        <span class="fee-amount" id="res-fee">₱0.00</span>
                    </div>

                    <div id="action-buttons" class="action-row hidden">
                        <button id="btn-reject" class="btn-action btn-reject"><i class="fas fa-times"></i> Reject</button>
                        <button id="btn-accept" class="btn-action btn-accept"><i class="fas fa-sign-out-alt"></i> Confirm Exit</button>
                    </div>
                </div>

            </div>
        </div>

        <div id="duplicate-card" class="duplicate-card">
            <i class="fas fa-clock dup-icon"></i>
            <div class="dup-title">Duplicate Tap</div>
            <div class="dup-message">This card was already tapped recently.<br>Please wait <strong>1 minute</strong> before tapping again.</div>
        </div>

        <div id="result-toast" class="result-toast"></div>

        <div class="info-bar">
            <span>Powered by <strong>internix</strong></span>
            <span>&copy; <?= date('Y') ?> <strong>iTrak</strong></span>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function updateClock() {
    const now = new Date();
    document.getElementById('live-clock').textContent = now.toLocaleTimeString('en-GB');
}
updateClock();
setInterval(updateClock, 1000);

let pendingRfid = null;
let driverPreviewData = null;
let rfidCooldown = false;

const rfidInput   = $('#rfid_input');
const driverCard  = $('#driver-details');
const actionRow   = $('#action-buttons');
const feeContainer = $('#fee-container');

$(document).on('click', () => rfidInput.focus());

$('#scanForm').on('submit', function(e) {
    e.preventDefault();
    const rfid = rfidInput.val().trim();
    if (!rfid || pendingRfid || rfidCooldown) return;
    rfidCooldown = true;
    pendingRfid  = rfid;
    rfidInput.val('');

    $('#res-fullname').text('Loading...');
    $('#res-in-time').text('--:--');
    $('#res-out-time').text('--:--');
    $('#res-date').text('--');
    $('#res-service').text('--');
    $('#res-message').text('Fetching driver info...');
    feeContainer.addClass('hidden');
    actionRow.addClass('hidden');
    driverCard.hide();

    $.ajax({
        url: '<?= base_url('rfidScanner/previewTap') ?>',
        method: 'POST',
        data: { rfid_tag: rfid },
        success: function(res) {
            if (res.status === 'found') {
                driverPreviewData = res;

                // Block drivers who are not currently IN
                if (res.next_action !== 'OUT') {
                    showToast('Driver is not currently in the terminal queue.', 'error');
                    setTimeout(() => { rfidCooldown = false; }, 2000);
                    resetAfterError();
                    return;
                }

                $('#res-fullname').text(res.full_name);
                $('#res-date').text(res.date);
                $('#res-service').text(res.service_line);
                $('#res-plate').text(res.plate_number || '--');
                $('#res-mmoa').text(res.mmoa_no || '--');
                $('#res-rfid').text(res.rfid_tag || '--');
                $('#res-in-time').text(res.in_time || '--:--');
                $('#res-out-time').text(res.out_time || '--:--');
                $('#res-message').text('Trip count today: ' + res.trip_count + ' · Next action: EXIT');

                if (res.driver_profile_image) {
                    $('.driver-avatar').html('<img src="' + res.driver_profile_image + '" style="width:100%;height:100%;border-radius:50%;object-fit:cover;display:block;">');
                } else {
                    $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
                }

                actionRow.removeClass('hidden');
                driverCard.fadeIn(200);
                rfidCooldown = false;

            } else if (res.status === 'duplicate') {
                $('#duplicate-card').fadeIn(200);
                setTimeout(() => {
                    $('#duplicate-card').fadeOut(400);
                    rfidInput.val('').focus();
                    pendingRfid   = null;
                    rfidCooldown  = false;
                }, 4000);
            } else {
                showToast('RFID not registered.', 'error');
                setTimeout(() => { rfidCooldown = false; }, 2000);
                resetAfterError();
            }
        },
        error: function() {
            showToast('Connection error. Please retry.', 'error');
            setTimeout(() => { rfidCooldown = false; }, 2000);
            resetAfterError();
        }
    });
});

$('#btn-accept').on('click', function() {
    if (!pendingRfid) return;
    actionRow.addClass('hidden');
    $('#res-message').text('Processing exit...');

    $.ajax({
        url: '<?= base_url('rfidScanner/processMainExit') ?>',
        method: 'POST',
        data: { rfid_tag: pendingRfid },
        success: function(res) {
            if (res.status === 'success') {
                $('#res-in-time').text(res.in_time || '--:--');
                $('#res-out-time').text(res.out_time || '--:--');
                $('#res-message').text(res.status_message);
                if (res.fee > 0) {
                    $('#res-fee').text('₱ ' + res.fee.toFixed(2));
                    feeContainer.removeClass('hidden');
                } else {
                    feeContainer.addClass('hidden');
                }
                showToast('Main exit recorded for ' + res.full_name, 'success');
                setTimeout(resetScanner, 2000);
            } else {
                showToast(res.message || 'Exit failed', 'error');
                resetAfterError();
            }
            pendingRfid = null;
        },
        error: function() {
            showToast('Error processing exit. Please try again.', 'error');
            resetAfterError();
        }
    });
});

$('#btn-reject').on('click', function() {
    if (!pendingRfid) return;
    pendingRfid       = null;
    driverPreviewData = null;
    driverCard.fadeOut(150);
    actionRow.addClass('hidden');
    feeContainer.addClass('hidden');
    $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
    $('#res-fullname').text('---');
    $('#res-message').text('--');
    showToast('Exit rejected by gate officer.', 'error');
    rfidInput.val('').focus();
});

function showToast(msg, type) {
    const toast = $('#result-toast');
    toast.removeClass('error').addClass(type === 'error' ? 'error' : '');
    toast.html('<i class="fas ' + (type === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle') + '"></i> ' + msg);
    toast.fadeIn(200);
    setTimeout(() => toast.fadeOut(500), 3500);
}

function resetAfterError() {
    pendingRfid       = null;
    driverPreviewData = null;
    setTimeout(() => {
        driverCard.fadeOut();
        actionRow.addClass('hidden');
        feeContainer.addClass('hidden');
        $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
        $('#res-fullname').text('---');
        $('#res-message').text('--');
        rfidInput.val('').focus();
    }, 2000);
}

function resetScanner() {
    driverCard.fadeOut();
    actionRow.addClass('hidden');
    feeContainer.addClass('hidden');
    $('.driver-avatar').html('<i class="fas fa-user-circle"></i>');
    $('#res-fullname').text('---');
    $('#res-message').text('--');
    $('#res-in-time').text('--:--');
    $('#res-out-time').text('--:--');
    pendingRfid       = null;
    driverPreviewData = null;
    rfidInput.val('').focus();
}
</script>
</body>
</html>