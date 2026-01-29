<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\EmployeeBankDetail;
use App\Models\Gaji\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeBankDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //// Query builder untuk Departemen
        $details = EmployeeBankDetail::all();


        return response()->json($details, 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all(); // Ambil semua data

        // 1. DECODING HASH ID untuk employee_id
        $hash = $request->input('employee_id');

        if ($hash) {
            // Gunakan Model Employee untuk decoding (karena itu yang menggunakan Trait HasHashid)
            $decodedId = Employee::decodeHashid($hash);

            // Ganti Hash ID dengan ID numerik (atau 0 jika gagal decode)
            $data['employee_id'] = $decodedId ?? 0;
        } else {
            // Jika input kosong, set null atau 0
            $data['employee_id'] = 0;
        }


        // 2. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            // 'exists:gaji_employees,id' akan bekerja pada ID numerik di $data['employee_id']
            'employee_id' => 'required|exists:gaji_employees,id|unique:gaji_employee_bank_details,employee_id',
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:150',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // 3. SIMPAN DATA NUMERIK
            $detail = EmployeeBankDetail::create($data); // Gunakan $data!

            return response()->json([
                'message' => 'Detail Bank Karyawan berhasil ditambahkan.',
                'data' => $detail->load('employee')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Detail Bank.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EmployeeBankDetail $detail)
    {
        // Model Binding akan menangani Hash ID
        return response()->json($detail->load('employee'), 200);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeBankDetail $detail)
    {
        $data = $request->all();
        $employeeIdToIgnore = $detail->id; // ID numerik detail bank saat ini

        // 1. DECODING HASH ID untuk employee_id
        $hash = $request->input('employee_id');

        if ($hash) {
            $decodedId = Employee::decodeHashid($hash);
            $data['employee_id'] = $decodedId ?? 0;
        } else {
            $data['employee_id'] = 0;
        }

        // 2. VALIDASI MENGGUNAKAN DATA YANG SUDAH DI-DECODE ($data)
        $validator = Validator::make($data, [
            'employee_id' => 'required|exists:gaji_employees,id|unique:gaji_employee_bank_details,employee_id,' . $employeeIdToIgnore,
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:150',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // 3. UPDATE DENGAN DATA NUMERIK
            $detail->update($data); // Gunakan $data!

            return response()->json([
                'message' => 'Detail Bank Karyawan berhasil diperbarui.',
                'data' => $detail->load('employee')
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Detail Bank.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeBankDetail $detail)
    {
        try {
            $detail->delete();
            return response()->json(['message' => 'Detail Bank Karyawan berhasil dihapus.'], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menghapus Detail Bank.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
