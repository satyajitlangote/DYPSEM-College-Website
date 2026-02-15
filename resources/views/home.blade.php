<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/admin.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="{{asset('css/pages.css')}}">
</head>
<body>


    <div class="page-container">
     <aside class="sidebar" role="navigation">
      <div class="brand">
        <div class="brand-logo">
          <!-- using uploaded image as logo -->
          <img src="{{asset('images/dyp_pic.png')}}" alt="logo">
        </div>
        <div>
          <!-- <h1>LOREM IPSUM</h1> -->
          <!-- <div class="small muted">Admin Panel</div> -->
        </div>
      </div>
      <div class="profile">
        <div class="avatar"><img src="{{asset('d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png')}}" alt="avatar"></div>
        <div class="meta">
          <div style="font-weight:700">Admin Name</div>
          <div class="small muted">Graphic Designer</div>
        </div>
      </div>

      <nav class="nav" aria-label="Main navigation">
        <a href="index.html" ><i class="fa fa-tachometer-alt"></i>Dashboard</a>
        <!-- <a href="#chart"><i class="fa fa-chart-line"></i>Chart</a> -->
        <!-- <a href="#apps"><i class="fa fa-th-large"></i>Apps</a> -->
        <a href="new.html"><i class="fa fa-edit"></i>Form</a>
        <!-- <a href="#maps"><i class="fa fa-map-marker-alt"></i>Maps</a> -->
        <a href="#email"><i class="fa fa-envelope"></i>Email</a>
        <a href="#setting"><i class="fa fa-cog"></i>Setting</a>
        <div style="margin-top:18px">
          <div class="small muted">Pages</div>
          <a href="home.html"  class="active">- Home Page</a>
          <a href="#" class="submenu">- Lorem ipsum 2</a>
          <a href="#" class="submenu">- Lorem ipsum 3</a>
        </div>
      </nav>
    </aside>


     <div class="topbar">
        <button class="hamburger" id="hamburgerBtn">
  <i class="fa fa-bars"></i>
</button>

        <div class="search">
          <i class="fa fa-search"></i>
          <input type="search" placeholder="Search">
        </div>
        <div class="actions">
          <button class="icon-btn" title="Notifications"><i class="fa fa-bell"></i></button>
          <button class="icon-btn" title="Settings"><i class="fa fa-gear"></i></button>
          <div class="icon-btn" style="display:flex;align-items:center;gap:8px"><img src="{{asset('d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png')}}" alt="me" style="width:32px;height:32px;border-radius:50%"> <span class="small">Admin</span></div>
        </div>
      </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Admin — Forms, Table & Form Wizard</h2>
      <div class="small-muted">Single file demo • Responsive</div>
    </div>

    <div class="main-content">

   
<div class="admin-container">
    <h1 class="admin-title">Home Admin Panel</h1>

    <form class="admin-form">

        <!-- Banner Section -->
        <div class="form-section" id="1">
            <h2>🎬 Main Banner</h2>

            <label>Banner Title</label>
            <input type="text" placeholder="Welcome to DYPSEM">

            <label>Banner Description</label>
            <textarea placeholder="Short description..."></textarea>

            <label>Background Video URL</label>
            <input type="text" placeholder="https://...">

            <button class="section-save-btn" type="button">Save Banner</button>
        </div>

        <!-- Services Section -->
        <div class="form-section">
            <h2>🧩 Services Section</h2>

            <label>Service 1 Title</label>
            <input type="text">

            <label>Service 1 Description</label>
            <textarea></textarea>

            <label>Service 1 Icon</label>
            <input type="file">

            <hr>

            <label>Service 2 Title</label>
            <input type="text">

            <label>Service 2 Description</label>
            <textarea></textarea>

            <label>Service 2 Icon</label>
            <input type="file">

            <button class="section-save-btn" type="button">Save Services</button>
        </div>

        <!-- About Section -->
        <div class="form-section" >
            <h2>🏫 About College</h2>

            <label>About Title</label>
            <input type="text">

            <label>About Paragraph</label>
            <textarea rows="4"></textarea>

            <label>College Image</label>
            <input type="file">

            <button class="section-save-btn" type="button">Save About Section</button>
        </div>

        <!-- Highlights -->
        <div class="form-section">
            <h2>⭐ Campus Highlights</h2>

            <label>Highlight Title</label>
            <input type="text">

            <label>Highlight Icon</label>
            <input type="file">

            <button class="section-save-btn" type="button">Save Highlights</button>
        </div>

        <!-- Scholarship Section -->
        <div class="form-section">
            <h2>🎓 Scholarship Section</h2>

            <label>Scholarship Title</label>
            <input type="text">

            <label>Scholarship Description</label>
            <textarea></textarea>

            <label>Scholarship Image</label>
            <input type="file">

            <label>Awarded Students Count</label>
            <input type="number">

            <button class="section-save-btn" type="button">Save Scholarship</button>
        </div>

        <!-- Notice Section -->
        <div class="form-section">
            <h2>🔔 Notice Section</h2>

            <label>Notice Title</label>
            <input type="text">

            <label>Notice Description</label>
            <textarea></textarea>

            <button class="section-save-btn" type="button">Save Notice</button>
        </div>

    </form>
</div>

</div>


    </div>

<script>
// Sidebar dropdown toggle
document.querySelectorAll(".submenu > a").forEach(button => {
    button.addEventListener("click", () => {
        const submenu = button.parentElement.querySelector(".submenu-list");
        submenu.classList.toggle("show");
        button.querySelector(".arrow").classList.toggle("rotate");
    });
});
</script>

</body>
</html>