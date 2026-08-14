<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['driver_id', 'amount', 'date', 'created_at'];

    public function checkDailyPayment($driverId, $date)
    {
        return $this->where('driver_id', $driverId)
                    ->where('date', $date)
                    ->first();
    }
}