<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use App\Models\Gaji\PayrollInput;
use App\Models\Gaji\Employee; // Asumsi model employee Anda bernama GajiEmployee
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Log;


class PayrollInputImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    protected $periodId;
    protected $employeeMap; // Properti baru untuk menyimpan peta NIK => ID

    public function __construct($periodId)
    {
        $this->periodId = $periodId;

        // --- SOLUSI N+1 QUERY: EAGER LOADING ---
        // 1. Ambil semua NIK dari database (atau semua NIK yang relevan)
        // 2. Petakan NIK ke ID Karyawan (map NIK ke ID)
        $this->employeeMap = Employee::pluck('id', 'nik')
            ->toArray();
        // Hasilnya: ['NIK001' => 34, 'NIK002' => 35, ...]
        // ----------------------------------------
    }

    public function model(array $row)
    {
        // --- TAMBAHKAN KODE LOGGING INI ---
        \Log::error('TEST LOG ENTRY: Logging is working!');
        \Log::info('RAW ROW DATA:', $row);
        // -----------------------------------
    
        // --- PERBAIKAN PENTING DI SINI ---
        // 1. Ambil NIK dari baris.
        $rawNik = $row['nik'] ?? 'NIK_MISSING';
        
        // 2. Hapus karakter petik tunggal (') dari awal string NIK.
        // Ini menghilangkan sisa dari trik ekspor DataTables.
        $nik = ltrim($rawNik, "'");
        // ---------------------------------
    
        $variable_key = $row['variable_key'] ?? 'KEY_MISSING';
        $value = $row['value'] ?? null;
        $numericValue = is_numeric($value) ? (float) $value : null;
    
        // 1. Pengecekan Awal (Data Kunci Hilang atau Value Nol)
        // Sekarang menggunakan $nik yang sudah dibersihkan
        if (empty($nik) || empty($variable_key)) {
            \Log::warning("Skipping row: Missing NIK or Key. NIK: {$nik}, Key: {$variable_key}");
            return null;
        }
    
        // --- Logika Melewati Value = 0 (Sudah Ada) ---
        if ($numericValue === 0.0) {
            \Log::info("Skipping row for NIK {$nik}: Value is zero.");
            return null;
        }
    
        $employeeId = $this->employeeMap[$nik] ?? null;
    
        // --- TAMBAHKAN LOG KETIKA NIK TIDAK DITEMUKAN ---
        if (!$employeeId) {
            \Log::error("IMPORT ERROR: NIK '{$nik}' not found in Employee Map. Row will be skipped.");
            return null;
        }
        // ------------------------------------------------
    
        // 2. Cek Karyawan dan Insert
        return new PayrollInput([
            'employee_id' => $employeeId,
            'period_id' => $this->periodId,
            'variable_key' => strtoupper($variable_key),
            'value' => $numericValue,
        ]);
    }

    // (Fungsi batchSize dan chunkSize tetap ada)
    public function batchSize(): int
    {
        return 1000;
    }
    public function chunkSize(): int
    {
        return 1000;
    }
}
