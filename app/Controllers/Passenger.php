<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\DriverModel;

class Passenger extends BaseController
{
public function index()
{
    $attendanceModel = new AttendanceModel();

    $data['r2_tupsan_available'] = $attendanceModel->getLiveCountBySide('R-2 Tupsan');
    $data['r3_naasag_available'] = $attendanceModel->getLiveCountBySide('R-3 Naasag');
    $data['available_units']     = $attendanceModel->getAvailableUnitsInfo();

    return view('passenger/public_display', $data);
}

public function getLiveStats()
{
    $attendanceModel = new AttendanceModel();
    return $this->response->setJSON([
        'r2_tupsan'  => $attendanceModel->getLiveCountBySide('R-2 Tupsan'),
        'r3_naasag'  => $attendanceModel->getLiveCountBySide('R-3 Naasag'),
        'units' => $attendanceModel->getAvailableUnitsInfo(),
    ]);
}
}