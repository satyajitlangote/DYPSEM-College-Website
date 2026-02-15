@extends('layouts.admin')

@section('content')
<div class="container">

    @if(session('success'))
        <div style="color:green;margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Breadcrumb --}}
    <div class="page-path">
        <i class="fa fa-home"></i>
        <a href="{{ url('/') }}">Home</a>
        <span>/</span>
        <span>Register Master</span>
    </div>

    {{-- FORM CARD --}}
    <div class="card">
        <h2>Register Master</h2>

        <form method="POST"
              action="{{ isset($register)
                        ? route('registerMaster.update', $register->RegisterID)
                        : route('registerMaster.store') }}">
            @csrf
            @if(isset($register))
                @method('PUT')
            @endif

            <div class="form-grid">
                <input type="hidden" name="RegisterID"
                       value="{{ old('RegisterID', $register->RegisterID ?? '') }}">

                <div>
                    <label>Role ID *</label>
                    <input type="number" name="RoleID"
                           value="{{ old('RoleID', $register->RoleID ?? '') }}" required>
                </div>

                <div>
                    <label>First Name *</label>
                    <input name="FirstName"
                           value="{{ old('FirstName', $register->FirstName ?? '') }}" required>
                </div>

                <div>
                    <label>Middle Name</label>
                    <input name="MiddleName"
                           value="{{ old('MiddleName', $register->MiddleName ?? '') }}">
                </div>

                <div>
                    <label>Last Name *</label>
                    <input name="LastName"
                           value="{{ old('LastName', $register->LastName ?? '') }}" required>
                </div>

                <div>
                    <label>Department ID *</label>
                    <input type="number" name="DepartmentID"
                           value="{{ old('DepartmentID', $register->DepartmentID ?? '') }}" required>
                </div>

                <div>
                    <label>Designation ID *</label>
                    <input type="number" name="DesignationID"
                           value="{{ old('DesignationID', $register->DesignationID ?? '') }}" required>
                </div>

                <div>
                    <label>Official Email 1 *</label>
                    <input type="email" name="OfficialEmail1"
                           value="{{ old('OfficialEmail1', $register->OfficialEmail1 ?? '') }}" required>
                </div>

                <div>
                    <label>Official Email 2</label>
                    <input type="email" name="OfficialEmail2"
                           value="{{ old('OfficialEmail2', $register->OfficialEmail2 ?? '') }}">
                </div>

                <div>
                    <label>Contact 1 *</label>
                    <input name="Cont1"
                           value="{{ old('Cont1', $register->Cont1 ?? '') }}" required>
                </div>

                <div>
                    <label>Contact 2</label>
                    <input name="Cont2"
                           value="{{ old('Cont2', $register->Cont2 ?? '') }}">
                </div>

                <div>
                    <label>Gender</label>
                    <select name="Gender">
                        <option value="">-- Select --</option>
                        <option {{ old('Gender', $register->Gender ?? '')=='Male'?'selected':'' }}>Male</option>
                        <option {{ old('Gender', $register->Gender ?? '')=='Female'?'selected':'' }}>Female</option>
                        <option {{ old('Gender', $register->Gender ?? '')=='Other'?'selected':'' }}>Other</option>
                    </select>
                </div>

                <div>
                    <label>Date Of Birth</label>
                    <input type="date" name="DateOfBirth"
                           value="{{ old('DateOfBirth', $register->DateOfBirth ?? '') }}">
                </div>

                <div class="full">
                    <label>Address</label>
                    <input name="Address"
                           value="{{ old('Address', $register->Address ?? '') }}">
                </div>

                <div>
                    <label>City</label>
                    <input name="City"
                           value="{{ old('City', $register->City ?? '') }}">
                </div>

                <div>
                    <label>State</label>
                    <input name="State"
                           value="{{ old('State', $register->State ?? '') }}">
                </div>

                <div>
                    <label>Pincode</label>
                    <input name="Pincode"
                           value="{{ old('Pincode', $register->Pincode ?? '') }}">
                </div>

                <div>
                    <label>Registration Date *</label>
                    <input type="datetime-local" name="RegistrationDate"
                           value="{{ old('RegistrationDate', $register->RegistrationDate ?? '') }}" required>
                </div>

                <div>
                    <label>Status *</label>
                    <select name="Status" required>
                        <option value="Active"
                            {{ old('Status', $register->Status ?? '')=='Active'?'selected':'' }}>Active</option>
                        <option value="Inactive"
                            {{ old('Status', $register->Status ?? '')=='Inactive'?'selected':'' }}>Inactive</option>
                    </select>
                </div>

                <div>
                    <label>Created By User *</label>
                    <input type="number" name="CreatedByUser"
                           value="{{ old('CreatedByUser', $register->CreatedByUser ?? '') }}" required>
                </div>

                <div>
                    <label>Created By Date *</label>
                    <input type="datetime-local" name="CreatedByDate"
                           value="{{ old('CreatedByDate', $register->CreatedByDate ?? '') }}" required>
                </div>

                <div>
                    <label>Created By MAC *</label>
                    <input name="CreatedByMac"
                           value="{{ old('CreatedByMac', $register->CreatedByMac ?? '') }}" required>
                </div>

                <div>
                    <label>Modified By User</label>
                    <input type="number" name="ModifiedByUser"
                           value="{{ old('ModifiedByUser', $register->ModifiedByUser ?? '') }}">
                </div>

                <div>
                    <label>Modified By Date</label>
                    <input type="datetime-local" name="ModifiedByDate"
                           value="{{ old('ModifiedByDate', $register->ModifiedByDate ?? '') }}">
                </div>

                <div>
                    <label>Modified By MAC</label>
                    <input name="ModifiedByMac"
                           value="{{ old('ModifiedByMac', $register->ModifiedByMac ?? '') }}">
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-success">
                    {{ isset($register) ? 'Update' : 'Add' }}
                </button>
                <a href="{{ route('registerMaster.index') }}" class="btn btn-muted">Clear</a>
            </div>
        </form>
    </div>

    {{-- TABLE CARD --}}
    <div class="card">
        <div class="table-head">
            <h2>Register List</h2>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Dept</th>
                <th>Designation</th>
                <th>Email</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($registers as $r)
                <tr>
                    <td>{{ $r->RegisterID }}</td>
                    <td>{{ $r->FirstName }} {{ $r->LastName }}</td>
                    <td>{{ $r->RoleID }}</td>
                    <td>{{ $r->DepartmentID }}</td>
                    <td>{{ $r->DesignationID }}</td>
                    <td>{{ $r->OfficialEmail1 }}</td>
                    <td>{{ $r->Status }}</td>
                    <td>
                        <a href="{{ route('registerMaster.edit', $r->RegisterID) }}"
                           class="btn btn-primary">Edit</a>

                        <form action="{{ route('registerMaster.destroy', $r->RegisterID) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                    onclick="return confirm('Delete this record?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
