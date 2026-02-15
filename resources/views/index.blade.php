<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard Template</title>
  <link rel="preconnect" href="asset('https://fonts.googleapis.com')">
  <link rel="preconnect" href="asset('https://fonts.gstatic.com')" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
  <link rel="stylesheet" href="{{url('css/admin.css')}}">
  <link rel="stylesheet" href="{{asset('css/fontawesome.min.css')}}">
  <!-- <style>
    :root{
      --sidebar:#0e8a7a;
      --sidebar-dark:#0b6b60;
      --accent:#f6b042;
      --muted:#8a9199;
      --bg:#f3f5f6;
      --card:#ffffff;
      --panel-shadow: 0 6px 18px rgba(15,23,42,0.08);
      font-family: 'Inter',system-ui,Segoe UI,Roboto,'Helvetica Neue',Arial;
    }
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#eceff1 0%, #f7f9fa 100%);color:#223;}

    /* Layout */
    .app{display:flex;min-height:100vh}
    .sidebar{width:260px;background:var(--sidebar);color:#fff;padding:28px 20px;position:sticky;top:0;height:100vh}
    .brand{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .brand-logo{width:56px;height:56px;border-radius:8px;background:#fff;overflow:hidden;display:flex;align-items:center;justify-content:center}
    .brand-logo img{width:100%;height:100%;object-fit:cover}
    .brand h1{font-size:18px;margin:0;font-weight:700}
    .profile{display:flex;align-items:center;gap:12px;padding:12px;border-radius:10px;background:rgba(255,255,255,0.05);margin-bottom:18px}
    .profile .avatar{width:48px;height:48px;border-radius:50%;overflow:hidden;border:2px solid rgba(255,255,255,0.12)}
    .profile .meta{font-size:13px}
    .nav{margin-top:14px}
    .nav a{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:8px;color:rgba(255,255,255,0.95);text-decoration:none;margin-bottom:6px}
    .nav a.active,.nav a:hover{background:var(--sidebar-dark)}
    .nav a i{width:22px;text-align:center}
    .submenu{padding-left:28px;font-size:13px;display:block;color:rgba(255,255,255,0.85)}

    /* Content */
    .main{flex:1;padding:22px 28px}
    .topbar{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:18px}
    .search{flex:1;display:flex;align-items:center;background:var(--card);padding:10px;border-radius:10px;box-shadow:var(--panel-shadow);max-width:720px}
    .search input{border:0;outline:0;font-size:14px;margin-left:10px;width:100%;background:transparent}
    .actions{display:flex;align-items:center;gap:12px}
    .icon-btn{background:var(--card);padding:10px;border-radius:10px;box-shadow:var(--panel-shadow);cursor:pointer}
    .grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
    .col-4{grid-column:span 4}
    .col-8{grid-column:span 8}
    .col-12{grid-column:span 12}

    .card{background:var(--card);padding:16px;border-radius:10px;box-shadow:var(--panel-shadow)}
    .kpi{display:flex;align-items:center;justify-content:space-between}
    .kpi .value{font-size:28px;font-weight:700}
    .kpi .label{color:var(--muted);font-size:13px}

    /* Activity */
    .chart-holder{height:220px}

    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;text-align:left;border-bottom:1px solid #eef2f6;font-size:13px}
    th{font-weight:600;color:#394149}

    /* Responsive */
    @media (max-width:900px){.sidebar{display:none}.grid{grid-template-columns:repeat(6,1fr)}.col-4{grid-column:span 6}.col-8{grid-column:span 6}}

    /* small helpers */
    .muted{color:var(--muted)}
    .small{font-size:12px}
    .pill{display:inline-block;padding:6px 10px;border-radius:999px;font-weight:600}

    /* footer */
    footer{padding:18px;text-align:center;color:var(--muted);font-size:13px}


    /* =====================================================
   COMMON ADMIN COLOR OVERRIDE (NO STRUCTURE CHANGE)
   ===================================================== */

/* Global font & background */
body{
  font-family: 'Inter', system-ui, Segoe UI, Roboto, Arial !important;
  background: linear-gradient(180deg,#eceff1 0%, #f7f9fa 100%) !important;
  color:#223;
}

/* ---------- Sidebar ---------- */
.sidebar{
  background:#0e8a7a !important;
  box-shadow:0 6px 18px rgba(15,23,42,.15);
}

.sidebar a,
.nav a,
.nav-menu a{
  color:rgba(255,255,255,.95) !important;
}

.sidebar a:hover,
.nav a:hover,
.nav-menu a:hover{
  background:#0b6b60 !important;
}

/* Active menu item */
.nav a.active,
.nav-menu a.active{
  background:#0b6b60 !important;
  color:#fff !important;
  font-weight:600;
}

/* ---------- Cards ---------- */
.card{
  background:#ffffff !important;
  border:none !important;
  border-radius:12px !important;
  box-shadow:0 6px 18px rgba(15,23,42,.08) !important;
}

/* ---------- Headings ---------- */
h1,h2,h3,h4,h5{
  font-weight:700;
}

/* ---------- Muted text ---------- */
.muted,
.text-muted,
.small-muted{
  color:#8a9199 !important;
}

/* ---------- Buttons ---------- */
.btn-primary{
  background:#0e8a7a !important;
  border-color:#0e8a7a !important;
}

.btn-primary:hover{
  background:#0b6b60 !important;
  border-color:#0b6b60 !important;
}

/* ---------- Forms ---------- */
.form-control,
.form-select{
  border-radius:8px;
}

.form-control:focus,
.form-select:focus{
  border-color:#0e8a7a !important;
  box-shadow:0 0 0 .15rem rgba(14,138,122,.25) !important;
}

/* ---------- Tables ---------- */
table th{
  font-weight:600;
  color:#394149;
}

/* ---------- Wizard steps ---------- */
.wizard-step.active{
  background:linear-gradient(90deg,#0e8a7a,#f6b042) !important;
  color:#fff !important;
}

  </style> -->
</head>
<body>
  <div class="overlay" id="overlay"></div>


  <div class="app">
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
        <div class="avatar"><img src="{{asset('/mnt/data/d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png')}}" alt="avatar"></div>
        <div class="meta">
          <div style="font-weight:700">Admin Name</div>
          <div class="small muted">Graphic Designer</div>
        </div>
      </div>

      <nav class="nav" aria-label="Main navigation">
        <a href="#" class="active"><i class="fa fa-tachometer-alt"></i>Dashboard</a>
        <!-- <a href="#chart"><i class="fa fa-chart-line"></i>Chart</a> -->
        <!-- <a href="#apps"><i class="fa fa-th-large"></i>Apps</a> -->
        <a href="new.html"><i class="fa fa-edit"></i>Form</a>
        <!-- <a href="#maps"><i class="fa fa-map-marker-alt"></i>Maps</a> -->
        <a href="#email"><i class="fa fa-envelope"></i>Email</a>
        <a href="#setting"><i class="fa fa-cog"></i>Setting</a>
        <div style="margin-top:18px">
          <div class="small muted">Pages</div>
          <a href="home.html" class="submenu">- Home Page</a>
          <a href="#" class="submenu">- Lorem ipsum 2</a>
          <a href="#" class="submenu">- Lorem ipsum 3</a>
        </div>
      </nav>
    </aside>

    <main class="main" style="padding-top: 20px;">
      <div class="topbar" style="padding-left: 20px;">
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
          <div class="icon-btn" style="display:flex;align-items:center;gap:8px"><img src="{{asset('/mnt/data/d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png')}}" alt="me" style="width:32px;height:32px;border-radius:50%"> <span class="small">Admin</span></div>
        </div>
      </div>

      <section class="grid">
        <div class="card col-4">
          <div class="kpi">
            <div>
              <div class="label small">Visitors</div>
              <div class="value">1,234 <span class="small muted">↑ 3%</span></div>
            </div>
            <i class="fa fa-user fa-2x muted"></i>
          </div>
        </div>

        <div class="card col-4">
          <div class="kpi">
            <div>
              <div class="label small">Monthly Sales</div>
              <div class="value">2,470 <span class="small muted">↑ 6%</span></div>
            </div>
            <i class="fa fa-dollar-sign fa-2x muted"></i>
          </div>
        </div>

        <div class="card col-4">
          <div class="kpi">
            <div>
              <div class="label small">Registered Users</div>
              <div class="value">1.2M <span class="small muted">↑ 2%</span></div>
            </div>
            <i class="fa fa-users fa-2x muted"></i>
          </div>
        </div>

        <div class="card col-8">
          <h3 style="margin:0 0 8px 0">User Activity</h3>
          <div class="chart-holder"><canvas id="lineChart"></canvas></div>
        </div>

        <div class="card col-4">
          <h3 style="margin:0 0 8px 0">Page Views</h3>
          <div class="chart-holder"><canvas id="barChart"></canvas></div>
        </div>

        <div class="card col-4">
          <h3 style="margin:0 0 8px 0">Recent Activities</h3>
          <ul style="margin:0;padding:0;list-style:none;font-size:13px">
            <li style="padding:8px 0;border-bottom:1px solid #f0f3f6"><strong>Order #1024</strong><div class="small muted">Completed 3 hrs ago</div></li>
            <li style="padding:8px 0;border-bottom:1px solid #f0f3f6"><strong>New User</strong><div class="small muted">Signed up 5 hrs ago</div></li>
            <li style="padding:8px 0;border-bottom:1px solid #f0f3f6"><strong>Server Backup</strong><div class="small muted">2 days ago</div></li>
          </ul>
        </div>

        <div class="card col-8">
          <h3 style="margin:0 0 8px 0">Reports & Table</h3>
          <table>
            <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td>Ravi Kumar</td><td>ravi@example.com</td><td>Editor</td><td><span class="pill" style="background:#e6ffef;color:#0b6b60">Active</span></td></tr>
              <tr><td>Sneha Patil</td><td>sneha@example.com</td><td>Author</td><td><span class="pill" style="background:#fff3cd;color:#8a6700">Pending</span></td></tr>
              <tr><td>Akash Shah</td><td>akash@example.com</td><td>Subscriber</td><td><span class="pill" style="background:#ffeef0;color:#b8445a">Banned</span></td></tr>
            </tbody>
          </table>
        </div>

        <div class="card col-12">
          <h3 style="margin:0 0 8px 0">Tasks / Notes</h3>
          <div style="display:flex;gap:12px;flex-wrap:wrap">
            <textarea id="note" placeholder="Add a quick note..." style="flex:1;min-height:72px;padding:12px;border-radius:8px;border:1px solid #e6eef3"></textarea>
            <div style="min-width:220px">
              <div style="display:flex;align-items:center;justify-content:space-between"><strong>Calendar</strong><button id="addNote" class="pill" style="background:var(--accent);color:#fff;border:none;cursor:pointer">Save</button></div>
              <div style="margin-top:10px;background:#fcfcfd;padding:10px;border-radius:8px;border:1px solid #eef3f6">Nov 2025 calendar placeholder</div>
            </div>
          </div>
        </div>

      </section>

      <footer>Designed &middot; Admin Template Demo</footer>
    </main>
  </div>

  <script>
    // Basic charts using Chart.js
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    const lineChart = new Chart(lineCtx, {
      type: 'line',
      data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul'],
        datasets:[{label:'Visitors',data:[30,45,28,60,55,70,88],tension:0.35,fill:true,backgroundColor:'rgba(15,138,122,0.08)',borderColor:'#0e8a7a',pointRadius:4}]
      },
      options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
    });

    const barCtx = document.getElementById('barChart').getContext('2d');
    const barChart = new Chart(barCtx, {
      type:'bar',
      data:{labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],datasets:[{label:'Pageviews',data:[120,150,100,170,180,140,190]}]},
      options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
    });

    // Simple interactivity
    document.getElementById('addNote').addEventListener('click',()=>{
      const note = document.getElementById('note').value.trim();
      if(!note){alert('Write a quick note first');return}
      alert('Saved note: '+note);
      document.getElementById('note').value='';
    });

    // keyboard shortcut: press "/" to focus search
    document.addEventListener('keydown',e=>{if(e.key==='/' && document.activeElement.tagName!=='INPUT' && document.activeElement.tagName!=='TEXTAREA'){e.preventDefault();document.querySelector('.search input').focus();}})

    // small utility functions to simulate admin features
    window.adminApi = {
      getNotifications:()=>[{id:1,title:'Server load high',time:'2h'},{id:2,title:'New signup',time:'5h'}],
      fetchUsers:()=>Promise.resolve([{name:'Ravi',email:'ravi@example.com'}])
    }

  const hamburger = document.getElementById('hamburgerBtn');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('overlay');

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
