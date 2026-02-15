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
    <a href="{{ route('home') }}">Home</a>
    <span>/</span>
    <span>Designation Master</span>
  </div>

  <div class="card">
    <h2>Designation Master</h2>

    <form method="POST"
          action="{{ isset($designation)
                    ? route('designationMaster.update', $designation->DesignationID)
                    : route('designationMaster.store') }}">
      @csrf
      @if(isset($designation))
        @method('PUT')
      @endif

      <div class="form-grid">
        <div>
          <label>Designation Name *</label>
          <input name="DesignationName"
                 value="{{ old('DesignationName', $designation->DesignationName ?? '') }}"
                 required>
        </div>

        <div>
          <label>Level</label>
          <input type="number" name="Level"
                 value="{{ old('Level', $designation->Level ?? '') }}">
        </div>

        <div class="full">
          <label>Description</label>
          <input name="Description"
                 value="{{ old('Description', $designation->Description ?? '') }}">
        </div>

        @if(!isset($designation))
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
          {{ isset($designation) ? 'Update' : 'Add' }}
        </button>
        <a href="{{ route('designationMaster.index') }}" class="btn btn-muted">Clear</a>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="table-head">
      <h2>Designation List</h2>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Designation</th>
          <th>Level</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($designations as $d)
        <tr>
          <td>{{ $d->DesignationID }}</td>
          <td>{{ $d->DesignationName }}</td>
          <td>{{ $d->Level ?? '-' }}</td>
          <td>{{ $d->Description ?? '-' }}</td>
          <td>
            <a class="btn btn-primary"
               href="{{ route('designationMaster.edit', $d->DesignationID) }}">Edit</a>

            <form action="{{ route('designationMaster.destroy', $d->DesignationID) }}"
                  method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger"
                      onclick="return confirm('Delete this designation?')">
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
