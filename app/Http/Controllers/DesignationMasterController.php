<?php

namespace App\Http\Controllers;

use App\Models\DesignationMaster;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DesignationMasterController extends Controller
{
    public function index()
    {
        $designations = DesignationMaster::orderBy('DesignationID', 'asc')->get();
        return view('DesignationMaster', compact('designations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'DesignationName' => 'required|string|max:150',
            'Level'           => 'nullable|integer',
            'Description'     => 'nullable|string|max:255',
            'CreatedByUser'   => 'required|integer',
            'CreatedByDate'   => 'required|date',
            'CreatedByMac'    => 'required|string|max:50',
        ]);

        DesignationMaster::create([
            'DesignationName' => $request->DesignationName,
            'Level'           => $request->Level,
            'Description'     => $request->Description,
            'CreatedByUser'   => $request->CreatedByUser,
            'CreatedByDate'   => $request->CreatedByDate ?? Carbon::now(),
            'CreatedByMac'    => $request->CreatedByMac,
        ]);

        return redirect()->route('designationMaster.index')
            ->with('success', 'Designation added successfully.');
    }

    public function edit($id)
    {
        $designation  = DesignationMaster::findOrFail($id);
        $designations = DesignationMaster::orderBy('DesignationID', 'asc')->get();

        return view('DesignationMaster', compact('designation', 'designations'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'DesignationName' => 'required|string|max:150',
            'Level'           => 'nullable|integer',
            'Description'     => 'nullable|string|max:255',
            'ModifiedByUser'  => 'required|integer',
            'ModifiedByDate'  => 'required|date',
            'ModifiedByMac'   => 'required|string|max:50',
        ]);

        $designation = DesignationMaster::findOrFail($id);

        $designation->update([
            'DesignationName' => $request->DesignationName,
            'Level'           => $request->Level,
            'Description'     => $request->Description,
            'ModifiedByUser'  => $request->ModifiedByUser,
            'ModifiedByDate'  => $request->ModifiedByDate ?? Carbon::now(),
            'ModifiedByMac'   => $request->ModifiedByMac,
        ]);

        return redirect()->route('designationMaster.index')
            ->with('success', 'Designation updated successfully.');
    }

    public function destroy($id)
    {
        $designation = DesignationMaster::findOrFail($id);
        $designation->delete();

        return redirect()->route('designationMaster.index')
            ->with('success', 'Designation deleted successfully.');
    }
}
