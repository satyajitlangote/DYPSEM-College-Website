@extends('layouts.admin')

@section('content')
<div class="container">

  @if(session('success'))
    <div style="color:green; margin-bottom:10px;">
      {{ session('success') }}
    </div>
  @endif

  <!-- Page Path -->
  <div class="page-path">
    <i class="fa fa-home"></i>
    <a href="{{ url('/') }}">Home</a>
    <span>/</span>
    <span>Institute Master</span>
  </div>

  <!-- FORM CARD -->
  <div class="card">
    <h2>Institute Master</h2>

    <form method="POST"
          action="{{ isset($institute)
                    ? route('instituteMaster.update', $institute->InstituteID)
                    : route('instituteMaster.store') }}">
      @csrf
      @if(isset($institute))
        @method('PUT')
      @endif

      <div class="form-grid">
        <div>
          <label>Institute Name *</label>
          <input name="InstituteName"
                 value="{{ old('InstituteName', $institute->InstituteName ?? '') }}" required>
        </div>

        <div>
          <label>Address Line 1</label>
          <input name="AddressLine1"
                 value="{{ old('AddressLine1', $institute->AddressLine1 ?? '') }}">
        </div>

        <div>
          <label>Address Line 2</label>
          <input name="AddressLine2"
                 value="{{ old('AddressLine2', $institute->AddressLine2 ?? '') }}">
        </div>

        <div>
          <label>Address Line 3</label>
          <input name="AddressLine3"
                 value="{{ old('AddressLine3', $institute->AddressLine3 ?? '') }}">
        </div>

        <div>
          <label>City</label>
          <input name="City"
                 value="{{ old('City', $institute->City ?? '') }}">
        </div>

        <div>
          <label>State</label>
          <input name="State"
                 value="{{ old('State', $institute->State ?? '') }}">
        </div>

        <div>
          <label>Pincode</label>
          <input name="Pincode"
                 value="{{ old('Pincode', $institute->Pincode ?? '') }}">
        </div>

        <div>
          <label>Email</label>
          <input type="email" name="Email"
                 value="{{ old('Email', $institute->Email ?? '') }}">
        </div>

        <div>
          <label>Phone</label>
          <input name="Phone"
                 value="{{ old('Phone', $institute->Phone ?? '') }}">
        </div>

        <div>
          <label>Website</label>
          <input name="Website"
                 value="{{ old('Website', $institute->Website ?? '') }}">
        </div>

        <div>
          <label>Established Year</label>
          <input type="number" name="EstablishedYear"
                 value="{{ old('EstablishedYear', $institute->EstablishedYear ?? '') }}">
        </div>

        <div>
          <label>Affiliation</label>
          <input name="Affiliation"
                 value="{{ old('Affiliation', $institute->Affiliation ?? '') }}">
        </div>

        <div class="full">
          <label>Copyright Description</label>
          <textarea name="CopyrightDescription">{{ old('CopyrightDescription', $institute->CopyrightDescription ?? '') }}</textarea>
        </div>

        @if(!isset($institute))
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
          {{ isset($institute) ? 'Update' : 'Add' }}
        </button>
        <a href="{{ route('instituteMaster.index') }}" class="btn btn-muted">Clear</a>
      </div>
    </form>
  </div>

  <!-- TABLE CARD -->
  <div class="card">
    <div class="table-head">
      <h2>Institute List</h2>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>City</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($institutes as $inst)
        <tr>
          <td>{{ $inst->InstituteID }}</td>
          <td>{{ $inst->InstituteName }}</td>
          <td>{{ $inst->City ?? '-' }}</td>
          <td>{{ $inst->Email ?? '-' }}</td>
          <td>{{ $inst->Phone ?? '-' }}</td>
          <td>
            <a class="btn btn-primary"
               href="{{ route('instituteMaster.edit', $inst->InstituteID) }}">Edit</a>

            <form action="{{ route('instituteMaster.destroy', $inst->InstituteID) }}"
                  method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn btn-danger"
                      onclick="return confirm('Delete this institute?')">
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
