<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\PayrollPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PayrollPeriodController extends Controller
{
    /**
     * Tampilkan daftar sumber daya (GET /gaji/payroll-periods)
     * Mengembalikan JSON, mendukung filter pencarian.
     */
    public function index(Request $request)
    {
        // Query builder untuk Periode Gaji
        $periods = PayrollPeriod::query();

        if ($request->has('is_closed') && in_array($request->is_closed, [0, 1])) {
            $periods->where('is_closed', (bool)$request->is_closed);
        }

        $periods->orderBy('end_date', 'desc');

        $data = $periods->get();

        $data = $data->map(function ($department, $index) {
            // Tambahkan kolom 'nomor' (atau 'no') ke objek departemen
            $department->nomor = $index + 1;
            return $department;
        });

        return response()->json($data, 200);
    }

    /**
     * Simpan sumber daya yang baru dibuat (POST /gaji/payroll-periods)
     * Mengembalikan JSON.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_closed' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validasi tambahan: Cek duplikasi periode berdasarkan start_date dan end_date
        $existingPeriod = PayrollPeriod::where('start_date', $request->start_date)
            ->where('end_date', $request->end_date)
            ->exists();

        if ($existingPeriod) {
            return response()->json([
                'message' => 'Gagal. Periode gaji dengan tanggal mulai dan akhir yang sama sudah ada.',
            ], 409); // Conflict
        }

        try {
            $period = PayrollPeriod::create($request->all());
            return response()->json([
                'message' => 'Periode Gaji berhasil ditambahkan.',
                'data' => $period
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Periode Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan (GET /gaji/payroll-periods/{period})
     * Mengembalikan JSON.
     */
    public function show(PayrollPeriod $period)
    {
        // Model Binding (dengan HasHashid) akan menangani Hash ID
        return response()->json($period, 200);
    }

    /**
     * Perbarui sumber daya yang ditentukan (PUT/PATCH /gaji/payroll-periods/{period})
     * Mengembalikan JSON.
     */
    public function update(Request $request, PayrollPeriod $period)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_closed' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Validasi tambahan: Cek duplikasi periode (mengabaikan diri sendiri)
        $existingPeriod = PayrollPeriod::where('start_date', $request->start_date)
            ->where('end_date', $request->end_date)
            ->where('id', '!=', $period->id)
            ->exists();

        if ($existingPeriod) {
            return response()->json([
                'message' => 'Gagal. Periode gaji dengan tanggal mulai dan akhir yang sama sudah ada.',
            ], 409); // Conflict
        }

        try {
            // Cek jika periode sudah ditutup dan mencoba mengubahnya (aturan bisnis)
            if ($period->is_closed && $request->is_closed === false) {
                // Izinkan admin membuka kembali, tetapi beri peringatan keras
            }

            $period->update($request->all());
            return response()->json([
                'message' => 'Periode Gaji berhasil diperbarui.',
                'data' => $period
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Periode Gaji.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus sumber daya yang ditentukan (DELETE /gaji/payroll-periods/{period})
     * Mengembalikan JSON.
     */
    public function destroy(PayrollPeriod $period)
    {
        // Peringatan: Cek apakah ada riwayat gaji yang terkait
        if ($period->histories()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Periode ini memiliki Riwayat Gaji terkait. Hapus riwayat gaji terlebih dahulu.',
            ], 409); // Conflict
        }

        $period->delete();
        return response()->json(['message' => 'Periode Gaji berhasil dihapus.'], 200);
    }
}
