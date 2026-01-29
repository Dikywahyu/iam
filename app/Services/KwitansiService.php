<?php

namespace App\Services;

use App\Models\Amil\Donatur;
use App\Models\Amil\Kwitansi;
use Illuminate\Support\Carbon;

class KwitansiService
{
    public static function generateForDonatur($donaturId, $bulan, $tahun)
    {
        $donatur = Donatur::with(['transaksis.jenis'])->findOrFail($donaturId);

        $filtered = $donatur->transaksis->filter(function ($trx) use ($bulan, $tahun) {
            $trxDate = Carbon::parse($trx->date);
            return $trx->status === 'aktif'
                && optional($trx->jenis)->type === 'rutin'
                && (
                    $trxDate->year < $tahun ||
                    ($trxDate->year == $tahun && $trxDate->month <= $bulan)
                );
        });

        $total = $filtered->sum('nominal');

        $nomor = 'KWR' . $tahun . str_pad($bulan, 2, '0', STR_PAD_LEFT) . str_pad($donatur->id, 4, '0', STR_PAD_LEFT);

        Kwitansi::updateOrCreate(
            [
                'donatur_id' => $donatur->id,
                'periode_bulan' => $bulan,
                'periode_tahun' => $tahun,
            ],
            [
                'nomor' => $nomor,
                'tanggal' => now(),
                'total' => $total,
                'catatan' => 'rutin',
                'print' => false,
            ]
        );
    }
}
