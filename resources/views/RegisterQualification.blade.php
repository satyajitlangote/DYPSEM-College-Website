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
    <span>Register Qualification Master</span>
  </div>

  <div class="card">
    <h2>Register Qualification Master</h2>

    <form method="POST"
          action="{{ isset($qualification)
                    ? route('registerQualification.update', $qualification->QualDetailID)
                    : route('registerQualification.store') }}">
      @csrf
      @if(isset($qualification))
        @method('PUT')
      @endif

      <div class="form-grid">
        <div>
          <label>Department ID *</label>
          <input type="number" name="DepartmentID"
                 value="{{ old('DepartmentID', $qualification->DepartmentID ?? '') }}" required>
        </div>

        <div>
          <label>Register ID *</label>
          <input type="number" name="RegisterID"
                 value="{{ old('RegisterID', $qualification->RegisterID ?? '') }}" required>
        </div>

        <div>
          <label>Qualification Type</label>
          <input type="text" name="QualType"
                 value="{{ old('QualType', $qualification->QualType ?? '') }}">
        </div>

        <div>
          <label>Board / University</label>
          <input type="text" name="BoardUniversity"
                 value="{{ old('BoardUniversity', $qualification->BoardUniversity ?? '') }}">
        </div>

        <div>
          <label>University Name</label>
          <input type="text" name="UniversityName"
                 value="{{ old('UniversityName', $qualification->UniversityName ?? '') }}">
        </div>

        <div>
          <label>Passing Year</label>
          <input type="number" name="PassingYear"
                 value="{{ old('PassingYear', $qualification->PassingYear ?? '') }}">
        </div>

        <div>
          <label>Grade</label>
          <input type="text" name="Grade"
                 value="{{ old('Grade', $qualification->Grade ?? '') }}">
        </div>

        <div>
          <label>Section Number</label>
          <input type="text" name="SectionNumber"
                 value="{{ old('SectionNumber', $qualification->SectionNumber ?? '') }}">
        </div>

        <div>
          <label>Display Status *</label>
          <select name="DisplayStat" required>
            <option value="1"
              {{ old('DisplayStat', $qualification->DisplayStat ?? '1') == 1 ? 'selected' : '' }}>Yes</option>
            <option value="0"
              {{ old('DisplayStat', $qualification->DisplayStat ?? '1') == 0 ? 'selected' : '' }}>No</option>
          </select>
        </div>

        <div>
          <label>Display Sequence No</label>
          <input type="number" name="DispSeqNo"
                 value="{{ old('DispSeqNo', $qualification->DispSeqNo ?? '') }}">
        </div>

        @if(!isset($qualification))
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
            <input type="text" name="CreatedByMac"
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
            <input type="text" name="ModifiedByMac"
                   value="{{ old('ModifiedByMac') }}" required>
          </div>
        @endif
      </div>

      <div class="actions">
        <button type="submit" class="btn btn-success">
          {{ isset($qualification) ? 'Update' : 'Add' }}
        </button>
        <a href="{{ route('registerQualification.index') }}" class="btn btn-muted">Clear</a>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="table-head">
      <h2>Qualification List</h2>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Register</th>
          <th>Type</th>
          <th>University</th>
          <th>Year</th>
          <th>Grade</th>
          <th>Display</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($qualifications as $q)
        <tr>
          <td>{{ $q->QualDetailID }}</td>
          <td>{{ $q->RegisterID }}</td>
          <td>{{ $q->QualType ?? '-' }}</td>
          <td>{{ $q->UniversityName ?? '-' }}</td>
          <td>{{ $q->PassingYear ?? '-' }}</td>
          <td>{{ $q->Grade ?? '-' }}</td>
          <td>{{ $q->DisplayStat == 1 ? 'Yes' : 'No' }}</td>
          <td>
            <a class="btn btn-primary"
               href="{{ route('registerQualification.edit', $q->QualDetailID) }}">Edit</a>

            <form action="{{ route('registerQualification.destroy', $q->QualDetailID) }}"
                  method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger"
                      onclick="return confirm('Delete this record?')">Delete</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>
  </div>

</div>
@endsection
