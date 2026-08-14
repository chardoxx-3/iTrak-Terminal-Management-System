<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    /**
     * Generates a summary of daily collections and compliance.
     */
    public function getDailySummaryReport($startDate, $endDate)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('payments p');
        $builder->select('p.date, SUM(p.amount) as total_fees, COUNT(p.id) as total_drivers_paid');
        $builder->where('p.date >=', $startDate);
        $builder->where('p.date <=', $endDate);
        $builder->groupBy('p.date');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Identifies drivers who did not meet the 4-cycle requirement.
     */
    public function getNonCompliantDrivers($date)
    {
        $db = \Config\Database::connect();
        // Subquery: Count OUT status as a completed trip
        $query = "SELECT d.name, d.rfid_tag, u.unit_number, COUNT(a.id) as completed_trips 
                  FROM drivers d
                  JOIN units u ON d.unit_id = u.id
                  LEFT JOIN attendance a ON d.id = a.driver_id 
                  AND a.status = 'OUT' 
                  AND DATE(a.timestamp) = ?
                  GROUP BY d.id
                  HAVING completed_trips < 4";

        return $db->query($query, [$date])->getResultArray();
    }

    /**
     * Identifies Peak Hours based on RFID tap volume.
     */
    public function getPeakHours($date)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('attendance');
        $builder->select('HOUR(timestamp) as hour, COUNT(id) as tap_volume');
        $builder->where('DATE(timestamp)', $date);
        $builder->groupBy('HOUR(timestamp)');
        $builder->orderBy('tap_volume', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}