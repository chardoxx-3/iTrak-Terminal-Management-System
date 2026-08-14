<?php

namespace App\Controllers;

use App\Models\DriverModel;
use App\Models\UnitModel;
use App\Models\AttendanceModel;
use App\Models\PaymentModel;
use App\Models\AuthorizedDriverModel;

class Admin extends BaseController
{
public function index()
{
    $attendanceModel = new AttendanceModel();
    $driverModel     = new DriverModel();
    $db              = \Config\Database::connect();

    // ── Real-time counts ──────────────────────────────────────────
    // NOTE: West/East replaced by service_line (R-1/R-2/R-3). 
    // Keeping getLiveCountBySide in case other views use it.

    // ── Fleet Overview ────────────────────────────────────────────
    $data['total_drivers']    = $driverModel->countAll();
    $data['active_drivers']   = $driverModel->where('status', 'ACTIVE')->countAllResults();
    $data['inactive_drivers'] = $driverModel->where('status !=', 'ACTIVE')->countAllResults();

    // ── Date helpers (used throughout) ───────────────────────────
    $today = date('Y-m-d');

    // ── Route-Based Stats (R-1, R-2, R-3) ────────────────────────
    // Using LIKE so it matches both "R-1" and "R-1 Poblacion" style values
    $routes = [
        'r1' => 'R-1',
        'r2' => 'R-2',
        'r3' => 'R-3',
    ];

    foreach ($routes as $key => $line) {
        // Total drivers assigned to this route
        $data[$key . '_total_drivers'] = $db->table('drivers')
            ->like('service_line', $line, 'after')   // matches "R-1", "R-1 Poblacion", etc.
            ->countAllResults();

        // Active drivers on this route
        $data[$key . '_active'] = $db->table('drivers')
            ->like('service_line', $line, 'after')
            ->where('status', 'ACTIVE')
            ->countAllResults();

        // Inactive drivers on this route
        $data[$key . '_inactive'] = $db->table('drivers')
            ->like('service_line', $line, 'after')
            ->where('status !=', 'ACTIVE')
            ->countAllResults();
    }

    // Inside Terminal counts per route (R-2 and R-3 only; R-1 Poblacion excluded per requirements)
    // "Inside Terminal" = drivers whose LATEST tap today is 'IN' (scoped to today only)
    foreach (['r2', 'r3'] as $key) {
        $line = $routes[$key];
        $data[$key . '_inside'] = $db->query("
            SELECT COUNT(*) as cnt
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            WHERE d.service_line LIKE ?
              AND DATE(a.timestamp) = ?
              AND a.id IN (
                  SELECT MAX(id) FROM attendance
                  WHERE DATE(timestamp) = ?
                  GROUP BY driver_id
              )
              AND a.status = 'IN'
        ", [$line . '%', $today, $today])->getRow()->cnt ?? 0;

        // Unique drivers who tapped IN at least once today (1 count per driver regardless of repeats)
        $data[$key . '_tapped_in'] = $db->query("
            SELECT COUNT(DISTINCT a.driver_id) as cnt
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            WHERE d.service_line LIKE ?
              AND DATE(a.timestamp) = ?
              AND a.status = 'IN'
        ", [$line . '%', $today])->getRow()->cnt ?? 0;

        // Unique drivers who tapped OUT at least once today (1 count per driver regardless of repeats)
        $data[$key . '_tapped_out'] = $db->query("
            SELECT COUNT(DISTINCT a.driver_id) as cnt
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            WHERE d.service_line LIKE ?
              AND DATE(a.timestamp) = ?
              AND a.status = 'OUT'
        ", [$line . '%', $today])->getRow()->cnt ?? 0;
    }

    // ── Today's Metrics ───────────────────────────────────────────
    $data['today_taps'] = $db->table('attendance')
        ->where('DATE(timestamp)', $today)
        ->countAllResults();

    $data['today_unique_drivers'] = $db->table('attendance')
        ->select('driver_id')
        ->where('DATE(timestamp)', $today)
        ->groupBy('driver_id')
        ->countAllResults();

    // Drivers currently OUT (on the road)
    $data['total_outside'] = $db->table('attendance a')
        ->where('a.id IN (SELECT MAX(id) FROM attendance GROUP BY driver_id)')
        ->where('a.status', 'OUT')
        ->countAllResults();

    // ── Today's Cycle Counts — Top 5 per route (R-2 and R-3 only) ──
    foreach (['R-2', 'R-3'] as $routeLine) {
        $key = strtolower(str_replace('-', '', $routeLine)) . '_top_drivers'; // r2_top_drivers, r3_top_drivers
        $data[$key] = $db->table('drivers d')
            ->select('CONCAT(d.surname, ", ", d.name) as driver_name,
                      u.unit_number,
                      d.service_line,
                      COUNT(CASE WHEN a.status = "OUT" AND DATE(a.timestamp) = "' . $today . '" THEN a.id END) as cycles')
            ->join('units u', 'u.id = d.unit_id', 'left')
            ->join('attendance a', 'a.driver_id = d.id AND DATE(a.timestamp) = "' . $today . '"', 'left')
            ->like('d.service_line', $routeLine, 'after')
            ->groupBy('d.id')
            ->orderBy('cycles', 'DESC')
            ->limit(5)
            ->get()->getResultArray();
    }

    // Keep combined for any other views that might use it
    $data['top_drivers_today'] = $db->table('drivers d')
        ->select('CONCAT(d.surname, ", ", d.name) as driver_name,
                  u.unit_number,
                  COUNT(CASE WHEN a.status = "OUT" AND DATE(a.timestamp) = "' . $today . '" THEN a.id END) as cycles')
        ->join('units u', 'u.id = d.unit_id', 'left')
        ->join('attendance a', 'a.driver_id = d.id AND DATE(a.timestamp) = "' . $today . '"', 'left')
        ->groupBy('d.id')
        ->orderBy('cycles', 'DESC')
        ->limit(5)
        ->get()->getResultArray();

    // ── Last 10 RFID Taps (UPDATED: Added mmoa_no) ─────────────────────────
    $data['recent_taps'] = $db->table('attendance a')
        ->select('CONCAT(d.surname, ", ", d.name) as driver_name, d.mmoa_no, u.unit_number, a.status, a.timestamp')
        ->join('drivers d', 'd.id = a.driver_id', 'left')
        ->join('units u', 'u.id = d.unit_id', 'left')
        ->orderBy('a.timestamp', 'DESC')
        ->limit(10)
        ->get()->getResultArray();

    // ── 7-Day Trend: count unique drivers per day (not raw taps) ───
    $data['attendance_trends'] = $db->query("
        SELECT DATE(timestamp) as date, COUNT(DISTINCT driver_id) as total_taps
        FROM attendance
        GROUP BY DATE(timestamp)
        ORDER BY date DESC
        LIMIT 7
    ")->getResultArray();

    // ── Hourly distribution today — R-2 and R-3 separately (R-1 excluded) ─
    // Count unique drivers per hour per status: 1 IN + 1 OUT max per driver per hour
    $data['hourly_today_r2'] = $db->query("
        SELECT HOUR(a.timestamp) as hour, COUNT(DISTINCT CONCAT(a.driver_id, '-', a.status)) as count
        FROM attendance a
        JOIN drivers d ON d.id = a.driver_id
        WHERE DATE(a.timestamp) = ?
          AND d.service_line LIKE 'R-2%'
        GROUP BY HOUR(a.timestamp)
        ORDER BY hour ASC
    ", [$today])->getResultArray();

    $data['hourly_today_r3'] = $db->query("
        SELECT HOUR(a.timestamp) as hour, COUNT(DISTINCT CONCAT(a.driver_id, '-', a.status)) as count
        FROM attendance a
        JOIN drivers d ON d.id = a.driver_id
        WHERE DATE(a.timestamp) = ?
          AND d.service_line LIKE 'R-3%'
        GROUP BY HOUR(a.timestamp)
        ORDER BY hour ASC
    ", [$today])->getResultArray();

    // Keep combined for backward compat
    $data['hourly_today'] = $db->table('attendance')
        ->select('HOUR(timestamp) as hour, COUNT(id) as count')
        ->where('DATE(timestamp)', $today)
        ->groupBy('HOUR(timestamp)')
        ->orderBy('hour', 'ASC')
        ->get()->getResultArray();

    // ── Compliance today (drivers with >= 4 OUT cycles) ───────────
    $compliantQuery = $db->table('attendance a')
        ->select('a.driver_id, COUNT(a.id) as out_count')
        ->where('a.status', 'OUT')
        ->where('DATE(a.timestamp)', $today)
        ->groupBy('a.driver_id')
        ->having('out_count >=', 4)
        ->get()->getResultArray();
    $data['compliant_today'] = count($compliantQuery);

    $data['non_compliant_today'] = max(0, $data['today_unique_drivers'] - $data['compliant_today']);

    // ── Yesterday comparison ──────────────────────────────────────
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    $data['yesterday_taps'] = $db->table('attendance')
        ->where('DATE(timestamp)', $yesterday)
        ->countAllResults();

    $data['tap_change_pct'] = $data['yesterday_taps'] > 0
        ? round((($data['today_taps'] - $data['yesterday_taps']) / $data['yesterday_taps']) * 100, 1)
        : 0;

    return view('admin/dashboard', $data);
}

public function manageDrivers()
{
    $driverModel = new DriverModel();
    $db = \Config\Database::connect();

    $perPage = $this->request->getGet('perPage');
    $page = $this->request->getGet('page') ?? 1;

    if ($perPage === null) {
        $perPage = session()->get('driver_per_page') ?? 10;
    }

    if ($perPage !== null && $perPage !== 'all') {
        session()->set('driver_per_page', $perPage);
    }

    $total = $db->table('drivers')
        ->select('drivers.id, units.unit_number as unit_no, units.side') // explicit
        ->join('units', 'units.id = drivers.unit_id', 'left')
        ->countAllResults();

    if ($perPage === 'all') {
        $drivers = $db->table('drivers')
            ->select('drivers.*, drivers.id as driver_id, units.unit_number as unit_no, units.side') // ← alias id
            ->join('units', 'units.id = drivers.unit_id', 'left')
            ->orderBy('drivers.surname', 'ASC')
            ->get()->getResultArray();
        $data['pager'] = null;
        $data['currentPerPage'] = 'all';
        $data['total'] = $total;
    } else {
        $perPage = (int)$perPage;
        $offset = ($page - 1) * $perPage;

        $drivers = $db->table('drivers')
            ->select('drivers.*, drivers.id as driver_id, units.unit_number as unit_no, units.side') // ← alias id
            ->join('units', 'units.id = drivers.unit_id', 'left')
            ->orderBy('drivers.surname', 'ASC')
            ->limit($perPage, $offset)
            ->get()->getResultArray();

        $data['pager'] = (object)[
            'currentPage' => $page,
            'perPage'     => $perPage,
            'total'       => $total,
            'lastPage'    => ceil($total / $perPage)
        ];
        $data['currentPerPage'] = $perPage;
        $data['total'] = $total;
    }

foreach ($drivers as &$driver) {
    $driver['authorized_drivers'] = $db->table('authorized_drivers')
        ->where('vehicle_id', (int)$driver['id'])
        ->orderBy('id', 'ASC')
        ->get()
        ->getResultArray();
}

    $data['drivers'] = $drivers;
    $data['perPageOptions'] = [10, 20, 50, 100, 500, 'all'];
    
    return view('admin/driver_management', $data);
}

public function getAuthorizedDriversList($vehicleId)
{
    $authDriverModel = new AuthorizedDriverModel();
    $drivers = $authDriverModel->getByVehicleId($vehicleId);
    
    // Debug: log the count and IDs
    log_message('debug', "getAuthorizedDriversList: vehicleId=$vehicleId, count=" . count($drivers));
    
    $html = '';
    if (empty($drivers)) {
        $html = '<div class="text-muted text-center py-2">No authorized drivers found</div>';
    } else {
        $html = '<div class="auth-drivers-list">';
$html .= '<table class="auth-drivers-table">';
        $html .= '<thead><tr>';
        $html .= '<th>Photo</th>';
        $html .= '<th>Driver Name</th>';
        $html .= '<th>Address</th>';
        $html .= '<th>License No.</th>';
        $html .= '<th>License Expiry</th>';
        $html .= '<th>RFID Tag ID</th>';
        $html .= '</tr></thead>';
        $html .= '<tbody>';
        foreach ($drivers as $driver) {
            $profileImageUrl = base_url('uploads/profile_images/' . $driver['profile_image']);
            $hasImage = !empty($driver['profile_image']) && file_exists(FCPATH . 'uploads/profile_images/' . $driver['profile_image']);

            $html .= '<tr>';

            // Photo
            $html .= '<td>';
            if ($hasImage) {
                $html .= '<img src="' . $profileImageUrl . '" alt="' . esc($driver['driver_name']) . '" class="auth-tbl-img">';
            } else {
                $initials = strtoupper(substr($driver['driver_name'], 0, 2));
                $html .= '<div class="auth-tbl-initials">' . $initials . '</div>';
            }
            $html .= '</td>';

            // Driver Name
            $html .= '<td class="auth-tbl-name">' . esc($driver['driver_name']) . '</td>';

            // Address
            $html .= '<td class="auth-tbl-addr">' . esc($driver['driver_address'] ?? '—') . '</td>';

            // License No.
            $html .= '<td class="auth-tbl-mono">' . esc($driver['license_no'] ?? '—') . '</td>';

            // License Expiry
            $expiry = $driver['license_expiry'] ?? '';
            $html .= '<td class="auth-tbl-mono">' . ($expiry ? esc(date('M d, Y', strtotime($expiry))) : '—') . '</td>';

            // RFID Tag ID
            $rfid = $driver['rfid_tag'] ?? '';
            if ($rfid) {
                $html .= '<td><span class="auth-tbl-rfid">' . esc($rfid) . '</span></td>';
            } else {
                $html .= '<td><span class="auth-tbl-rfid auth-tbl-rfid-none">Unassigned</span></td>';
            }

            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        $html .= '</div>';
    }
    
    return $this->response->setJSON(['success' => true, 'html' => $html, 'count' => count($drivers)]);
}

public function saveDriver()
{
    $model = new DriverModel();

    $rules = [
        'surname' => 'required',
        'name'    => 'required',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

// Handle main driver profile image
$profileImage = null;
$imageFile = $this->request->getFile('profile_image');
if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
    log_message('debug', 'Main profile image received: ' . $imageFile->getName());
    $profileImage = $this->uploadProfileImage($imageFile, null, 'drivers');
}

    $driversList = $this->request->getPost('drivers_list');
    
    // Base vehicle/owner data (from form, not from drivers_list)
    $vehicleData = [
        'surname'      => $this->request->getPost('surname'),
        'name'         => $this->request->getPost('name'),
        'address'      => $this->request->getPost('address'),
        'unit_id'      => $this->request->getPost('unit_id') ?: null,
        'make'         => $this->request->getPost('make'),
        'motor_no'     => $this->request->getPost('motor_no'),
        'chassis_no'   => $this->request->getPost('chassis_no'),
        'plate_number' => $this->request->getPost('plate_number'),
        'case_no'      => $this->request->getPost('case_no'),
        'color'        => $this->request->getPost('color'),
        'service_line' => $this->request->getPost('service_line'),
        'expires'      => $this->request->getPost('expires'),
        'year'         => $this->request->getPost('year'),
        'status'       => $this->request->getPost('status') ?? 'ACTIVE',
        'mmoa_no'      => $this->request->getPost('mmoa_no'),
        'contact_no'   => $this->request->getPost('contact_no'),
        'assign_to'    => $this->request->getPost('assign_to'),
        'record_date'  => $this->request->getPost('record_date'),
        'profile_image' => $profileImage,
        // REMOVED driver fields from here
    ];

    $model->save($vehicleData);
    $vehicleId = $model->getInsertID();

$authDriverModel = new AuthorizedDriverModel();

if (!empty($driversList) && is_array($driversList)) {
    // Get all uploaded files
    $allFiles = $this->request->getFiles();
    
    foreach ($driversList as $i => $driver) {
        if (empty($driver['driver_name'])) continue;
        
        // Handle per-driver profile image
        $authImage = null;
        
        // Look for file in the uploaded files array
        if (isset($allFiles['drivers_list']['name'][$i]['profile_image']) && 
            $allFiles['drivers_list']['name'][$i]['profile_image']) {
            
            // Reconstruct the file object
            $uploadedFile = $this->request->getFile('drivers_list.' . $i . '.profile_image');
            
            if ($uploadedFile && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
                log_message('debug', 'Authorized driver ' . $i . ' image: ' . $uploadedFile->getName());
                $authImage = $this->uploadProfileImage($uploadedFile, null, 'authorized');
            }
        }

        $authDriverModel->insert([
            'vehicle_id'      => $vehicleId,
            'driver_name'     => $driver['driver_name'],
            'driver_address'  => $driver['driver_address'] ?? null,
            'license_no'      => $driver['license_no'] ?? null,
            'license_expiry'  => !empty($driver['license_expiry']) ? $driver['license_expiry'] : null,
            'profile_image'   => $authImage,
            'rfid_tag'        => !empty($driver['rfid_tag']) ? trim($driver['rfid_tag']) : null,
            'is_primary'      => ($i == 0) ? 1 : 0,
        ]);
    }
}

    return redirect()->to('/admin/manageDrivers')->with('msg', 'Driver and authorized drivers added successfully');
}

    public function addDriver()
    {
        $unitModel = new UnitModel();
        $data['units'] = $unitModel->findAll();
        return view('admin/driver_add', $data);
    }

public function editDriver($id)
{
    $model = new DriverModel();
    $db = \Config\Database::connect();
    
    // Get driver data WITHOUT driver fields from drivers table
    $data['driver'] = $db->table('drivers')
        ->select('drivers.*, drivers.id as driver_id, units.unit_number as unit_no, units.side')
        ->join('units', 'units.id = drivers.unit_id', 'left')
        ->where('drivers.id', $id)
        ->get()->getRowArray();

    if (!$data['driver']) {
        return redirect()->to('/admin/manageDrivers')->with('error', 'Driver not found');
    }

    $unitModel = new UnitModel();
    $data['units'] = $unitModel->findAll();

    // Load ALL authorized drivers (including primary)
    $authModel = new AuthorizedDriverModel();
    $data['authorized_drivers'] = $authModel->where('vehicle_id', $id)->orderBy('id', 'ASC')->findAll();
    
    $driver = $data['driver'];
    
    return view('admin/driver_edit', [
        'driver' => $driver, 
        'units' => $data['units'], 
        'authorized_drivers' => $data['authorized_drivers']
    ]);
}

public function updateDriver($id)
{
    $model = new DriverModel();
    $existingDriver = $model->find($id);
    if (!$existingDriver) {
        return redirect()->to('/admin/manageDrivers')->with('error', 'Driver not found');
    }

    $rules = [
        'surname' => 'required',
        'name'    => 'required',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $driversList = $this->request->getPost('drivers_list');
    
    if (empty($driversList) || !is_array($driversList)) {
        $driversList = [];
    }

// Handle image upload
$profileImage = $existingDriver['profile_image'] ?? null;
$imageFile = $this->request->getFile('profile_image');

if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
    $uploaded = $this->uploadProfileImage($imageFile, $existingDriver['profile_image'] ?? null, 'drivers');
    if ($uploaded) {
        $profileImage = $uploaded;
    }
} elseif ($this->request->getPost('delete_profile_image') == '1') {
    if (!empty($existingDriver['profile_image'])) {
        $oldImagePath = FCPATH . 'uploads/profile_images/' . $existingDriver['profile_image'];
        if (file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }
    }
    $profileImage = null;
}

    // Prepare vehicle data (NO driver fields)
    $vehicleData = [
        'surname'      => $this->request->getPost('surname'),
        'name'         => $this->request->getPost('name'),
        'address'      => $this->request->getPost('address'),
        'unit_id'      => $this->request->getPost('unit_id') ?: null,
        'make'         => $this->request->getPost('make'),
        'motor_no'     => $this->request->getPost('motor_no'),
        'chassis_no'   => $this->request->getPost('chassis_no'),
        'plate_number' => $this->request->getPost('plate_number'),
        'case_no'      => $this->request->getPost('case_no'),
        'color'        => $this->request->getPost('color'),
        'service_line' => $this->request->getPost('service_line'),
        'expires'      => $this->request->getPost('expires'),
        'year'         => $this->request->getPost('year'),
        'status'       => $this->request->getPost('status') ?? 'ACTIVE',
        'mmoa_no'      => $this->request->getPost('mmoa_no'),
        'contact_no'   => $this->request->getPost('contact_no'),
        'assign_to'    => $this->request->getPost('assign_to'),
        'record_date'  => $this->request->getPost('record_date'),
        'profile_image' => $profileImage,
        // REMOVED driver fields
    ];

    $model->update($id, $vehicleData);

    // Sync ALL drivers with authorized_drivers table
    $authDriverModel = new AuthorizedDriverModel();
    $existingAuthDrivers = $authDriverModel->where('vehicle_id', $id)->orderBy('id', 'ASC')->findAll();
    $existingIds = array_column($existingAuthDrivers, 'id');

    $submittedIds = [];
    $toInsert = [];
foreach ($driversList as $i => $driver) {
    if (empty($driver['driver_name'])) continue;

    // Handle per-driver profile image
    $authImage = null;
    
    // Get file using dot notation
    $uploadedFile = $this->request->getFile('drivers_list.' . $i . '.profile_image');
    
    if ($uploadedFile && $uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
        $oldAuthImage = null;
        if (!empty($driver['id'])) {
            $existing = $authDriverModel->find($driver['id']);
            $oldAuthImage = $existing['profile_image'] ?? null;
        }
        log_message('debug', 'Updating authorized driver ' . $i . ' image: ' . $uploadedFile->getName());
        $authImage = $this->uploadProfileImage($uploadedFile, $oldAuthImage, 'authorized');
    }

    if (!empty($driver['id']) && in_array($driver['id'], $existingIds)) {
        // Update existing
        $updateData = [
            'driver_name'    => $driver['driver_name'],
            'driver_address' => $driver['driver_address'] ?? null,
            'license_no'     => $driver['license_no'] ?? null,
            'license_expiry' => !empty($driver['license_expiry']) ? $driver['license_expiry'] : null,
            'rfid_tag'       => !empty($driver['rfid_tag']) ? trim($driver['rfid_tag']) : null,
            'is_primary'     => ($i == 0) ? 1 : 0,
        ];
        if ($authImage !== null) {
            $updateData['profile_image'] = $authImage;
        }
        $authDriverModel->update($driver['id'], $updateData);
        $submittedIds[] = $driver['id'];
    } else {
        // New record
        $toInsert[] = [
            'vehicle_id'      => $id,
            'driver_name'     => $driver['driver_name'],
            'driver_address'  => $driver['driver_address'] ?? null,
            'license_no'      => $driver['license_no'] ?? null,
            'license_expiry'  => !empty($driver['license_expiry']) ? $driver['license_expiry'] : null,
            'profile_image'   => $authImage,
            'rfid_tag'        => !empty($driver['rfid_tag']) ? trim($driver['rfid_tag']) : null,
            'is_primary'      => ($i == 0) ? 1 : 0,
        ];
    }
}

    if (!empty($toInsert)) {
        $authDriverModel->insertBatch($toInsert);
    }

    // Delete removed ones
    $toDelete = array_diff($existingIds, $submittedIds);
    if (!empty($toDelete)) {
        $authDriverModel->whereIn('id', $toDelete)->delete();
    }

    return redirect()->to('/admin/manageDrivers')->with('msg', 'Driver and authorized drivers updated successfully');
}

public function getAuthorizedDrivers($vehicleId)
{
    $authModel = new AuthorizedDriverModel();
    return $authModel->getByVehicleId($vehicleId);
}

    public function deleteDriver($id)
    {
        $model = new DriverModel();
        $model->delete($id);
        return redirect()->to('/admin/manageDrivers')->with('msg', 'Driver deleted successfully');
    }

    public function deleteAllDrivers()
    {
        $driverModel = new DriverModel();
        $db = \Config\Database::connect();
        if (!$this->request->is('post')) {
            return redirect()->to('/admin/manageDrivers')->with('error', 'Invalid request method.');
        }
        $totalDrivers = $driverModel->countAll();
        if ($totalDrivers === 0) {
            return redirect()->to('/admin/manageDrivers')->with('error', 'No drivers to delete.');
        }
        try {
            $db->transStart();
            $db->table('attendance')->where('driver_id IS NOT NULL')->delete();
            $deleted = $driverModel->where('id >', 0)->delete();
            $db->transComplete();
            if ($db->transStatus() === false || !$deleted) {
                throw new \Exception('Transaction failed');
            }
            $db->query("ALTER TABLE drivers AUTO_INCREMENT = 1");
            return redirect()->to('/admin/manageDrivers')->with('msg', "All $totalDrivers drivers and their attendance records have been deleted successfully.");
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/admin/manageDrivers')->with('error', 'Failed to delete drivers. Error: ' . $e->getMessage());
        }
    }

    /**
 * RFID Activity Log - View filtered tap records
 */
public function rfidActivity()
{
    $db = \Config\Database::connect();
    
    // Get filter parameters
    $start_date = $this->request->getGet('start_date') ?? date('Y-m-d');
    $end_date = $this->request->getGet('end_date') ?? date('Y-m-d');
    $route_filter = $this->request->getGet('route') ?? '';
    $status_filter = $this->request->getGet('status') ?? '';
    $per_page = (int)($this->request->getGet('per_page') ?? 20);
    
    // Validate dates
    if (!strtotime($start_date)) $start_date = date('Y-m-d');
    if (!strtotime($end_date)) $end_date = date('Y-m-d');
    
    // Ensure end date is not before start date
    if ($end_date < $start_date) {
        $end_date = $start_date;
    }
    
    // Base query
$builder = $db->table('attendance a')
    ->select('a.*,
              CONCAT(d.surname, ", ", d.name) as driver_name,
              d.service_line,
              d.mmoa_no,
              u.unit_number,
              ad.driver_name   as tapper_name,
              ad.driver_address as tapper_address,
              ad.license_no    as tapper_license_no,
              ad.license_expiry as tapper_license_expiry,
              ad.profile_image as tapper_profile_image,
              ad.is_primary    as tapper_is_primary')
    ->join('drivers d', 'd.id = a.driver_id', 'left')
    ->join('units u', 'u.id = d.unit_id', 'left')
    ->join('authorized_drivers ad', 'ad.id = a.auth_driver_id', 'left')
    ->where('DATE(a.timestamp) >=', $start_date)
    ->where('DATE(a.timestamp) <=', $end_date);
    
    // Apply route filter
    if (!empty($route_filter)) {
        $builder->like('d.service_line', $route_filter, 'after');
    }
    
    // Apply status filter
    if (!empty($status_filter)) {
        $builder->where('a.status', $status_filter);
    }
    
    // Get total count for pagination
    $total_records = $builder->countAllResults(false); // false prevents resetting the query
    
    // Get paginated results
    $current_page = (int)($this->request->getGet('page') ?? 1);
    $offset = ($current_page - 1) * $per_page;
    
    $activities = $builder->orderBy('a.timestamp', 'DESC')
        ->limit($per_page, $offset)
        ->get()
        ->getResultArray();
    
    // Get summary statistics for the filtered period
    $statsBuilder = $db->table('attendance a')
        ->join('drivers d', 'd.id = a.driver_id', 'left')
        ->where('DATE(a.timestamp) >=', $start_date)
        ->where('DATE(a.timestamp) <=', $end_date);
    
    if (!empty($route_filter)) {
        $statsBuilder->like('d.service_line', $route_filter, 'after');
    }
    
    // Total taps
    $total_taps = (clone $statsBuilder)->countAllResults();
    
    // IN count
    $in_count = (clone $statsBuilder)->where('a.status', 'IN')->countAllResults();
    
    // OUT count
    $out_count = (clone $statsBuilder)->where('a.status', 'OUT')->countAllResults();
    
    // Unique drivers
    $unique_drivers = $db->table('attendance a')
        ->select('COUNT(DISTINCT a.driver_id) as count')
        ->join('drivers d', 'd.id = a.driver_id', 'left')
        ->where('DATE(a.timestamp) >=', $start_date)
        ->where('DATE(a.timestamp) <=', $end_date);
    
    if (!empty($route_filter)) {
        $unique_drivers->like('d.service_line', $route_filter, 'after');
    }
    
    $unique_drivers = $unique_drivers->get()->getRow()->count ?? 0;
    
    // Setup pagination - FIXED: Properly initialize pager with total records
    $pager = \Config\Services::pager();
    
    // Store the total in the pager group
    $pager->store('default', $current_page, $per_page, $total_records);
    
    // Prepare data for view
    $data = [
        'activities' => $activities,
        'start_date' => $start_date,
        'end_date' => $end_date,
        'route_filter' => $route_filter,
        'status_filter' => $status_filter,
        'total_taps' => $total_taps,
        'in_count' => $in_count,
        'out_count' => $out_count,
        'unique_drivers' => $unique_drivers,
        'pager' => $pager,
        'current_page' => $current_page,
        'per_page' => $per_page,
        'total_records' => $total_records
    ];
    
    return view('admin/rfid_activity', $data);
}

private function uploadProfileImage($file, $oldImage = null, $subdir = 'drivers')
{
    // Debug: Log file info
    log_message('debug', 'Upload attempt - File: ' . ($file ? $file->getName() : 'No file'));
    log_message('debug', 'File valid: ' . ($file && $file->isValid() ? 'Yes' : 'No'));
    
    if (!$file || !$file->isValid() || $file->hasMoved()) {
        log_message('error', 'File upload failed: Invalid file');
        return null;
    }

    // Validation
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file->getMimeType(), $allowedTypes)) {
        log_message('error', 'Invalid file type: ' . $file->getMimeType());
        return null;
    }
    
    if ($file->getSize() > 2 * 1024 * 1024) {
        log_message('error', 'File too large: ' . $file->getSize());
        return null;
    }

    // Build upload path
    $uploadPath = FCPATH . 'uploads/profile_images/';
    if (!empty($subdir)) {
        $uploadPath .= $subdir . '/';
    }
    
    log_message('debug', 'Upload path: ' . $uploadPath);
    
    // Create directory if it doesn't exist
    if (!is_dir($uploadPath)) {
        if (!mkdir($uploadPath, 0777, true)) {
            log_message('error', 'Failed to create directory: ' . $uploadPath);
            return null;
        }
    }

    // Delete old image if exists
    if ($oldImage && file_exists(FCPATH . 'uploads/profile_images/' . $oldImage)) {
        @unlink(FCPATH . 'uploads/profile_images/' . $oldImage);
    }

    // Generate unique name
    $newName = $file->getRandomName();
    
    // Move the file
    if ($file->move($uploadPath, $newName)) {
        $savedPath = empty($subdir) ? $newName : $subdir . '/' . $newName;
        log_message('debug', 'File saved successfully: ' . $savedPath);
        return $savedPath;
    }
    
    log_message('error', 'Failed to move file to: ' . $uploadPath . $newName);
    return null;
}

// ── VIOLATION REPORT: Save submitted violation ──────────────────────
public function saveViolation()
{
    if (!$this->request->is('post')) {
        return $this->response->setJSON(['success' => false, 'message' => 'Invalid request']);
    }

    $violationModel = new \App\Models\ViolationModel();

    $driverId      = (int)$this->request->getPost('driver_id');
    $vehicleId     = (int)$this->request->getPost('vehicle_id');
    $violationType = trim($this->request->getPost('violation_type'));
    $notes         = trim($this->request->getPost('notes') ?? '');
    $reportedBy    = trim($this->request->getPost('reported_by') ?? 'Gate Officer');

    if (!$driverId || empty($violationType)) {
        return $this->response->setJSON(['success' => false, 'message' => 'Missing required fields']);
    }

    $violationModel->insert([
        'driver_id'      => $driverId,
        'vehicle_id'     => $vehicleId ?: null,
        'reported_by'    => $reportedBy ?: 'Gate Officer',
        'violation_type' => $violationType,
        'notes'          => $notes ?: null,
        'reported_at'    => date('Y-m-d H:i:s'),
    ]);

    return $this->response->setJSON([
        'success' => true,
        'message' => 'Violation recorded successfully',
        'id'      => $violationModel->getInsertID(),
    ]);
}

// ── VIOLATION REPORT: Admin list view ───────────────────────────────
public function violatorsReport()
{
    $violationModel = new \App\Models\ViolationModel();
    $db             = \Config\Database::connect();

    $startDate = $this->request->getGet('start_date') ?? date('Y-m-d');
    $endDate   = $this->request->getGet('end_date')   ?? date('Y-m-d');
    $typeFilter = $this->request->getGet('type')      ?? '';

    if (!strtotime($startDate)) $startDate = date('Y-m-d');
    if (!strtotime($endDate))   $endDate   = date('Y-m-d');
    if ($endDate < $startDate)  $endDate   = $startDate;

    $violations = $violationModel->getViolationsByDate($startDate, $endDate, $typeFilter);

    // Summary counts per type
    $typeCounts = [];
    foreach ($violations as $v) {
        $typeCounts[$v['violation_type']] = ($typeCounts[$v['violation_type']] ?? 0) + 1;
    }
    arsort($typeCounts);

    $data = [
        'violations'    => $violations,
        'type_counts'   => $typeCounts,
        'total'         => count($violations),
        'violation_types' => $violationModel->getViolationTypes(),
        'start_date'    => $startDate,
        'end_date'      => $endDate,
        'type_filter'   => $typeFilter,
    ];

    return view('admin/violators_report', $data);
}
}