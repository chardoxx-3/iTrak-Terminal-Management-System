<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthorizedDriverModel extends Model
{
    protected $table            = 'authorized_drivers';
    protected $primaryKey       = 'id';
    protected $allowedFields = ['vehicle_id', 'driver_name', 'driver_address', 'license_no', 'license_expiry', 'profile_image', 'is_primary', 'rfid_tag'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Get all authorized drivers for a given vehicle
    public function getByVehicleId($vehicleId)
    {
        return $this->where('vehicle_id', $vehicleId)->orderBy('id', 'ASC')->findAll();
    }
    
    // Get primary driver only
    public function getPrimaryDriver($vehicleId)
    {
        return $this->where('vehicle_id', $vehicleId)->where('is_primary', 1)->first();
    }

    // Delete all drivers for a vehicle (used when syncing)
    public function deleteByVehicleId($vehicleId)
    {
        return $this->where('vehicle_id', $vehicleId)->delete();
    }
}