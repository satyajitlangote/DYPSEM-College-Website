<?php

namespace App\Http\Controllers;

use App\Models\ClassMaster;
use Illuminate\Http\Request;

class ClassMasterController extends Controller
{
    // Show form + list
    public function index()
    {
        $classes = ClassMaster::orderBy('ClassDetailID', 'desc')->get();

        return view('classMaster', compact('classes'));
    }

    // Store new row
    public function store(Request $request)
    {
        $data = $request->validate([
            'ClassID'         => 'required|integer',
            'DepartmentID'    => 'required|integer',
            'ClassDiv'        => 'required|string|max:50',
            'YearLevel'       => 'nullable|string|max:50',
            'Shift'           => 'nullable|string|max:50',
            'RoomNumber'      => 'nullable|string|max:50',
            'ClassIntake'     => 'nullable|integer',
            'ApprovedIntake'  => 'nullable|integer',
            'ClassCo'         => 'nullable|string|max:100',
            'ClassCoCo'       => 'nullable|string|max:100',
            'ClassDesc'       => 'nullable|string',
            'CreatedByUser'   => 'required|integer',
            'CreatedByDate'   => 'required|date',
            'CreatedByMac'    => 'required|string|max:100',
        ]); // [web:327][web:329]

        ClassMaster::create($data);

        return redirect()
            ->route('class-master.index')
            ->with('success', 'Class created successfully.');
    }

    // Edit form (same Blade, passing one record)
    public function edit($id)
    {
        $class   = ClassMaster::findOrFail($id);
        $classes = ClassMaster::orderBy('ClassDetailID', 'desc')->get();

        return view('classMaster', compact('class', 'classes'));
    }

    // Update row
    public function update(Request $request, $id)
    {
        $class = ClassMaster::findOrFail($id);

        $data = $request->validate([
            'ClassID'         => 'required|integer',
            'DepartmentID'    => 'required|integer',
            'ClassDiv'        => 'required|string|max:50',
            'YearLevel'       => 'nullable|string|max:50',
            'Shift'           => 'nullable|string|max:50',
            'RoomNumber'      => 'nullable|string|max:50',
            'ClassIntake'     => 'nullable|integer',
            'ApprovedIntake'  => 'nullable|integer',
            'ClassCo'         => 'nullable|string|max:100',
            'ClassCoCo'       => 'nullable|string|max:100',
            'ClassDesc'       => 'nullable|string',
            'ModifiedByUser'  => 'required|integer',
            'ModifiedByDate'  => 'required|date',
            'ModifiedByMac'   => 'required|string|max:100',
        ]); // [web:327][web:329]

        $class->update($data);

        return redirect()
            ->route('class-master.index')
            ->with('success', 'Class updated successfully.');
    }

    // Delete row
    public function destroy($id)
    {
        $class = ClassMaster::findOrFail($id);
        $class->delete(); // [web:332][web:338]

        return redirect()
            ->route('class-master.index')
            ->with('success', 'Class deleted successfully.');
    }
}
