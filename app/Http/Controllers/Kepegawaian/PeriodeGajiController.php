<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\PeriodeGaji;
use Illuminate\Support\Facades\Validator;

class PeriodeGajiController extends Controller
{
    public function index()
    {
        return view('kepegawaian.periode_gaji.index');
    }

    public function getData(Request $request)
    {
        $data = PeriodeGaji::latest()->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama,
                // Format tanggal mulai ke format Indonesia (contoh: 30 September 2026)
                'start_date' => $item->start_date ? \Carbon\Carbon::parse($item->start_date)->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') : null,
                // Format tanggal selesai ke format Indonesia
                'end_date' => $item->end_date ? \Carbon\Carbon::parse($item->end_date)->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') : null,
                'status' => $item->status,
                'created_at' => $item->created_at,
                'updated_at' => $item->updated_at,
            ];
        });

        return response()->json([
            'status' => 'success', 
            'data' => $data
        ]);
    }

    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'       => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:draft,open,closed',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validasi gagal.', 'errors' => $validator->errors()], 422);
        }

        $periode = PeriodeGaji::updateOrCreate(
            ['id' => $request->id],
            [
                'nama'       => $request->nama,
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'status'     => $request->status,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Periode gaji berhasil disimpan!', 'data' => $periode]);
    }

    public function destroy($id)
    {
        $periode = PeriodeGaji::find($id);
        if (!$periode) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $periode->delete();
        return response()->json(['status' => 'success', 'message' => 'Periode gaji berhasil dihapus!']);
    }
}