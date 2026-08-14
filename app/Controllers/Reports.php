<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\AttendanceModel;

class Reports extends BaseController
{
public function index()
{
    $paymentModel = new PaymentModel();
    $date = $this->request->getVar('date') ?? date('Y-m-d');
    $serviceLine = $this->request->getVar('service_line') ?? '';

    // Build the query
    $paymentQuery = $paymentModel->select('payments.*, 
                                           drivers.surname, 
                                           drivers.name, 
                                           drivers.service_line,
                                           drivers.mmoa_no,
                                           units.unit_number as unit_no')
                                 ->join('drivers', 'drivers.id = payments.driver_id')
                                 ->join('units', 'units.id = drivers.unit_id', 'left')
                                 ->where('date', $date);
    
    // Apply service line filter if selected
    if (!empty($serviceLine)) {
        $paymentQuery->where('drivers.service_line', $serviceLine);
    }
    
    $data['daily_payments'] = $paymentQuery->findAll();
    
    // Get unique service lines for filter dropdown
    $db = \Config\Database::connect();
    $serviceLines = $db->table('drivers')
                       ->select('service_line')
                       ->distinct()
                       ->where('service_line IS NOT NULL')
                       ->where('service_line !=', '')
                       ->orderBy('service_line', 'ASC')
                       ->get()
                       ->getResultArray();
    
    $data['service_lines'] = $serviceLines;
    $data['selected_date'] = $date;
    $data['selected_service_line'] = $serviceLine;
    
    return view('reports/payment_summary', $data);
}

    public function compliance()
    {
        $attendanceModel = new AttendanceModel();
        $date = $this->request->getVar('date') ?? date('Y-m-d');
        
        // Get pagination settings from request
        $perPage = $this->request->getGet('perPage');
        $page = $this->request->getGet('page') ?? 1;
        
        // Default to 10 if not set
        if ($perPage === null) {
            $perPage = session()->get('compliance_per_page') ?? 10;
        }
        
        // Store perPage in session for persistence
        if ($perPage !== null && $perPage !== 'all') {
            session()->set('compliance_per_page', $perPage);
        }
        
        // Get all compliance data first
        $allCompliance = $attendanceModel->getDriverCycleCounts($date);
        $total = count($allCompliance);
        
        // Handle "All" option
        if ($perPage === 'all') {
            $data['compliance_list'] = $allCompliance;
            $data['pager'] = null;
            $data['currentPerPage'] = 'all';
        } else {
            $perPage = (int)$perPage;
            $offset = ($page - 1) * $perPage;
            
            $data['compliance_list'] = array_slice($allCompliance, $offset, $perPage);
            
            $data['pager'] = (object)[
                'currentPage' => $page,
                'perPage' => $perPage,
                'total' => $total,
                'lastPage' => ceil($total / $perPage)
            ];
            $data['currentPerPage'] = $perPage;
        }
        
        $data['perPageOptions'] = [10, 20, 50, 100, 500, 'all'];
        $data['selected_date'] = $date;
        $data['total'] = $total;
        
        return view('reports/compliance_report', $data);
    }

    public function getDriverTaps($driverId, $date)
{
    $db = \Config\Database::connect();

    $taps = $db->table('attendance a')
        ->select('a.status, a.timestamp,
                  ad.driver_name    as tapper_name,
                  ad.driver_address as tapper_address,
                  ad.license_no     as tapper_license_no,
                  ad.license_expiry as tapper_license_expiry,
                  ad.profile_image  as tapper_profile_image,
                  ad.is_primary     as tapper_is_primary')
        ->join('authorized_drivers ad', 'ad.id = a.auth_driver_id', 'left')
        ->where('a.driver_id', $driverId)
        ->where('DATE(a.timestamp)', $date)
        ->orderBy('a.timestamp', 'ASC')
        ->get()
        ->getResultArray();

    return $this->response->setJSON(['success' => true, 'taps' => $taps]);
}
}