<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleWebController extends Controller
{
    //

    public function getPermissions($id)
    {
        $role = Role::findOrFail($id);
        $allPermissions = Permission::select('name')->get();
        $granted = $role->permissions->pluck('name');

        return response()->json([
            'all' => $allPermissions,
            'granted' => $granted
        ]);
    }

    public function updatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->syncPermissions($request->permissions ?? []);

        return response()->json(['message' => 'Permission berhasil diperbarui.']);
    }

    public function getAll()
    {
        $roles = Role::select('id', 'name', 'guard_name', 'created_at')->get();

        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return response()->json(['message' => 'Role berhasil ditambahkan.']);
    }

    public function show($id)
    {
        $role = Role::findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
        ]);

        $role->update(['name' => $request->name]);

        return response()->json(['message' => 'Role berhasil diperbarui.']);
    }
}
