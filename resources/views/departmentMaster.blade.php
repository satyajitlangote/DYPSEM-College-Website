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
        <span>Department Master</span>
    </div>

    {{-- ============== FORM CARD ============== --}}
    <div class="card">
        <h2>Department Master</h2>

        <form method="POST"
              action="{{ isset($department)
                        ? route('department.update', $department->DepartmentID)
                        : route('department.store') }}">
            @csrf
            @if(isset($department))
                @method('PUT')
            @endif

            <div class="form-grid">
                <div>
                    <label>Institute ID *</label>
                    <input type="number" name="InstituteID"
                           value="{{ old('InstituteID', $department->InstituteID ?? '') }}" required>
                </div>

                <div>
                    <label>Department Name *</label>
                    <input name="DepartmentName"
                           value="{{ old('DepartmentName', $department->DepartmentName ?? '') }}" required>
                </div>

                <div>
                    <label>Department Code</label>
                    <input name="DepartmentCode"
                           value="{{ old('DepartmentCode', $department->DepartmentCode ?? '') }}">
                </div>

                <div>
                    <label>Department Head</label>
                    <input name="DepartmentHead"
                           value="{{ old('DepartmentHead', $department->DepartmentHead ?? '') }}">
                </div>

                @if(!isset($department))
                    <div>
                        <label>Created By User *</label>
                        <input type="number" name="CreatedByUser"
                               value="{{ old('CreatedByUser') }}" required>
                    </div>

                    @php
                        $now = now()->format('Y-m-d\TH:i');
                    @endphp
                    <div>
                        <label>Created By Date *</label>
                        <input type="datetime-local" name="CreatedByDate"
                               value="{{ old('CreatedByDate', $now) }}" required>
                    </div>

                    <div>
                        <label>Created By MAC *</label>
                        <input name="CreatedByMac"
                               value="{{ old('CreatedByMac') }}" required>
                    </div>
                @else
                    <div>
                        <label>Modified By User *</label>
                        <input type="number" name="ModifiedByUser"
                               value="{{ old('ModifiedByUser') }}" required>
                    </div>

                    <div>
                        <label>Modified By Date *</label>
                        <input type="datetime-local" name="ModifiedByDate"
                               value="{{ old('ModifiedByDate') }}" required>
                    </div>

                    <div>
                        <label>Modified By MAC *</label>
                        <input name="ModifiedByMac"
                               value="{{ old('ModifiedByMac') }}" required>
                    </div>
                @endif
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-success">
                    {{ isset($department) ? 'Update' : 'Add' }}
                </button>
                <a href="{{ route('department.index') }}" class="btn btn-muted">Clear</a>
            </div>
        </form>
    </div>

    {{-- ============== TABLE CARD ============== --}}
    <div class="card">
        <div class="table-head">
            <h2>Department List</h2>
        </div>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Institute</th>
                <th>Name</th>
                <th>Code</th>
                <th>HOD</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($departments as $d)
                <tr>
                    <td>{{ $d->DepartmentID }}</td>
                    <td>{{ $d->InstituteID }}</td>
                    <td>{{ $d->DepartmentName }}</td>
                    <td>{{ $d->DepartmentCode ?? '-' }}</td>
                    <td>{{ $d->DepartmentHead ?? '-' }}</td>
                    <td>
                        <a class="btn btn-primary"
                           href="{{ route('department.edit', $d->DepartmentID) }}">Edit</a>

                        <form action="{{ route('department.destroy', $d->DepartmentID) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger"
                                    onclick="return confirm('Delete this department?')">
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
