<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table            = 'attendance';
    protected $primaryKey       = 'id';
    protected $allowedFields = ['driver_id', 'auth_driver_id', 'status', 'timestamp'];

public function getLiveCountBySide($side)
{
    $db = \Config\Database::connect();

    // Map display label to service_line prefix stored in DB
    // 'R-2 Tupsan' => 'R-2', 'R-3 Naasag' => 'R-3'
    $lineMap = [
        'R-2 Tupsan' => 'R-2',
        'R-3 Naasag' => 'R-3',
    ];

    $line = $lineMap[$side] ?? $side;

    $sql = "SELECT COUNT(*) as total
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            WHERE d.service_line LIKE ?
              AND a.status = 'IN'
              AND a.id = (
                  SELECT MAX(a2.id)
                  FROM attendance a2
                  WHERE a2.driver_id = a.driver_id
              )";

    $result = $db->query($sql, [$line . '%'])->getRow();
    return $result ? (int)$result->total : 0;
}

public function getDriverCycleCounts($date)
{
    $db = \Config\Database::connect();
    
    $query = $db->table('drivers d')
        ->select('d.id, 
                  CONCAT(d.surname, ", ", d.name) as name, 
                  d.service_line,
                  d.mmoa_no, 
                  u.unit_number as unit_no, 
                  COUNT(CASE WHEN a.status = "OUT" AND DATE(a.timestamp) = ? THEN a.id END) as cycle_count,
                  MAX(CASE WHEN DATE(a.timestamp) = ? THEN a.timestamp ELSE NULL END) as last_attendance')
        ->join('units u', 'u.id = d.unit_id', 'left')
        ->join('attendance a', 'a.driver_id = d.id AND DATE(a.timestamp) = ?', 'left')
        ->groupBy('d.id, d.surname, d.name, d.service_line, d.mmoa_no, u.unit_number')
        ->orderBy('last_attendance', 'DESC')
        ->orderBy('cycle_count', 'DESC')
        ->orderBy('d.surname', 'ASC')
        ->getCompiledSelect();
    
    $results = $db->query($query, [$date, $date, $date])->getResultArray();
    
    // Filter out drivers with NULL or empty names if needed
    return array_filter($results, function($driver) {
        return !empty($driver['name']);
    });
}

    /**
     * Weekly Trends for Admin Chart
     */
    public function getWeeklyTrends()
    {
        return $this->select('DATE(timestamp) as date, COUNT(id) as total_taps')
                    ->groupBy('DATE(timestamp)')
                    ->orderBy('date', 'DESC')
                    ->limit(7)
                    ->findAll();
    }

// NEW
public function getAvailableUnitsInfo()
{
    $db = \Config\Database::connect();

    $sql = "SELECT u.unit_number, 
                   CASE 
                       WHEN d.service_line LIKE 'R-2%' THEN 'R-2 Tupsan'
                       WHEN d.service_line LIKE 'R-3%' THEN 'R-3 Naasag'
                       ELSE d.service_line 
                   END as side,
                   COALESCE(ad.driver_name, CONCAT(d.surname, ', ', d.name)) as driver_name,
                   ad.profile_image as tapper_photo
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            LEFT JOIN units u ON u.id = d.unit_id
            LEFT JOIN authorized_drivers ad ON ad.id = a.auth_driver_id
            WHERE a.status = 'IN'
              AND a.id = (
                  SELECT MAX(a2.id)
                  FROM attendance a2
                  WHERE a2.driver_id = a.driver_id
              )
            ORDER BY d.service_line ASC, u.unit_number ASC";

    return $db->query($sql)->getResultArray();
}

public function getTerminalQueueByLine($linePrefix)
{
    $db = \Config\Database::connect();

    $sql = "SELECT d.id as vehicle_id, d.service_line, d.plate_number, d.mmoa_no,
                   u.unit_number,
                   COALESCE(ad.driver_name, CONCAT(d.surname, ', ', d.name)) as driver_name,
                   ad.profile_image,
                   a.timestamp as in_time
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            LEFT JOIN units u ON u.id = d.unit_id
            LEFT JOIN authorized_drivers ad ON ad.id = a.auth_driver_id
            WHERE d.service_line LIKE ?
              AND a.status = 'IN'
              AND a.id = (
                  SELECT MAX(a2.id)
                  FROM attendance a2
                  WHERE a2.driver_id = a.driver_id
              )
            ORDER BY a.timestamp ASC";

    return $db->query($sql, [$linePrefix . '%'])->getResultArray();
}

public function getOnRoadByLine($linePrefix)
{
    $db = \Config\Database::connect();

    $sql = "SELECT d.id as vehicle_id, d.service_line, d.plate_number, d.mmoa_no,
                   u.unit_number,
                   COALESCE(ad.driver_name, CONCAT(d.surname, ', ', d.name)) as driver_name,
                   ad.profile_image,
                   a.timestamp as out_time
            FROM attendance a
            JOIN drivers d ON d.id = a.driver_id
            LEFT JOIN units u ON u.id = d.unit_id
            LEFT JOIN authorized_drivers ad ON ad.id = a.auth_driver_id
            WHERE d.service_line LIKE ?
              AND a.status = 'OUT'
              AND a.id = (
                  SELECT MAX(a2.id)
                  FROM attendance a2
                  WHERE a2.driver_id = a.driver_id
              )
            ORDER BY a.timestamp ASC";

    return $db->query($sql, [$linePrefix . '%'])->getResultArray();
}
}