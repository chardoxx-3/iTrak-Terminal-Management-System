<?php

namespace App\Controllers;

use App\Models\DriverModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ImportController extends BaseController
{
    public function importDrivers()
    {
        $file = $this->request->getFile('import_file');

        if (!$file || !$file->isValid()) {
            return redirect()->to('/admin/manageDrivers')->with('error', 'No file uploaded or file is invalid.');
        }

        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, ['xlsx', 'xls'])) {
            return redirect()->to('/admin/manageDrivers')->with('error', 'Invalid file type. Please upload an .xlsx or .xls file.');
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/', $newName);
        $tmpPath = WRITEPATH . 'uploads/' . $newName;

        try {
            $result = $this->parseAndImport($tmpPath);
        } catch (\Throwable $e) {
            @unlink($tmpPath);
            return redirect()->to('/admin/manageDrivers')->with('error', 'Import failed: ' . $e->getMessage());
        }

        @unlink($tmpPath);

        return redirect()->to('/admin/manageDrivers')->with('msg',
            "Import complete — {$result['inserted']} record(s) inserted, {$result['skipped']} skipped (duplicates or blank rows)."
        );
    }

    private function normalizeStatus(string $raw): string
    {
        $s = strtoupper(trim($raw));
        if (str_starts_with($s, 'ACTIVE') || $s === '')        return 'ACTIVE';
        if (str_contains($s, 'SOLD'))                          return 'SOLD';
        if (str_contains($s, 'CANCEL'))                        return 'CANCELLED';
        if (str_contains($s, 'DROP'))                          return 'DROPPED';
        if (str_contains($s, 'TRANSFER') || str_contains($s, 'ASSIGNED')) return 'TRANSFERRED';
        if (str_contains($s, 'SURRENDER'))                     return 'SURRENDERED';
        if (str_contains($s, 'DECEAS'))                        return 'DECEASED';
        if (str_contains($s, 'RENEW'))                         return 'NOT RENEWED';
        return 'ACTIVE';
    }

    private function parseAndImport(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray(null, true, true, false); // 0-indexed

        $model = new DriverModel();

        // ── Find header row (contains "SURNAME") ─────────────────────────
        $headerIndex = null;
        foreach ($rows as $i => $row) {
            $upper = array_map(fn($v) => strtoupper(trim((string) $v)), $row);
            if (in_array('SURNAME', $upper, true)) {
                $headerIndex = $i;
                break;
            }
        }

        if ($headerIndex === null) {
            throw new \RuntimeException('Header row with "SURNAME" not found in the spreadsheet.');
        }

        // ── Build column-name → index map ─────────────────────────────────
        $col = [];
        foreach ($rows[$headerIndex] as $idx => $heading) {
            $col[strtoupper(trim((string) $heading))] = $idx;
        }

        $inserted = 0;
        $skipped  = 0;

        for ($i = $headerIndex + 1, $total = count($rows); $i < $total; $i++) {
            $row     = $rows[$i];
            $surname = trim((string) ($row[$col['SURNAME']] ?? ''));
            $name    = trim((string) ($row[$col['NAME']]    ?? ''));

            if ($surname === '' || $name === '') {
                $skipped++;
                continue;
            }

            $mmoa_no = trim((string) ($row[$col['MMOA NO.'] ?? -1] ?? ''));

            // Skip exact duplicates
            if ($model->where('surname', $surname)->where('name', $name)->where('mmoa_no', $mmoa_no)->first()) {
                $skipped++;
                continue;
            }

            // ── Expiry date ───────────────────────────────────────────────
            $expiry    = null;
            $expiryRaw = $row[$col['EXPIRATION DATE'] ?? -1] ?? '';
            if ($expiryRaw !== '' && $expiryRaw !== null) {
                if (is_numeric($expiryRaw)) {
                    try { $expiry = ExcelDate::excelToDateTimeObject((float) $expiryRaw)->format('Y-m-d'); } catch (\Throwable) {}
                } else {
                    $parsed = strtotime((string) $expiryRaw);
                    $expiry = $parsed ? date('Y-m-d', $parsed) : null;
                }
            }

            // ── Driver full name (DRIVER + NAME.1 columns combined) ───────
            $driverFirst = trim((string) ($row[$col['DRIVER']   ?? -1] ?? ''));
            $driverLast  = trim((string) ($row[$col['NAME.1']   ?? -1] ?? ''));
            $driverName  = trim("$driverFirst $driverLast");

            // ── RFID placeholder ──────────────────────────────────────────
            $rfid = 'IMPORT-' . strtoupper(substr(md5($surname . $name . $mmoa_no . $i), 0, 10));

            $statusRaw = trim((string) ($row[$col['STATUS'] ?? -1] ?? ''));

            $data = [
                'surname'               => $surname,
                'name'                  => $name,
                'address'               => trim((string) ($row[$col['ADDRESS']          ?? -1] ?? '')),
                'rfid_tag'              => $rfid,
                'make'                  => trim((string) ($row[$col['MAKE']             ?? -1] ?? '')),
                'motor_no'              => trim((string) ($row[$col['MOTOR NO.']        ?? -1] ?? '')),
                'chassis_no'            => trim((string) ($row[$col['CHASSIS NO.']      ?? -1] ?? '')),
                'plate_number'          => trim((string) ($row[$col['PLATE NO.']        ?? -1] ?? '')),
                'case_no'               => trim((string) ($row[$col['CASE NO.']         ?? -1] ?? '')),
                'color'                 => trim((string) ($row[$col['COLOR']            ?? -1] ?? '')),
                'service_line'          => trim((string) ($row[$col['SERVICE LINE']     ?? -1] ?? '')),
                'expires'               => trim((string) ($row[$col['EXPIRES']          ?? -1] ?? '')),
                'year'                  => (int) ($row[$col['YEAR'] ?? -1] ?? 0) ?: null,
                'status'                => $this->normalizeStatus($statusRaw),
                'mmoa_no'               => $mmoa_no,
                'driver_name'           => $driverName ?: null,
                'driver_address'        => trim((string) ($row[$col['ADDRESS.1']        ?? -1] ?? '')) ?: null,
                'driver_license_no'     => trim((string) ($row[$col['DRIVERS LICENSE']  ?? -1] ?? '')) ?: null,
                'driver_license_expiry' => $expiry,
                'contact_no'            => trim((string) ($row[$col['CONTACT NO.']      ?? -1] ?? '')) ?: null,
                'assign_to'             => trim((string) ($row[$col['ASSIGN TO']         ?? -1] ?? '')) ?: null,
            ];

            $model->insert($data);
            $inserted++;
        }

        return compact('inserted', 'skipped');
    }
}