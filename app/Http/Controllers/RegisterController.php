<?php

namespace App\Http\Controllers;

use App\Models\Register;
use Illuminate\Http\Request;

class RegisterMasterController extends Controller
{
    public function index()
    {
        $registers = Register::orderBy('RegisterID', 'desc')->get();
        return view('RegisterMaster', compact('registers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'RoleID' => 'required|integer',
            'FirstName' => 'required',
            'LastName' => 'required',
            'DepartmentID' => 'required|integer',
            'DesignationID' => 'required|integer',
            'OfficialEmail1' => 'required|email',
            'Cont1' => 'required',
            'RegistrationDate' => 'required',
            'Status' => 'required',
            'CreatedByUser' => 'required|integer',
            'CreatedByDate' => 'required',
            'CreatedByMac' => 'required',
        ]);

        Register::create($request->except('_token'));

        return redirect()->route('registerMaster.index')
                         ->with('success', 'Record added successfully');
    }

    public function edit($id)
    {
        $register = Register::findOrFail($id);
        $registers = Register::orderBy('RegisterID', 'desc')->get();

        return view('RegisterMaster', compact('register', 'registers'));
    }

    public function update(Request $request, $id)
    {
        $register = Register::findOrFail($id);

        $register->update($request->except('_token','_method'));

        return redirect()->route('registerMaster.index')
                         ->with('success', 'Record updated successfully');
    }

    public function destroy($id)
    {
        Register::findOrFail($id)->delete();

        return redirect()->route('registerMaster.index')
                         ->with('success', 'Record deleted successfully');
    }
}
