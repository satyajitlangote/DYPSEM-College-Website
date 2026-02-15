@extends('layouts.admin')

@section('content')
<div class="container">

    {{-- Breadcrumb --}}
    <div class="page-path">
        <i class="fa fa-home"></i>
        <a href="{{ url('/') }}">Home</a>
        <span>/</span>
        <span>Class Master</span>
    </div>

    {{-- CLASS MASTER FORM --}}
    <div class="card">
        <h2>Class Master</h2>

        <form method="POST"
              action="{{ isset($class)
                        ? route('classMaster.update', $class->ClassDetailID)
                        : route('classMaster.store') }}">
            @csrf
            @if(isset($class))
                @method('PUT')
            @endif

            <div class="form-grid">
                <input type="hidden" name="ClassDetailID"
                       value="{{ old('ClassDetailID', $class->ClassDetailID ?? '') }}">

                <div>
                    <label>Class ID *</label>
                    <input type="number" name="ClassID"
                           value="{{ old('ClassID', $class->ClassID ?? '') }}" required>
                </div>

                <div>
                    <label>Department ID *</label>
                    <input type="number" name="DepartmentID"
                           value="{{ old('DepartmentID', $class->DepartmentID ?? '') }}" required>
                </div>

                <div>
                    <label>Class Division *</label>
                    <input name="ClassDiv"
                           value="{{ old('ClassDiv', $class->ClassDiv ?? '') }}" required>
                </div>

                <div>
                    <label>Year Level</label>
                    <input name="YearLevel"
                           value="{{ old('YearLevel', $class->YearLevel ?? '') }}">
                </div>

                <div>
                    <label>Shift</label>
                    <input name="Shift"
                           value="{{ old('Shift', $class->Shift ?? '') }}">
                </div>

                <div>
                    <label>Room Number</label>
                    <input name="RoomNumber"
                           value="{{ old('RoomNumber', $class->RoomNumber ?? '') }}">
                </div>

                <div>
                    <label>Class Intake</label>
                    <input type="number" name="ClassIntake"
                           value="{{ old('ClassIntake', $class->ClassIntake ?? '') }}">
                </div>

                <div>
                    <label>Approved Intake</label>
                    <input type="number" name="ApprovedIntake"
                           value="{{ old('ApprovedIntake', $class->ApprovedIntake ?? '') }}">
                </div>

                <div>
                    <label>Class Coordinator ID</label>
                    <input type="number" name="ClassCo"
                           value="{{ old('ClassCo', $class->ClassCo ?? '') }}">
                </div>

                <div>
                    <label>Co‑Coordinator ID</label>
                    <input type="number" name="ClassCoCo"
                           value="{{ old('ClassCoCo', $class->ClassCoCo ?? '') }}">
                </div>

                <div class="full">
                    <label>Class Description</label>
                    <input name="ClassDesc"
                           value="{{ old('ClassDesc', $class->ClassDesc ?? '') }}">
                </div>

                {{-- created / modified fields – optional --}}
                <div>
                    <label>Created By User *</label>
                    <input type="number" name="CreatedByUser"
                           value="{{ old('CreatedByUser', $class->CreatedByUser ?? '') }}" required>
                </div>

                <div>
                    <label>Created By Date *</label>
                    <input type="datetime-local" name="CreatedByDate"
                           value="{{ old('CreatedByDate', $class->CreatedByDate ?? '') }}" required>
                </div>

                <div>
                    <label>Created By MAC *</label>
                    <input name="CreatedByMac"
                           value="{{ old('CreatedByMac', $class->CreatedByMac ?? '') }}" required>
                </div>

                <div>
                    <label>Modified By User</label>
                    <input type="number" name="ModifiedByUser"
                           value="{{ old('ModifiedByUser', $class->ModifiedByUser ?? '') }}">
                </div>

                <div>
                    <label>Modified By Date</label>
                    <input type="datetime-local" name="ModifiedByDate"
                           value="{{ old('ModifiedByDate', $class->ModifiedByDate ?? '') }}">
                </div>

                <div>
                    <label>Modified By MAC</label>
                    <input name="ModifiedByMac"
                           value="{{ old('ModifiedByMac', $class->ModifiedByMac ?? '') }}">
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-success">
                    {{ isset($class) ? 'Update' : 'Add' }}
                </button>
                <a href="{{ route('classMaster.index') }}" class="btn btn-muted">Clear</a>
            </div>
        </form>
    </div>

    {{-- CLASS LIST TABLE --}}
    <div class="card">
        <div class="table-head">
            <h2>Class List</h2>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Dept</th>
                <th>Div</th>
                <th>Year</th>
                <th>Shift</th>
                <th>Room</th>
                <th>Intake</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($classes as $c)
                <tr>
                    <td>{{ $c->ClassDetailID }}</td>
                    <td>{{ $c->DepartmentID }}</td>
                    <td>{{ $c->ClassDiv }}</td>
                    <td>{{ $c->YearLevel ?? '-' }}</td>
                    <td>{{ $c->Shift ?? '-' }}</td>
                    <td>{{ $c->RoomNumber ?? '-' }}</td>
                    <td>{{ $c->ClassIntake ?? '-' }}</td>
                    <td>
                        <a href="{{ route('classMaster.edit', $c->ClassDetailID) }}"
                           class="btn btn-primary">Edit</a>

                        <form action="{{ route('classMaster.destroy', $c->ClassDetailID) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                    onclick="return confirm('Delete this class?')">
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
