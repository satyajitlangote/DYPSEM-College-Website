<?php

namespace App\Http\Controllers;

use App\Models\DepartmentMaster;
use Illuminate\Http\Request;

class DepartmentMasterController extends Controller
{
    public function index()
    {
        $departments = DepartmentMaster::orderBy('DepartmentID', 'asc')->get();

        // view: resources/views/DepartmentMaster.blade.php
        return view('DepartmentMaster', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'InstituteID'     => 'required|integer',
            'DepartmentName'  => 'required|string|max:255',
            'DepartmentCode'  => 'nullable|string|max:50',
            'DepartmentHead'  => 'nullable|string|max:255',
            'CreatedByUser'   => 'required|integer',
            'CreatedByDate'   => 'required|date',
            'CreatedByMac'    => 'required|string|max:50',
        ]);

        DepartmentMaster::create($data);

        return redirect()->route('department.index')
                         ->with('success', 'Department added.');
    }

    public function edit($id)
    {
        $departments = DepartmentMaster::orderBy('DepartmentID', 'asc')->get();
        $department  = DepartmentMaster::findOrFail($id);

        return view('DepartmentMaster', compact('departments', 'department'));
    }

    public function update(Request $request, $id)
    {
        $department = DepartmentMaster::findOrFail($id);

        $data = $request->validate([
            'InstituteID'     => 'required|integer',
            'DepartmentName'  => 'required|string|max:255',
            'DepartmentCode'  => 'nullable|string|max:50',
            'DepartmentHead'  => 'nullable|string|max:255',
            'ModifiedByUser'  => 'required|integer',
            'ModifiedByDate'  => 'required|date',
            'ModifiedByMac'   => 'required|string|max:50',
        ]);

        $department->update($data);

        return redirect()->route('department.index')
                         ->with('success', 'Department updated.');
    }

    public function destroy($id)
    {
        DepartmentMaster::where('DepartmentID', $id)->delete();

        return redirect()->route('department.index')
                         ->with('success', 'Department deleted.');
    }
}
