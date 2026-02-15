<?php

namespace App\Http\Controllers;

use App\Models\RegisterQualification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RegisterQualificationController extends Controller
{
    // Show form + list
    public function index()
    {
        $qualifications = RegisterQualification::orderBy('QualDetailID', 'asc')->get();

        return view('RegisterQualification', compact('qualifications'));
    }

    // Store new record
    public function store(Request $request)
    {
        $request->validate([
            'DepartmentID'   => 'required|integer',
            'RegisterID'     => 'required|integer',
            'QualType'       => 'nullable|string|max:100',
            'BoardUniversity'=> 'nullable|string|max:150',
            'UniversityName' => 'nullable|string|max:150',
            'PassingYear'    => 'nullable|integer',
            'Grade'          => 'nullable|string|max:50',
            'SectionNumber'  => 'nullable|string|max:50',
            'DisplayStat'    => 'required|in:0,1',
            'DispSeqNo'      => 'nullable|integer',
            'CreatedByUser'  => 'required|integer',
            'CreatedByDate'  => 'required|date',
            'CreatedByMac'   => 'required|string|max:50',
        ]); 

        RegisterQualification::create([
            'DepartmentID'   => $request->DepartmentID,
            'RegisterID'     => $request->RegisterID,
            'QualType'       => $request->QualType,
            'BoardUniversity'=> $request->BoardUniversity,
            'UniversityName' => $request->UniversityName,
            'PassingYear'    => $request->PassingYear,
            'Grade'          => $request->Grade,
            'SectionNumber'  => $request->SectionNumber,
            'DisplayStat'    => $request->DisplayStat,
            'DispSeqNo'      => $request->DispSeqNo,
            'CreatedByUser'  => $request->CreatedByUser,
            'CreatedByDate'  => $request->CreatedByDate ?? Carbon::now(),
            'CreatedByMac'   => $request->CreatedByMac,
        ]);

        return redirect()->route('registerQualification.index')
            ->with('success', 'Qualification added successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $qualification  = RegisterQualification::findOrFail($id);
        $qualifications = RegisterQualification::orderBy('QualDetailID', 'asc')->get();

        return view('RegisterQualification', compact('qualification', 'qualifications'));
    }

    // Update record
    public function update(Request $request, $id)
    {
        $request->validate([
            'DepartmentID'   => 'required|integer',
            'RegisterID'     => 'required|integer',
            'QualType'       => 'nullable|string|max:100',
            'BoardUniversity'=> 'nullable|string|max:150',
            'UniversityName' => 'nullable|string|max:150',
            'PassingYear'    => 'nullable|integer',
            'Grade'          => 'nullable|string|max:50',
            'SectionNumber'  => 'nullable|string|max:50',
            'DisplayStat'    => 'required|in:0,1',
            'DispSeqNo'      => 'nullable|integer',
            'ModifiedByUser' => 'required|integer',
            'ModifiedByDate' => 'required|date',
            'ModifiedByMac'  => 'required|string|max:50',
        ]); 

        $qualification = RegisterQualification::findOrFail($id);

        $qualification->update([
            'DepartmentID'   => $request->DepartmentID,
            'RegisterID'     => $request->RegisterID,
            'QualType'       => $request->QualType,
            'BoardUniversity'=> $request->BoardUniversity,
            'UniversityName' => $request->UniversityName,
            'PassingYear'    => $request->PassingYear,
            'Grade'          => $request->Grade,
            'SectionNumber'  => $request->SectionNumber,
            'DisplayStat'    => $request->DisplayStat,
            'DispSeqNo'      => $request->DispSeqNo,
            'ModifiedByUser' => $request->ModifiedByUser,
            'ModifiedByDate' => $request->ModifiedByDate ?? Carbon::now(),
            'ModifiedByMac'  => $request->ModifiedByMac,
        ]);

        return redirect()->route('registerQualification.index')
            ->with('success', 'Qualification updated successfully.');
    }

    // Delete record
    public function destroy($id)
    {
        $qualification = RegisterQualification::findOrFail($id);
        $qualification->delete();

        return redirect()->route('registerQualification.index')
            ->with('success', 'Qualification deleted successfully.');
    }
}
