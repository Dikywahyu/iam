<?php

namespace App\Http\Controllers\Gaji;

use App\Http\Controllers\Controller;
use App\Models\Gaji\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query builder untuk Departemen
        $departments = Department::orderBy('name', 'asc')->get();

        $departments = $departments->map(function ($department, $index) {
            // Tambahkan kolom 'nomor' (atau 'no') ke objek departemen
            $department->nomor = $index + 1;
            return $department;
        });


        return response()->json($departments, 200);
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
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:gaji_departments,name|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $department = Department::create($request->all());
            return response()->json([
                'message' => 'Departemen berhasil ditambahkan.',
                'data' => $department
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal menambahkan Departemen.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        return response()->json($department, 200);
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
    public function update(Request $request, Department $department)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100|unique:gaji_departments,name,' . $department->id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $department->update($request->all());
            return response()->json([
                'message' => 'Departemen berhasil diperbarui.',
                'data' => $department
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memperbarui Departemen.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return response()->json([
                'message' => 'Gagal menghapus. Departemen ini masih memiliki Karyawan terkait.',
            ], 409);
        }

        $department->delete();
        return response()->json(['message' => 'Departemen berhasil dihapus.'], 200);
    }
}
