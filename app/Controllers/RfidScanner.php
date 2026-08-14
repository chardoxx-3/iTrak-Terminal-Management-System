<?php

namespace App\Controllers;

use App\Models\DriverModel;
use App\Models\AttendanceModel;
use App\Models\PaymentModel;
use App\Models\AuthorizedDriverModel;

class RfidScanner extends BaseController
{
public function processTap()
{
    $rfid            = $this->request->getVar('rfid_tag');
    $driverModel     = new DriverModel();
    $attendanceModel = new AttendanceModel();
    $authDriverModel = new AuthorizedDriverModel();

    // 1. Verify Driver via authorized_drivers table
    $authDriver = $authDriverModel->where('rfid_tag', $rfid)->first();
    if (!$authDriver) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Unregistered RFID Card']);
    }
    $driver = $driverModel->find($authDriver['vehicle_id']);
    if (!$driver) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Vehicle record not found.']);
    }

    // 2. 1-Minute Interval Check
    $lastTap = $attendanceModel->where('driver_id', $driver['id'])
                               ->orderBy('timestamp', 'DESC')
                               ->first();

    if ($lastTap && (time() - strtotime($lastTap['timestamp']) < 60)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Duplicate tap. Please wait 1 minute.']);
    }

    // 3. Terminal Gate is ENTRANCE ONLY — reject if driver is already IN
    if ($lastTap && $lastTap['status'] === 'IN') {
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Driver is already marked as IN. Use the exit terminals to record departure.'
        ]);
    }

    // 4. Save attendance as IN
    $attendanceModel->save([
        'driver_id'      => $driver['id'],
        'auth_driver_id' => $authDriver['id'],
        'status'         => 'IN',
        'timestamp'      => date('Y-m-d H:i:s')
    ]);

    // 5. Get trip count today (completed OUTs)
    $today     = date('Y-m-d');
    $tripCount = $attendanceModel->where('driver_id', $driver['id'])
                                 ->where('DATE(timestamp)', $today)
                                 ->where('status', 'OUT')
                                 ->countAllResults();

    return $this->response->setJSON([
        'status'          => 'success',
        'driver'          => $authDriver['driver_name'],
        'surname'         => '',
        'full_name'       => $authDriver['driver_name'],
        'action'          => 'IN',
        'fee'             => 0,
        'timestamp'       => date('h:i A'),
        'date'            => date('F j, Y'),
        'in_time'         => date('h:i A'),
        'out_time'        => '',
        'trip_count_today'=> $tripCount,
        'unit_number'     => $driver['unit_id'] ?? 'N/A',
        'plate_number'    => $driver['plate_number'] ?? 'N/A',
        'service_line'    => $driver['service_line'] ?? 'N/A',
        'status_message'  => 'Welcome aboard! Trip #' . ($tripCount + 1),
        'tap_count_today' => $tripCount + 1
    ]);
}


// ─── Main Exit ──────────────────────────────────────────────────────────────
// Full attendance OUT + ₱20 fee on first exit of the day
public function processMainExit()
{
    $rfid            = $this->request->getVar('rfid_tag');
    $driverModel     = new DriverModel();
    $attendanceModel = new AttendanceModel();
    $paymentModel    = new \App\Models\PaymentModel();
    $authDriverModel = new AuthorizedDriverModel();

    $authDriver = $authDriverModel->where('rfid_tag', $rfid)->first();
    if (!$authDriver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Unregistered RFID Card']);

    $driver = $driverModel->find($authDriver['vehicle_id']);
    if (!$driver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Vehicle record not found.']);

    $lastTap = $attendanceModel->where('driver_id', $driver['id'])
                               ->orderBy('timestamp', 'DESC')->first();

    if ($lastTap && (time() - strtotime($lastTap['timestamp']) < 60))
        return $this->response->setJSON(['status' => 'error', 'message' => 'Duplicate tap. Please wait 1 minute.']);

    if (!$lastTap || $lastTap['status'] !== 'IN')
        return $this->response->setJSON(['status' => 'error', 'message' => 'Driver is not currently marked as IN.']);

    // Charge ₱20 on first OUT of the day
    $today       = date('Y-m-d');
    $feeCharged  = 0;
    $outCountToday = $attendanceModel->where('driver_id', $driver['id'])
                                     ->where('DATE(timestamp)', $today)
                                     ->where('status', 'OUT')
                                     ->countAllResults();
    if ($outCountToday === 0) {
        $paymentModel->save(['driver_id' => $driver['id'], 'amount' => 20.00, 'date' => $today]);
        $feeCharged = 20.00;
    }

    $attendanceModel->save([
        'driver_id'      => $driver['id'],
        'auth_driver_id' => $authDriver['id'],
        'status'         => 'OUT',
        'timestamp'      => date('Y-m-d H:i:s')
    ]);

    $tripCount = $attendanceModel->where('driver_id', $driver['id'])
                                 ->where('DATE(timestamp)', $today)
                                 ->where('status', 'OUT')
                                 ->countAllResults();

    $lastIn = $attendanceModel->where('driver_id', $driver['id'])
                              ->where('DATE(timestamp)', $today)
                              ->where('status', 'IN')
                              ->orderBy('timestamp', 'DESC')->first();

    return $this->response->setJSON([
        'status'          => 'success',
        'action'          => 'OUT',
        'full_name'       => $authDriver['driver_name'],
        'fee'             => $feeCharged,
        'in_time'         => $lastIn ? date('h:i A', strtotime($lastIn['timestamp'])) : '--',
        'out_time'        => date('h:i A'),
        'trip_count_today'=> $tripCount,
        'status_message'  => $feeCharged > 0
            ? 'Trip #' . $tripCount . ' completed. Fare: ₱20.00'
            : 'Trip #' . $tripCount . ' completed. No fare charged (already paid today).',
        'plate_number'    => $driver['plate_number'] ?? 'N/A',
        'service_line'    => $driver['service_line'] ?? 'N/A',
    ]);
}

// ─── Terminal Exit Only ──────────────────────────────────────────────────────
// Driver physically leaves premises but STAYS in the queue. No attendance OUT recorded.
public function processTerminalExit()
{
    $rfid            = $this->request->getVar('rfid_tag');
    $authDriverModel = new AuthorizedDriverModel();
    $driverModel     = new DriverModel();
    $attendanceModel = new AttendanceModel();

    $authDriver = $authDriverModel->where('rfid_tag', $rfid)->first();
    if (!$authDriver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Unregistered RFID Card']);

    $driver = $driverModel->find($authDriver['vehicle_id']);
    if (!$driver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Vehicle record not found.']);

    $lastTap = $attendanceModel->where('driver_id', $driver['id'])
                               ->orderBy('timestamp', 'DESC')->first();

    if ($lastTap && (time() - strtotime($lastTap['timestamp']) < 60))
        return $this->response->setJSON(['status' => 'error', 'message' => 'Duplicate tap. Please wait 1 minute.']);

    if (!$lastTap || $lastTap['status'] !== 'IN')
        return $this->response->setJSON(['status' => 'error', 'message' => 'Driver is not currently in the terminal queue.']);

    // No attendance record written — queue position is preserved
    return $this->response->setJSON([
        'status'         => 'success',
        'action'         => 'TERMINAL_EXIT',
        'full_name'      => $authDriver['driver_name'],
        'status_message' => 'Driver has exited the terminal premises. Queue position retained.',
        'plate_number'   => $driver['plate_number'] ?? 'N/A',
        'service_line'   => $driver['service_line'] ?? 'N/A',
    ]);
}

// ─── Queue Exit ──────────────────────────────────────────────────────────────
// Removes driver from the queue by writing an OUT record.
// No fee charged. Not for compliance/attendance tracking.
public function processQueueExit()
{
    $rfid            = $this->request->getVar('rfid_tag');
    $authDriverModel = new AuthorizedDriverModel();
    $driverModel     = new DriverModel();
    $attendanceModel = new AttendanceModel();

    $authDriver = $authDriverModel->where('rfid_tag', $rfid)->first();
    if (!$authDriver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Unregistered RFID Card']);

    $driver = $driverModel->find($authDriver['vehicle_id']);
    if (!$driver)
        return $this->response->setJSON(['status' => 'error', 'message' => 'Vehicle record not found.']);

    $lastTap = $attendanceModel->where('driver_id', $driver['id'])
                               ->orderBy('timestamp', 'DESC')->first();

    if ($lastTap && (time() - strtotime($lastTap['timestamp']) < 60))
        return $this->response->setJSON(['status' => 'error', 'message' => 'Duplicate tap. Please wait 1 minute.']);

    if (!$lastTap || $lastTap['status'] !== 'IN')
        return $this->response->setJSON(['status' => 'error', 'message' => 'Driver is not currently in the queue.']);

    // Write OUT to remove from queue — no fee
    $attendanceModel->save([
        'driver_id'      => $driver['id'],
        'auth_driver_id' => $authDriver['id'],
        'status'         => 'OUT',
        'timestamp'      => date('Y-m-d H:i:s')
    ]);

    return $this->response->setJSON([
        'status'         => 'success',
        'action'         => 'QUEUE_EXIT',
        'full_name'      => $authDriver['driver_name'],
        'status_message' => 'Driver has been removed from the queue.',
        'plate_number'   => $driver['plate_number'] ?? 'N/A',
        'service_line'   => $driver['service_line'] ?? 'N/A',
    ]);
}

    public function index()
    {
        return view('scanner/terminal_gate');
        
    }

public function mainExit()      { return view('scanner/main_exit'); }
public function terminalExit()  { return view('scanner/terminal_exit'); }
public function queueExit()     { return view('scanner/queue_exit'); }

// Add this method to RfidScanner.php
private function getTodayTapInfo($driverId, $attendanceModel)
{
    $today = date('Y-m-d');
    $taps = $attendanceModel->where('driver_id', $driverId)
                            ->where('DATE(timestamp)', $today)
                            ->orderBy('timestamp', 'ASC')
                            ->findAll();
    
    $inCount = 0;
    $outCount = 0;
    foreach($taps as $tap) {
        if($tap['status'] == 'IN') $inCount++;
        else $outCount++;
    }
    
    return [
        'total_taps' => count($taps),
        'in_count' => $inCount,
        'out_count' => $outCount,
        'next_action' => (count($taps) % 2 == 0) ? 'IN' : 'OUT'
    ];
}

public function previewTap()
{
// NEW
$rfid = $this->request->getPost('rfid_tag');
$driverModel     = new DriverModel();
$attendanceModel = new AttendanceModel();
$authDriverModel = new AuthorizedDriverModel();

// Look up RFID in authorized_drivers
$tappingDriver = $authDriverModel->where('rfid_tag', $rfid)->first();
if (!$tappingDriver) {
    return $this->response->setJSON([
        'status'  => 'not_found',
        'message' => 'RFID tag not registered.'
    ]);
}
$driver = $driverModel->find($tappingDriver['vehicle_id']);
if (!$driver) {
    return $this->response->setJSON([
        'status'  => 'not_found',
        'message' => 'Vehicle record not found.'
    ]);
}

// --- Get all authorized drivers for this vehicle ---
$authorized = $authDriverModel->getByVehicleId($driver['id']);

// NEW — exclude the driver who just tapped
$authList = [];
foreach ($authorized as $auth) {
    if ($auth['rfid_tag'] === $rfid) continue; // skip the tapping driver
    $authList[] = [
        'name'          => $auth['driver_name'],
        'address'       => $auth['driver_address'],
        'license_no'    => $auth['license_no'],
        'license_expiry'=> $auth['license_expiry'],
        'profile_image' => $auth['profile_image'] ? base_url('uploads/profile_images/'.$auth['profile_image']) : null,
        'is_primary'    => (bool)$auth['is_primary']
    ];
}

// --- Existing logic for last tap, next action, etc. ---
    $lastTap = $attendanceModel
        ->where('driver_id', $driver['id'])
        ->orderBy('id', 'DESC')
        ->first();

    // Duplicate tap check — return early before building driver card data
    if ($lastTap && (time() - strtotime($lastTap['timestamp']) < 60)) {
        return $this->response->setJSON([
            'status'  => 'duplicate',
            'message' => 'Duplicate tap. Please wait 1 minute.'
        ]);
    }

    $today = date('Y-m-d');
    $nextAction = ($lastTap && $lastTap['status'] === 'IN') ? 'OUT' : 'IN';
    $tripCount = $attendanceModel
        ->where('driver_id', $driver['id'])
        ->where('DATE(timestamp)', $today)
        ->where('status', 'OUT')
        ->countAllResults();

    $lastIn = $attendanceModel
        ->where('driver_id', $driver['id'])
        ->where('DATE(timestamp)', $today)
        ->where('status', 'IN')
        ->orderBy('timestamp', 'DESC')
        ->first();

    return $this->response->setJSON([
        'status'       => 'found',
        'driver_id'    => $driver['id'],
        // NEW — show the name of whoever tapped
'full_name'    => $tappingDriver['driver_name'],
        'service_line' => $driver['service_line'] ?? 'N/A',
        'plate_number' => $driver['plate_number'] ?? 'N/A',
        'mmoa_no'      => $driver['mmoa_no'] ?? null,
'rfid_tag'     => $tappingDriver['rfid_tag'] ?? null,
        'date'         => date('F j, Y'),
        'next_action'  => $nextAction,
        'trip_count'   => $tripCount,
'in_time'      => $nextAction === 'IN'
                    ? date('h:i A')                                              // projected IN = now
                    : ($lastIn ? date('h:i A', strtotime($lastIn['timestamp'])) : null), // paired IN for this trip
'out_time'     => $nextAction === 'OUT'
                    ? date('h:i A')                                              // projected OUT = now
                    : null,
// NEW
'driver_profile_image' => $tappingDriver['profile_image'] ? base_url('uploads/profile_images/'.$tappingDriver['profile_image']) : null,
        'authorized_drivers'   => $authList
    ]);
}
}