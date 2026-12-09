<?php

namespace App\Console\Commands;

use App\Http\Controllers\Kepegawaian\AbsensiController;
use Illuminate\Console\Command;
use Illuminate\Http\Request;

class SyncAbsensiCommand extends Command
{
    protected $signature = 'absensi:sync
                            {--last-id= : Tentukan nilai awal last_api_id secara manual (opsional)}
                            {--all : Tarik seluruh batch secara berurutan hingga tidak ada data tersisa}';

    protected $description = 'Sinkronisasi data absensi pegawai secara otomatis menggunakan pelacakan ID dari endpoint API';

    public function handle(AbsensiController $controller)
    {
        $this->info('Memulai sinkronisasi absensi...');

        $manualLastId = $this->option('last-id');
        $runAll = (bool) $this->option('all');
        $batch = 0;

        try {
            do {
                $batch++;
                $request = new Request();
                if ($batch === 1 && $manualLastId !== null && $manualLastId !== '') {
                    $request->merge(['last_id' => $manualLastId]);
                }

                $response = $controller->syncAbsensi($request);
                $data = method_exists($response, 'getData') ? $response->getData() : null;

                if ($data) {
                    $this->line(json_encode($data, JSON_PRETTY_PRINT));
                }

                if (($response->getStatusCode() ?? 200) >= 400) {
                    $this->error('Sinkronisasi berhenti karena terjadi kesalahan pada API.');
                    return self::FAILURE;
                }

                $hasMore = $runAll && ($data->has_more ?? false) === true;
            } while ($hasMore);

            $this->info('Sinkronisasi absensi selesai.');
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error('Gagal sinkronisasi: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
