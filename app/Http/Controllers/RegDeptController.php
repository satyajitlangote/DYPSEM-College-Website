<?php

namespace App\Http\Controllers;

use App\Models\RegDept;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RegDeptController extends Controller
{
    // Show form + list
    public function index()
    {
        $regDepts = RegDept::orderBy('Id', 'asc')->get();

        // View: resources/views/RegDept.blade.php
        return view('RegDept', compact('regDepts'));
    }

    // Store new mapping
    public function store(Request $request)
    {
        $request->validate([
            'DepartmentID'   => 'required|integer',
            'DesignationID'  => 'required|integer',
            'CreatedByUser'  => 'required|integer',
            'CreatedByDate'  => 'required|date',
            'CreatedByMac'   => 'required|string|max:50',
        ]); 

        RegDept::create([
            'DepartmentID'   => $request->DepartmentID,
            'DesignationID'  => $request->DesignationID,
            'CreatedByUser'  => $request->CreatedByUser,
            'CreatedByDate'  => $request->CreatedByDate ?? Carbon::now(),
            'CreatedByMac'   => $request->CreatedByMac,
        ]);

        return redirect()->route('regDept.index')
            ->with('success', 'Mapping added successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $regDept  = RegDept::findOrFail($id);
        $regDepts = RegDept::orderBy('Id', 'asc')->get();

        return view('RegDept', compact('regDept', 'regDepts'));
    }

    // Update mapping
    public function update(Request $request, $id)
    {
        $request->validate([
            'DepartmentID'   => 'required|integer',
            'DesignationID'  => 'required|integer',
            'ModifiedByUser' => 'required|integer',
            'ModifiedByDate' => 'required|date',
            'ModifiedByMac'  => 'required|string|max:50',
        ]); 

        $regDept = RegDept::findOrFail($id);

        $regDept->update([
            'DepartmentID'   => $request->DepartmentID,
            'DesignationID'  => $request->DesignationID,
            'ModifiedByUser' => $request->ModifiedByUser,
            'ModifiedByDate' => $request->ModifiedByDate ?? Carbon::now(),
            'ModifiedByMac'  => $request->ModifiedByMac,
        ]);

        return redirect()->route('regDept.index')
            ->with('success', 'Mapping updated successfully.');
    }

    // Delete mapping
    public function destroy($id)
    {
        $regDept = RegDept::findOrFail($id);
        $regDept->delete();

        return redirect()->route('regDept.index')
            ->with('success', 'Mapping deleted successfully.');
    }
}
