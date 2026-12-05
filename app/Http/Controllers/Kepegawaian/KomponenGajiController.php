<?php

namespace App\Http\Controllers\Kepegawaian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kepegawaian\KomponenGaji;
use Illuminate\Support\Facades\Validator;

class KomponenGajiController extends Controller
{
    public function index()
    {
        return view('kepegawaian.komponen_gaji.index');
    }

    public function getData(Request $request)
    {
        $data = KomponenGaji::latest()->get();
        return response()->json(['status' => 'success', 'data' => $data]);
    }

    public function storeOrUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'             => 'required|string|max:255',
            'type'             => 'required|in:tunjangan,potongan',
            'calculation_type' => 'required|in:fix,formula',
            'kode'             => 'required|string|max:50|unique:komponen_gaji,kode,' . $request->id,
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => 'Validasi gagal.', 'errors' => $validator->errors()], 422);
        }

        // Jika calculation type adalah formula, pastikan input formula valid atau di-decode
        $formula = null;
        if ($request->calculation_type === 'formula') {
            $formula = is_string($request->formula) ? json_decode($request->formula, true) : $request->formula;
        }

        $komponen = KomponenGaji::updateOrCreate(
            ['id' => $request->id],
            [
                'nama'             => $request->nama,
                'type'             => $request->type,
                'is_taxable'       => $request->has('is_taxable') ? 1 : 0,
                'calculation_type' => $request->calculation_type,
                'kode'             => $request->kode,
                'formula'          => $formula,
            ]
        );

        return response()->json(['status' => 'success', 'message' => 'Komponen gaji berhasil disimpan!', 'data' => $komponen]);
    }

    public function destroy($id)
    {
        $komponen = KomponenGaji::find($id);
        if (!$komponen) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan.'], 404);
        }

        $komponen->delete();
        return response()->json(['status' => 'success', 'message' => 'Komponen gaji berhasil dihapus!']);
    }
}