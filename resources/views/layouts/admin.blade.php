<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ url('css/admin.css') }}">
    <link rel="stylesheet" href="{{ url('css/Form.css') }}">
    <link rel="stylesheet"
         // href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">//
</head>
<body>
<div class="overlay" id="overlay"></div>

<div class="app">
    <aside class="sidebar" role="navigation">
        <div class="brand">
            <div class="brand-logo">
                <img src="{{ url('images/dyp_pic.png') }}" alt="logo">
            </div>
        </div>

        <div class="profile">
            <div class="avatar">
                <img src="{{ url('images/avatar.png') }}" alt="avatar">
            </div>
            <div class="meta">
                <div style="font-weight:700">Admin Name</div>
                <div class="small muted">Admin Panel</div>
            </div>
        </div>

        <nav class="nav" aria-label="Main navigation">
            <a href="#"><i class="fa fa-tachometer-alt"></i>Dashboard</a>
            <a href="{{ url('/class-master') }}"><i class="fa fa-users"></i>Class</a>
            <a href="{{ url('/department-master') }}"><i class="fa fa-building"></i>Department</a>
            <a href="{{ url('/designation-master') }}"><i class="fa fa-user-tie"></i>Designation</a>
            <a href="{{ url('/institute-master') }}"><i class="fa fa-school"></i>Institute</a>
            <a href="{{ url('/regdept-master') }}"><i class="fa fa-layer-group"></i>RegDept</a>
            <a href="{{ url('/register-master') }}"><i class="fa fa-user-plus"></i>Register</a>
            <a href="{{ url('/register-qualification') }}"><i class="fa fa-graduation-cap"></i>Qualification</a>
            <a href="{{ url('/role-master') }}"><i class="fa fa-id-badge"></i>Role</a>
        </nav>
    </aside>

    <main class="main" style="padding-top:20px;">
        <div class="topbar" style="padding-left:20px;">
            <button class="hamburger" id="hamburgerBtn">
                <i class="fa fa-bars"></i>
            </button>
            <div class="actions">
                <button class="icon-btn"><i class="fa fa-bell"></i></button>
                <button class="icon-btn"><i class="fa fa-gear"></i></button>
            </div>
        </div>

        @yield('content')
    </main>
</div>

<script>
const hamburger = document.getElementById('hamburgerBtn');
const sidebar   = document.querySelector('.sidebar');
const overlay   = document.getElementById('overlay');

hamburger?.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
});

overlay?.addEventListener('click', () => {
    sidebar.classList.remove('active');
    overlay.classList.remove('active');
});
</script>
</body>
</html>
