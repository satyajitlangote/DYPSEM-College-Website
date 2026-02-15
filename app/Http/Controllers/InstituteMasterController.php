<?php

namespace App\Http\Controllers;

use App\Models\InstituteMaster;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InstituteMasterController extends Controller
{
    public function index()
    {
        $institutes = InstituteMaster::orderBy('InstituteID', 'asc')->get();

        return view('InstituteMaster', compact('institutes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'InstituteName'   => 'required|string|max:255',
            'Email'           => 'nullable|email|max:150',
            'Phone'           => 'nullable|string|max:20',
            'Website'         => 'nullable|string|max:255',
            'EstablishedYear' => 'nullable|integer',
            'Affiliation'     => 'nullable|string|max:255',
            'CreatedByUser'   => 'required|integer',
            'CreatedByDate'   => 'required|date',
            'CreatedByMac'    => 'required|string|max:50',
        ]); 

        InstituteMaster::create([
            'InstituteName'       => $request->InstituteName,
            'AddressLine1'        => $request->AddressLine1,
            'AddressLine2'        => $request->AddressLine2,
            'AddressLine3'        => $request->AddressLine3,
            'City'                => $request->City,
            'State'               => $request->State,
            'Pincode'             => $request->Pincode,
            'Email'               => $request->Email,
            'Phone'               => $request->Phone,
            'Website'             => $request->Website,
            'EstablishedYear'     => $request->EstablishedYear,
            'Affiliation'         => $request->Affiliation,
            'CopyrightDescription'=> $request->CopyrightDescription,
            'CreatedByUser'       => $request->CreatedByUser,
            'CreatedByDate'       => $request->CreatedByDate ?? Carbon::now(),
            'CreatedByMac'        => $request->CreatedByMac,
        ]);

        return redirect()->route('instituteMaster.index')
            ->with('success', 'Institute added successfully.');
    }

    public function edit($id)
    {
        $institute  = InstituteMaster::findOrFail($id);
        $institutes = InstituteMaster::orderBy('InstituteID', 'asc')->get();

        return view('InstituteMaster', compact('institute', 'institutes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'InstituteName'   => 'required|string|max:255',
            'Email'           => 'nullable|email|max:150',
            'Phone'           => 'nullable|string|max:20',
            'Website'         => 'nullable|string|max:255',
            'EstablishedYear' => 'nullable|integer',
            'Affiliation'     => 'nullable|string|max:255',
            'ModifiedByUser'  => 'required|integer',
            'ModifiedByDate'  => 'required|date',
            'ModifiedByMac'   => 'required|string|max:50',
        ]); 

        $institute = InstituteMaster::findOrFail($id);

        $institute->update([
            'InstituteName'       => $request->InstituteName,
            'AddressLine1'        => $request->AddressLine1,
            'AddressLine2'        => $request->AddressLine2,
            'AddressLine3'        => $request->AddressLine3,
            'City'                => $request->City,
            'State'               => $request->State,
            'Pincode'             => $request->Pincode,
            'Email'               => $request->Email,
            'Phone'               => $request->Phone,
            'Website'             => $request->Website,
            'EstablishedYear'     => $request->EstablishedYear,
            'Affiliation'         => $request->Affiliation,
            'CopyrightDescription'=> $request->CopyrightDescription,
            'ModifiedByUser'      => $request->ModifiedByUser,
            'ModifiedByDate'      => $request->ModifiedByDate ?? Carbon::now(),
            'ModifiedByMac'       => $request->ModifiedByMac,
        ]);

        return redirect()->route('instituteMaster.index')
            ->with('success', 'Institute updated successfully.');
    }

    public function destroy($id)
    {
        $institute = InstituteMaster::findOrFail($id);
        $institute->delete();

        return redirect()->route('instituteMaster.index')
            ->with('success', 'Institute deleted successfully.');
    }
}
