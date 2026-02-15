<?php

namespace App\Http\Controllers;

use App\Models\RoleMaster;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RoleMasterController extends Controller
{
    // Show form + list
    public function index()
    {
        $roles = RoleMaster::orderBy('RoleID')->get();

        return view('RoleMaster', compact('roles'));
        // Blade file: resources/views/RoleMaster.blade.php
    }

    // Store new role
    public function store(Request $request)
    {
        $request->validate([
            'RoleName' => 'required|string|max:100',
            'RoleDescription' => 'nullable|string|max:255',
            'AddUser' => 'required|integer',
            'AddMac'  => 'required|string|max:50',
        ]); 

        RoleMaster::create([
            'RoleName'        => $request->RoleName,
            'RoleDescription' => $request->RoleDescription,
            'CreatedByUser'   => $request->AddUser,
            'CreatedByDate'   => Carbon::now(),
            'CreatedByMac'    => $request->AddMac,
        ]);

        return redirect()->route('role.master')
                         ->with('success', 'Role added successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $role  = RoleMaster::findOrFail($id);
        $roles = RoleMaster::orderBy('RoleID')->get();

        return view('RoleMaster', compact('role', 'roles'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'RoleName' => 'required|string|max:100',
            'RoleDescription' => 'nullable|string|max:255',
            'ModUser' => 'required|integer',
            'ModMac'  => 'required|string|max:50',
        ]); 

        $role = RoleMaster::findOrFail($id);

        $role->update([
            'RoleName'        => $request->RoleName,
            'RoleDescription' => $request->RoleDescription,
            'ModifiedByUser'  => $request->ModUser,
            'ModifiedByDate'  => Carbon::now(),
            'ModifiedByMac'   => $request->ModMac,
        ]);

        return redirect()->route('role.master')
                         ->with('success', 'Role updated successfully.');
    }

    // Delete
    public function destroy($id)
    {
        $role = RoleMaster::findOrFail($id);
        $role->delete();

        return redirect()->route('role.master')
                         ->with('success', 'Role deleted successfully.');
    }
}
