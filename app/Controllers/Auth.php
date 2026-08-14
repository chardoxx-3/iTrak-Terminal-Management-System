<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') == 'admin' ? '/admin' : '/driver/queue');
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            $ses_data = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'], // admin or driver
                'isLoggedIn' => TRUE
            ];
            $session->set($ses_data);
            
            return redirect()->to($user['role'] == 'admin' ? '/admin' : '/driver/queue');
        } else {
            $session->setFlashdata('msg', 'Invalid Credentials');
            return redirect()->to('/auth');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }

    public function driverLogin()
{
    if (session()->get('isLoggedIn') && session()->get('role') === 'driver') {
        return redirect()->to('/driver/queue');
    }
    return view('auth/driver_login');
}

public function driverLoginProcess()
{
    $session         = session();
    $authDriverModel = new \App\Models\AuthorizedDriverModel();

    $driverName = trim($this->request->getVar('driver_name'));
    $rfidTag    = trim($this->request->getVar('rfid_tag'));

    // Match on driver_name AND rfid_tag in authorized_drivers
    $authDriver = $authDriverModel
        ->where('driver_name', $driverName)
        ->where('rfid_tag', $rfidTag)
        ->first();

    if ($authDriver) {
        $session->set([
            'isLoggedIn'     => true,
            'role'           => 'driver',
            'auth_driver_id' => $authDriver['id'],
            'driver_name'    => $authDriver['driver_name'],
            'vehicle_id'     => $authDriver['vehicle_id'],
        ]);
        return redirect()->to('/driver/queue');
    }

    $session->setFlashdata('msg', 'Invalid name or RFID tag.');
    return redirect()->to('/driver/login');
}

public function driverLogout()
{
    session()->destroy();
    return redirect()->to('/driver/login');
}
}

