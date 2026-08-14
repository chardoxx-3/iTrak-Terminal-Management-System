<?php

namespace App\Models;

use CodeIgniter\Model;

class ViolationModel extends Model
{
    protected $table         = 'violations';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'driver_id', 'vehicle_id', 'reported_by',
        'violation_type', 'notes', 'reported_at'
    ];
    protected $useTimestamps = false; // uses reported_at manually

public function getViolationsByDate($startDate, $endDate, $type = '')
{
    $db = \Config\Database::connect();

    $builder = $this->select(
            'violations.*,
             CONCAT(d.surname, ", ", d.name) AS driver_name,
             d.plate_number, d.mmoa_no, d.service_line'
        )
        ->join('drivers d', 'd.id = violations.driver_id', 'left')
        ->where('DATE(reported_at) >=', $startDate)
        ->where('DATE(reported_at) <=', $endDate);

    if (!empty($type)) {
        $builder->where('violation_type', $type);
    }

    $violations = $builder->orderBy('reported_at', 'DESC')->findAll();

    // For each violation, find the attendance tap closest to (and before/within 30 min of) reported_at
    // then fetch the authorized driver who tapped
    foreach ($violations as &$v) {
        $tap = $db->query("
            SELECT a.*, ad.driver_name AS tapper_name, ad.driver_address AS tapper_address,
                   ad.license_no AS tapper_license_no, ad.license_expiry AS tapper_license_expiry,
                   ad.profile_image AS tapper_profile_image, ad.is_primary AS tapper_is_primary
            FROM attendance a
            LEFT JOIN authorized_drivers ad ON ad.id = a.auth_driver_id
            WHERE a.driver_id = ?
              AND a.timestamp <= ?
              AND a.timestamp >= DATE_SUB(?, INTERVAL 2 HOUR)
            ORDER BY ABS(TIMESTAMPDIFF(SECOND, a.timestamp, ?)) ASC
            LIMIT 1
        ", [$v['driver_id'], $v['reported_at'], $v['reported_at'], $v['reported_at']])->getRowArray();

        $v['tap_info'] = $tap ?: null;
    }
    unset($v);

    return $violations;
}

    public function getViolationTypes()
    {
        return [
            'Overspeeding',
            'Overloading',
            'Reckless Driving',
            'No Helmet (Boundary Rider)',
            'Unauthorized Driver',
            'Expired License',
            'Expired Registration',
            'No ID / Badge',
            'Verbal Abuse',
            'Other',
        ];
    }
}