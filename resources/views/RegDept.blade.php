@extends('layouts.admin')

@section('content')
<div class="container">

  @if(session('success'))
    <div style="color:green; margin-bottom:10px;">
      {{ session('success') }}
    </div>
  @endif

  <div class="page-path">
    <i class="fa fa-home"></i>
    <a href="{{ url('/') }}">Home</a>
    <span>/</span>
    <span>Reg–Dept Master</span>
  </div>

  <!-- FORM -->
  <div class="card">
    <h2>Register–Department Mapping</h2>

    <form method="POST"
          action="{{ isset($regDept)
                    ? route('regDept.update', $regDept->Id)
                    : route('regDept.store') }}">
      @csrf
      @if(isset($regDept))
        @method('PUT')
      @endif

      <div class="form-grid">
        <div>
          <label>Department ID *</label>
          <input type="number" name="DepartmentID"
                 value="{{ old('DepartmentID', $regDept->DepartmentID ?? '') }}" required>
        </div>

        <div>
          <label>Designation ID *</label>
          <input type="number" name="DesignationID"
                 value="{{ old('DesignationID', $regDept->DesignationID ?? '') }}" required>
        </div>

        @if(!isset($regDept))
          <div>
            <label>Created By User *</label>
            <input type="number" name="CreatedByUser"
                   value="{{ old('CreatedByUser') }}" required>
          </div>

          <div>
            <label>Created By Date *</label>
            <input type="datetime-local" name="CreatedByDate"
                   value="{{ old('CreatedByDate') }}" required>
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
          {{ isset($regDept) ? 'Update' : 'Add' }}
        </button>
        <a href="{{ route('regDept.index') }}" class="btn btn-muted">Clear</a>
      </div>
    </form>
  </div>

  <!-- TABLE -->
  <div class="card">
    <div class="table-head">
      <h2>Department–Designation Mapping List</h2>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Department</th>
          <th>Designation</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($regDepts as $d)
        <tr>
          <td>{{ $d->Id }}</td>
          <td>{{ $d->DepartmentID }}</td>
          <td>{{ $d->DesignationID }}</td>
          <td>
            <a class="btn btn-primary"
               href="{{ route('regDept.edit', $d->Id) }}">Edit</a>

            <form action="{{ route('regDept.destroy', $d->Id) }}"
                  method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger"
                      onclick="return confirm('Delete this mapping?')">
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
