<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request; 
use App\Http\Controllers\Kepegawaian\AbsensiController;

class SyncAbsensiCommand extends Command
{
    protected $signature = 'absensi:sync';
    protected $description = 'Sinkronisasi data absensi pegawai secara otomatis';

    public function handle(AbsensiController $controller)
    {
        $this->info('Memulai sinkronisasi absensi...');

        try {
            // 2. Oper instance Request kosong ke dalam method controller
            $request = new Request();
            $response = $controller->syncAbsensi($request);

            // Tampilkan output response jika berupa JsonResponse
            if (method_exists($response, 'getData')) {
                $this->line(json_encode($response->getData(), JSON_PRETTY_PRINT));
            }

            $this->info('Sinkronisasi absensi selesai.');
        } catch (\Exception $e) {
            $this->error('Gagal sinkronisasi: ' . $e->getMessage());
        }
    }
}