<?php

namespace App\Controllers;

use App\Models\AttendanceModel;
use App\Models\DriverModel;
use App\Models\AuthorizedDriverModel;

class Driver extends BaseController
{
public function queue()
{
    if (!session()->has('vehicle_id')) return redirect()->to('driver/login');

    $vehicleId   = session()->get('vehicle_id');
    $attendanceModel = new \App\Models\AttendanceModel();
    $driverModel     = new \App\Models\DriverModel();

    $driver = $driverModel->find($vehicleId);
    $myLine = $driver['service_line'] ?? '';

    $data['service_line']      = $myLine;
    $data['in_terminal']       = $attendanceModel->getTerminalQueueByLine($myLine);
    $data['on_road']           = $attendanceModel->getOnRoadByLine($myLine);
    $data['other_terminal']    = $attendanceModel->getTerminalQueueByLine($myLine === 'R-2' ? 'R-3' : 'R-2');
    $data['other_route_label'] = $myLine === 'R-2' ? 'R-3 Naasag' : 'R-2 Tupsan';

    return view('driver/queue', $data);
}

public function getLiveQueue()
{
    $vehicleId   = session()->get('vehicle_id');
    $attendanceModel = new \App\Models\AttendanceModel();
    $driverModel     = new \App\Models\DriverModel();

    $driver = $driverModel->find($vehicleId);
    $myLine = $driver['service_line'] ?? '';

    return $this->response->setJSON([
        'in_terminal'    => $attendanceModel->getTerminalQueueByLine($myLine),
        'other_terminal' => $attendanceModel->getTerminalQueueByLine($myLine === 'R-2' ? 'R-3' : 'R-2'),
    ]);
}
}