<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    //
    public function getAll(Request $request)
    {
        // if ($request->ajax()) {
        $permission = Permission::select('id', 'name', 'guard_name')->get();

        return response()->json($permission);
        // }
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
        ]);

        Permission::create(['name' => $request->name]);

        return response()->json(['message' => 'Permission berhasil ditambahkan.']);
    }

    public function show($id)
    {
        $permission = Permission::findOrFail($id);
        return response()->json($permission);
    }

    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:permissions,name,' . $id,
        ]);

        $permission->update(['name' => $request->name]);

        return response()->json(['message' => 'Permission berhasil diperbarui.']);
    }
}
