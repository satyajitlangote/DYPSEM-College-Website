{{-- resources/views/RoleMaster.blade.php --}}
@extends('layouts.admin')


@section('content')
<div class="overlay" id="overlay"></div>

<div class="app">
  {{-- SIDEBAR – keep as‑is or move to layout --}}
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-logo">
        <img src="{{ url('images/dyp_pic.png') }}" alt="logo">
      </div>
    </div>

    <div class="profile">
      <div class="avatar">
        <img src="{{ url('images/dyp_pic.png') }}" alt="admin">
      </div>
      <div class="meta">
        <div style="font-weight:700">Admin</div>
        <div class="small muted">Administrator</div>
      </div>
    </div>

    <nav class="nav">
      <a href="{{ url('/dashboard') }}"><i class="fa fa-tachometer-alt"></i>Dashboard</a>
      <a href="#"><i class="fa fa-university"></i>Institute Master</a>
      <a href="{{ route('role.master') }}" class="active"><i class="fa fa-user-shield"></i>Role Master</a>
      <a href="#"><i class="fa fa-cog"></i>Settings</a>
    </nav>
  </aside>

  <main class="main">
    <div class="topbar">
      <button class="hamburger" id="hamburgerBtn"><i class="fa fa-bars"></i></button>

      <div class="search">
        <i class="fa fa-search"></i>
        <input type="search" placeholder="Search">
      </div>

      <div class="actions">
        <button class="icon-btn"><i class="fa fa-bell"></i></button>
        <button class="icon-btn"><i class="fa fa-gear"></i></button>
      </div>
    </div>

    <div class="container">

      {{-- Page Path --}}
      <div class="page-path">
        <i class="fa fa-home"></i>
        <a href="{{ url('/') }}">Home</a>
        <span>/</span>
        <span>Role Master</span>
      </div>

      {{-- Flash message --}}
      @if(session('success'))
        <div style="color:green; margin-bottom:10px;">
          {{ session('success') }}
        </div>
      @endif

      {{-- ================= FORM CARD ================= --}}
      <div class="card">
        <h2>Role Master</h2>

        <form method="POST"
              action="{{ isset($role) ? route('role.update', $role->RoleID) : route('role.store') }}">
          @csrf
          @if(isset($role))
            @method('PUT')
          @endif

          <div class="form-grid">
            {{-- Role Name --}}
            <div>
              <label>Role Name *</label>
              <input type="text" name="RoleName"
                     value="{{ old('RoleName', $role->RoleName ?? '') }}" required>
              @error('RoleName')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>

            {{-- Role Description --}}
            <div class="full">
              <label>Role Description</label>
              <textarea name="RoleDescription">{{ old('RoleDescription', $role->RoleDescription ?? '') }}</textarea>
            </div>

            {{-- Created / Modified fields --}}
            @if(!isset($role))
              <div>
                <label>Created By User *</label>
                <input type="number" name="AddUser" value="{{ old('AddUser') }}" required>
              </div>

              <div>
                <label>Created By MAC *</label>
                <input type="text" name="AddMac" value="{{ old('AddMac') }}" required>
              </div>
            @else
              <div>
                <label>Modified By User *</label>
                <input type="number" name="ModUser" value="{{ old('ModUser') }}" required>
              </div>

              <div>
                <label>Modified By MAC *</label>
                <input type="text" name="ModMac" value="{{ old('ModMac') }}" required>
              </div>
            @endif

          </div>

          <div class="actions">
            <button type="submit" class="btn btn-success">
              {{ isset($role) ? 'Update' : 'Add' }}
            </button>

            <a href="{{ route('role.master') }}" class="btn btn-muted">Clear</a>
          </div>
        </form>
      </div>

      {{-- ================= TABLE CARD ================= --}}
      <div class="card">
        <h2>Role List</h2>

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Role Name</th>
              <th>Description</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          @foreach($roles as $r)
            <tr>
              <td>{{ $r->RoleID }}</td>
              <td>{{ $r->RoleName }}</td>
              <td>{{ $r->RoleDescription ?? '-' }}</td>
              <td>
                <a class="btn btn-primary"
                   href="{{ route('role.edit', $r->RoleID) }}">Edit</a>

                <form action="{{ route('role.delete', $r->RoleID) }}"
                      method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger"
                          onclick="return confirm('Delete this role?')">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>

        {{-- if you later use Laravel pagination:
        {{ $roles->links() }}
        --}}
      </div>

    </div>

    <footer>© 2025 Admin Dashboard</footer>
  </main>
</div>

{{-- Sidebar toggle JS (no local data array now) --}}
<script>
const hamburger = document.getElementById("hamburgerBtn");
const sidebar = document.querySelector(".sidebar");
const overlay = document.getElementById("overlay");

hamburger.onclick = () => {
  sidebar.classList.toggle("active");
  overlay.classList.toggle("active");
};
overlay.onclick = () => {
  sidebar.classList.remove("active");
  overlay.classList.remove("active");
};
</script>
@endsection
