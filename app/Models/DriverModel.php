<?php

namespace App\Models;

use CodeIgniter\Model;

class DriverModel extends Model
{
    protected $table            = 'drivers';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'surname', 'name', 'address', 'unit_id', 
        'contact_info', 'driver_license', 'license_expiry', 'status',
        'make', 'motor_no', 'chassis_no', 'plate_number', 'case_no',
        'color', 'service_line', 'expires', 'year', 'mmoa_no',
        'contact_no', 'assign_to', 'record_date', 'profile_image'
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getDriverWithUnit($rfid)
    {
        $db = \Config\Database::connect();
        return $db->table('authorized_drivers ad')
                    ->select('drivers.*, units.unit_number, units.side, ad.driver_name, ad.rfid_tag')
                    ->join('drivers', 'drivers.id = ad.vehicle_id', 'left')
                    ->join('units', 'units.id = drivers.unit_id', 'left')
                    ->where('ad.rfid_tag', $rfid)
                    ->get()->getRowArray();
    }
    
    public function getAllDriversWithUnits()
    {
        return $this->select('drivers.*, units.unit_number, units.side, units.make as unit_make, units.plate_no, units.color')
                    ->join('units', 'units.id = drivers.unit_id', 'left')
                    ->orderBy('drivers.surname', 'ASC')
                    ->findAll();
    }
    
    public function getDriverWithPrimaryAuthDriver($id)
    {
        $db = \Config\Database::connect();
        return $db->table('drivers d')
            ->select('d.*, u.unit_number, ad.driver_name, ad.driver_address, ad.license_no, ad.license_expiry, ad.profile_image as auth_profile_image')
            ->join('units u', 'u.id = d.unit_id', 'left')
            ->join('authorized_drivers ad', 'ad.vehicle_id = d.id AND ad.is_primary = 1', 'left')
            ->where('d.id', $id)
            ->get()
            ->getRowArray();
    }
}