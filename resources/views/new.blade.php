<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Forms + Pagination + Form Wizard (Single File)</title>

  <!-- Bootstrap for general UI (allowed) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">



<link rel="stylesheet" href="{{url('css/admin.css')}}">
  <!-- <style>
   /* ---------- Layout ---------- */
    body {
      background: #f6f8fa;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      margin: 0;
      padding-left: 260px; /* FIX: Prevent sidebar overlap */
    }

    .page-container {
      max-width: 1200px;
      margin: 24px auto;
      padding: 16px;
    }

    /* ---------- Sidebar ---------- */
    :root {
      --sidebar:#111827;
      --sidebar-hover:#1f2937;
      --text:#e5e7eb;
      --text-muted:#9ca3af;
      --active:#4f46e5;
    }

    .sidebar {
      width:260px;
      background:var(--sidebar);
      color:var(--text);
      padding:28px 22px;
      height:100vh;
      position:fixed;
      left:0; 
      top:0;
      display:flex;
      flex-direction:column;
      overflow-y:auto;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .brand { display:flex; align-items:center; gap:12px; margin-bottom:35px; }
    .profile { display:flex; align-items:center; gap:15px; padding:15px 0; border-bottom:1px solid #374151; margin-bottom:20px; }

    .nav-menu { display:flex; flex-direction:column; gap:5px; }
    .nav-menu a {
      padding:10px 14px;
      color:var(--text);
      text-decoration:none;
      border-radius:8px;
      display:flex;
      align-items:center;
      gap:10px;
      transition:0.2s;
    }
    .nav-menu a:hover { background:var(--sidebar-hover); }
    .nav-menu a.active { background:var(--active); color:white; font-weight:bold; }

    /* ---------- Main Grid ---------- */
    .main-grid {
      display: grid;
      gap: 20px;
    }

    @media (min-width: 1000px) {
      .main-grid {
        grid-template-columns: 2fr 1fr;
      }
    }

    /* ---------- Two Grid (default + horizontal forms) ---------- */
    .two-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    @media (max-width: 900px) {
      .two-grid {
        grid-template-columns: 1fr;
      }
    }

    /* FIXED missing dot in original code */
    .left-two-col {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    @media (max-width: 900px) {
      .left-two-col {
        grid-template-columns: 1fr;
      }
    }

    .card.equal { height:100%; }

    /* ---------- Wizard ---------- */
    .wizard {
      background:#fff;
      border-radius:8px;
      padding:18px;
      box-shadow:0 6px 20px rgba(20,20,40,0.06);
    }

    .wizard-steps {
      display:flex;
      gap:12px;
      flex-wrap:wrap;
      margin-bottom:18px;
    }

    .wizard-step {
      flex:1;
      min-width:110px;
      padding:10px;
      text-align:center;
      border-radius:8px;
      background:#f1f5f9;
      font-weight:600;
    }

    .wizard-step.active {
      background:linear-gradient(90deg,#4f46e5,#06b6d4);
      color:#fff;
    }

    .wiz-controls {
      display:flex;
      justify-content:space-between;
      flex-wrap:wrap;
      gap:8px;
    }

    /* ---------- Table Alignment ---------- */
    .table-card { overflow-x:auto; }
    .table thead th { position:sticky; top:0; background:#fff; }

    /* ---------- Validation ---------- */
    .invalid { border-color:#dc2626 !important; }
    .error-msg { color:#dc2626; font-size:.85rem; }

    /* ---------- Toggle Switch ---------- */
    .switch { position:relative; display:inline-block; width:46px; height:26px; }
    .switch input { display:none; }
    .slider {
      position:absolute; top:0; left:0; right:0; bottom:0;
      background:#e6e9ef; border-radius:20px;
    }
    .slider::before {
      content:""; position:absolute;
      width:20px; height:20px; top:3px; left:3px;
      background:#fff; border-radius:50%; transition:.2s;
    }
    .switch input:checked + .slider { background:linear-gradient(90deg,#4f46e5,#06b6d4); }
    .switch input:checked + .slider::before { transform:translateX(20px); }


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

  
 


  <div class="page-container">

    <aside class="sidebar" role="navigation">
      <div class="brand">
        <div class="brand-logo">
          <!-- using uploaded image as logo -->
        <img src="{{url('images/dyp_pic.png')}}" alt="logo">
        </div>
        <div>
          <!-- <h1>LOREM IPSUM</h1>
          <div class="small muted">Admin Panel</div> -->
        </div>
      </div>
      <div class="profile">
        <div class="avatar"><img src="/mnt/data/d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png" alt="avatar"></div>
        <div class="meta">
          <div style="font-weight:700">Admin Name</div>
          <div class="small muted">Graphic Designer</div>
        </div>
      </div>

      <nav class="nav" aria-label="Main navigation">
        <a href="index.html" ><i class="fa fa-tachometer-alt"></i>Dashboard</a>
        <!-- <a href="#chart"><i class="fa fa-chart-line"></i>Chart</a> -->
        <!-- <a href="#apps"><i class="fa fa-th-large"></i>Apps</a> -->
        <a href="new.html" class="active"><i class="fa fa-edit"></i>Form</a>
        <!-- <a href="#maps"><i class="fa fa-map-marker-alt"></i>Maps</a> -->
        <a href="#email"><i class="fa fa-envelope"></i>Email</a>
        <a href="#setting"><i class="fa fa-cog"></i>Setting</a>
        <div style="margin-top:18px">
          <div class="small muted">Pages</div>
          <a href="home.html" class="submenu">- Home page</a>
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
          <div class="icon-btn" style="display:flex;align-items:center;gap:8px"><img src="/mnt/data/d5b9baf3-234b-472d-8d44-6e8a1e7bfd0e.png" alt="me" style="width:32px;height:32px;border-radius:50%"> <span class="small">Admin</span></div>
        </div>
      </div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="mb-0">Admin — Forms, Table & Form Wizard</h2>
      <div class="small-muted">Single file demo • Responsive</div>
    </div>

    <!-- MAIN GRID: LEFT = Forms stack, RIGHT = Pagination Table (will also appear again at bottom) -->
    <div class="main-grid">

      <!-- LEFT: All forms stacked -->
      <div>

        <!-- TOP: Default + Horizontal side-by-side (50% each on wide screens) -->
        <div class="two-grid mb-3">
          <!-- Default Form -->
          <div class="card equal">
            <div class="card-body">
              <div class="section-title">
                <h5 class="mb-0">Default Form</h5>
                <!-- <small class="muted">basic stack inputs</small> -->
              </div>

              <form id="defaultForm" novalidate>
                <div class="mb-3">
                  <label class="form-label">Username</label>
                  <input type="text" class="form-control" id="dUsername" placeholder="Username" required>
                  <div class="error-msg" data-for="dUsername"></div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" id="dEmail" placeholder="email@domain.com" required>
                  <div class="error-msg" data-for="dEmail"></div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" class="form-control" id="dPass" placeholder="Password" required minlength="6">
                  <div class="error-msg" data-for="dPass"></div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Confirm Password</label>
                  <input type="password" class="form-control" id="dPass2" placeholder="Confirm Password" required>
                  <div class="error-msg" data-for="dPass2"></div>
                </div>

                <div class="form-check form-switch mb-3">
                  <label class="me-2">Newsletter</label>
                  <label class="switch">
                    <input type="checkbox" id="dSwitch">
                    <span class="slider"></span>
                  </label>
                  <small class="ms-2 small-muted">toggle for weekly newsletter</small>
                </div>

                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-primary" onclick="validateAndShow(event, 'defaultForm')">Submit</button>
                  <button type="reset" class="btn btn-outline-secondary">Reset</button>
                </div>
              </form>

            </div>
          </div>

          <!-- Horizontal Form -->
          <div class="card equal">
            <div class="card-body">
              <div class="section-title">
                <h5 class="mb-0">Horizontal Form</h5>
                <small class="muted">labels on left</small>
              </div>

              <form id="horizontalForm" class="row g-3 align-items-center" novalidate>
                <div class="col-12 row align-items-center">
                  <label class="col-sm-3 col-form-label">Username</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" id="hUser" placeholder="Username">
                  </div>
                </div>

                <div class="col-12 row align-items-center">
                  <label class="col-sm-3 col-form-label">Email</label>
                  <div class="col-sm-9">
                    <input type="email" class="form-control" id="hEmail" placeholder="Email">
                  </div>
                </div>

                <div class="col-12 row align-items-center">
                  <label class="col-sm-3 col-form-label">Mobile</label>
                  <div class="col-sm-9">
                    <input type="tel" class="form-control" id="hMobile" placeholder="+91 9876543210">
                  </div>
                </div>

                <div class="col-12 row align-items-center">
                  <label class="col-sm-3 col-form-label">Password</label>
                  <div class="col-sm-9">
                    <input type="password" class="form-control" id="hPass" placeholder="Password">
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="hRemember">
                    <label class="form-check-label">Remember me</label>
                  </div>
                </div>

                <div class="col-12 d-flex gap-2">
                  <button type="button" class="btn btn-primary" onclick="alert('Horizontal form submitted (demo)')">Submit</button>
                  <button type="reset" class="btn btn-light">Cancel</button>
                </div>
              </form>

            </div>
          </div>
        </div>

        <!-- BASIC INPUT GROUPS + CHECKBOX COLORS (stacked full width block) -->
        <div class="card mb-3">
          <div class="card-body">
            <div class="section-title">
              <h5 class="mb-0">Basic Input Groups</h5>
              <small class="muted">examples</small>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <div class="input-group mb-3">
                  <span class="input-group-text">@</span>
                  <input class="form-control" placeholder="username">
                </div>

                <div class="input-group mb-3">
                  <span class="input-group-text">$</span>
                  <input class="form-control" placeholder="Amount">
                  <span class="input-group-text">.00</span>
                </div>

                <div class="input-group">
                  <input class="form-control" placeholder="Search...">
                  <button class="btn btn-outline-primary" onclick="alert('Searching...')">Search</button>
                </div>
              </div>

              <div class="col-md-6">
                <p class="mb-2 small-muted">Checkbox colors & radios</p>

                <div class="mb-2">
                  <label class="form-check-label me-2 text-primary">
                    <input type="checkbox" class="form-check-input me-1" checked> Primary
                  </label>
                </div>

                <div class="mb-2">
                  <label class="form-check-label me-2 text-success">
                    <input type="checkbox" class="form-check-input me-1" checked> Success
                  </label>
                </div>

                <div class="mb-2">
                  <label class="form-check-label me-2 text-danger">
                    <input type="radio" name="rcolor" class="form-check-input me-1" checked> Danger
                  </label>
                </div>

                <div>
                  <label class="form-check-label me-2 text-warning">
                    <input type="radio" name="rcolor" class="form-check-input me-1"> Warning
                  </label>
                </div>

              </div>
            </div>
          </div>
        </div>

        <!-- HORIZONTAL TWO-COLUMN: Personal Info + Address (full width) -->
        <div class="card mb-3">
          <div class="card-body">
            <div class="section-title">
              <h5 class="mb-0">Personal & Address (Two Column)</h5>
              <small class="muted">full width responsive</small>
            </div>

            <form id="personalForm" class="row g-3" novalidate>
              <div class="col-md-6">
                <label class="form-label">First Name</label>
                <input type="text" class="form-control" id="pFirst" placeholder="First name" required>
                <div class="error-msg" data-for="pFirst"></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Last Name</label>
                <input type="text" class="form-control" id="pLast" placeholder="Last name">
              </div>

              <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select class="form-select" id="pGender">
                  <option>Male</option>
                  <option>Female</option>
                  <option>Other</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">DOB</label>
                <input type="date" class="form-control" id="pDOB">
              </div>

              <div class="col-md-6">
                <label class="form-label">Category</label>
                <select class="form-select">
                  <option>Category 1</option>
                  <option>Category 2</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label">Membership</label>
                <div class="d-flex gap-3 align-items-center">
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="mem" id="free" checked>
                    <label for="free" class="form-check-label">Free</label>
                  </div>
                  <div class="form-check">
                    <input type="radio" class="form-check-input" name="mem" id="pro">
                    <label for="pro" class="form-check-label">Professional</label>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <button type="button" class="btn btn-primary" onclick="validateAndShow(event,'personalForm')">Save Personal</button>
              </div>

            </form>
          </div>
        </div>

        <!-- FILE upload, range, time, number, textarea -->
        <div class="card mb-3">
          <div class="card-body">
            <div class="section-title">
              <h5 class="mb-0">Other Controls</h5>
              <small class="muted">file, range, time, textarea</small>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Upload Image</label>
                <input type="file" class="form-control" id="uploadImage" accept="image/*">
              </div>

              <div class="col-md-6">
                <label class="form-label">Select Time</label>
                <input type="time" class="form-control" id="selTime">
              </div>

              <div class="col-md-6">
                <label class="form-label">Range (volume)</label>
                <input type="range" class="form-range" min="0" max="100" id="rVolume" onchange="document.getElementById('rVal').textContent = this.value">
                <div class="small-muted">Value: <span id="rVal">50</span></div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Quantity</label>
                <input type="number" class="form-control" min="0" max="999" id="qty">
              </div>

              <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea class="form-control" rows="3" id="notes" placeholder="Add notes..."></textarea>
              </div>

            </div>

          </div>
        </div>

      </div> <!-- END LEFT -->

      <!-- RIGHT: Pagination Table (summary / live) -->
      <div>
        <div class="card table-card">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <h5 class="mb-0">Users Table</h5>
                <small class="muted">Client-side pagination demo</small>
              </div>
              <div>
                <input type="search" id="tblSearch" class="form-control form-control-sm" placeholder="Search" oninput="applyTableFilter()">
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-striped table-hover" id="dataTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- rows populated by JS -->
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
              <div class="small-muted" id="tableInfo">Showing 0 of 0</div>
              <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0" id="paginationControls">
                  <!-- pagination buttons by JS -->
                </ul>
              </nav>
            </div>

          </div>
        </div>

        <!-- small utility card -->
        <div class="card mt-3">
          <div class="card-body">
            <h6 class="mb-0">Table settings</h6>
            <div class="mt-2 d-flex gap-2">
              <select id="rowsPerPage" class="form-select form-select-sm" onchange="renderTable()">
                <option value="5">5 rows/page</option>
                <option value="10" selected>10 rows/page</option>
                <option value="20">20 rows/page</option>
              </select>
              <button class="btn btn-outline-secondary btn-sm" onclick="resetTable()">Reset</button>
            </div>
          </div>
        </div>

      </div> <!-- END RIGHT -->

    </div> <!-- END MAIN GRID -->

    <!-- ---------- Wizard + Pagination (end section) ---------- -->
    <div class="row mt-4 g-3">
      <div class="col-lg-7">
        <div class="wizard">
          <div class="wizard-steps" id="wizSteps">
            <div class="wizard-step active" data-step="1">Step 1 — Account</div>
            <div class="wizard-step" data-step="2">Step 2 — Details</div>
            <div class="wizard-step" data-step="3">Step 3 — Review</div>
          </div>

          <div class="wizard-content" id="wizContent">
            <!-- content injected by JS -->
            <form id="wizardForm" novalidate>
              <div data-wiz="1" class="wiz-panel">
                <div class="mb-3">
                  <label class="form-label">Username</label>
                  <input type="text" class="form-control" id="wUser" required>
                  <div class="error-msg" data-for="wUser"></div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" id="wEmail" required>
                  <div class="error-msg" data-for="wEmail"></div>
                </div>
              </div>

              <div data-wiz="2" class="wiz-panel" style="display:none">
                <div class="mb-3">
                  <label class="form-label">Full name</label>
                  <input type="text" class="form-control" id="wFull" required>
                  <div class="error-msg" data-for="wFull"></div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Phone</label>
                  <input type="tel" class="form-control" id="wPhone">
                </div>
              </div>

              <div data-wiz="3" class="wiz-panel" style="display:none">
                <h6>Review</h6>
                <div id="wizReview" class="small-muted">Preview your inputs before finish.</div>
              </div>
            </form>
          </div>

          <div class="wiz-controls">
            <div class="left">
              <button class="btn btn-light" id="wizBack" onclick="wizardPrev()" disabled>Back</button>
              <button class="btn btn-primary" id="wizNext" onclick="wizardNext()">Next</button>
            </div>
            <div>
              <button class="btn btn-outline-secondary" onclick="resetWizard()">Reset</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Right column: Another copy of the pagination table for convenience (or summary) -->
      <div class="col-lg-5">
        <div class="card">
          <div class="card-body">
            <h5 class="mb-0">Users Summary</h5>
            <p class="muted mb-3">Quick view (same data)</p>

            <div class="table-responsive" style="max-height:300px; overflow:auto;">
              <table class="table table-sm" id="summaryTable">
                <thead>
                  <tr><th>#</th><th>Name</th><th>Role</th></tr>
                </thead>
                <tbody>
                  <!-- injected by JS -->
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-end">
              <button class="btn btn-primary btn-sm" onclick="gotoFirstPage()">Go to first page</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div> <!-- page container -->

  <!-- ---------- JS ---------- -->
  <script>
    /********** Simple form validation helper (used for many forms) **********/
    function validateAndShow(e, formId) {
      e.preventDefault?.();
      const form = document.getElementById(formId);
      const inputs = form.querySelectorAll('[required]');
      let ok = true;
      inputs.forEach(inp => {
        const errDiv = form.querySelector('[data-for="'+inp.id+'"]');
        if (!inp.value || (inp.minLength && inp.value.length < inp.minLength)) {
          ok = false;
          inp.classList.add('invalid');
          if (errDiv) errDiv.textContent = 'This field is required' + (inp.minLength ? ' (min ' + inp.minLength + ' chars)' : '');
        } else {
          inp.classList.remove('invalid');
          if (errDiv) errDiv.textContent = '';
        }
      });

      // password confirmation special for default form
      if (formId === 'defaultForm') {
        const p1 = document.getElementById('dPass'), p2 = document.getElementById('dPass2');
        if (p1.value && p2.value && p1.value !== p2.value) {
          ok = false;
          p2.classList.add('invalid');
          const errDiv = form.querySelector('[data-for="dPass2"]');
          if (errDiv) errDiv.textContent = 'Passwords do not match';
        }
      }

      if (ok) {
        alert('Form "'+formId+'" validated (demo). You can submit to server from here.');
        form.reset();
      }
    }

    /********** Table data & client-side pagination **********/
    const sampleData = [];
    // generate sample users
    const roles = ['Admin','Editor','Member','Viewer'];
    for (let i=1;i<=67;i++){
      sampleData.push({
        id: i,
        name: 'User ' + i,
        email: 'user'+i+'@example.com',
        role: roles[i % roles.length],
        joined: new Date(2023 + (i%3), (i*3) % 12, (i*7)%28 + 1).toISOString().slice(0,10)
      });
    }

    let currentPage = 1;
    function rowsPerPageVal(){ return parseInt(document.getElementById('rowsPerPage').value || 10,10); }
    function getFilteredData(){
      const q = (document.getElementById('tblSearch').value || '').toLowerCase().trim();
      if (!q) return sampleData;
      return sampleData.filter(r => r.name.toLowerCase().includes(q) || r.email.toLowerCase().includes(q) || r.role.toLowerCase().includes(q));
    }

    function renderTable(){
      const data = getFilteredData();
      const rpp = rowsPerPageVal();
      const total = data.length;
      const totalPages = Math.max(1, Math.ceil(total / rpp));
      if (currentPage > totalPages) currentPage = totalPages;
      const start = (currentPage - 1) * rpp;
      const pageSlice = data.slice(start, start + rpp);

      const tbody = document.querySelector('#dataTable tbody');
      tbody.innerHTML = '';
      pageSlice.forEach((row, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = '<td>' + (start + idx + 1) + '</td>' +
                       '<td>' + row.name + '</td>' +
                       '<td>' + row.email + '</td>' +
                       '<td>' + row.role + '</td>' +
                       '<td>' + row.joined + '</td>';
        tbody.appendChild(tr);
      });

      document.getElementById('tableInfo').textContent = `Showing ${Math.min(total, start+1)} - ${Math.min(total, start + rpp)} of ${total}`;
      renderPagination(totalPages);
      renderSummary();
    }

    function renderPagination(totalPages) {
      const ul = document.getElementById('paginationControls');
      ul.innerHTML = '';
      const createLi = (label, cls, onClick) => {
        const li = document.createElement('li');
        li.className = 'page-item ' + (cls || '');
        const a = document.createElement('a');
        a.className = 'page-link';
        a.href = '#';
        a.onclick = (ev) => { ev.preventDefault(); onClick(); };
        a.textContent = label;
        li.appendChild(a);
        return li;
      };

      // Prev
      ul.appendChild(createLi('Prev', currentPage === 1 ? 'disabled' : '', () => { if (currentPage>1) { currentPage--; renderTable(); } }));

      // show up to 7 page buttons (smart)
      let start = Math.max(1, currentPage - 3);
      let end = Math.min(totalPages, start + 6);
      if (end - start < 6) start = Math.max(1, end - 6);

      for (let p = start; p <= end; p++){
        const cls = (p === currentPage) ? 'active' : '';
        ul.appendChild(createLi(p, cls, () => { currentPage = p; renderTable(); }));
      }

      // Next
      ul.appendChild(createLi('Next', currentPage === totalPages ? 'disabled' : '', () => { if (currentPage < totalPages) { currentPage++; renderTable(); } }));
    }

    function applyTableFilter(){ currentPage = 1; renderTable(); }
    function resetTable(){ document.getElementById('tblSearch').value=''; document.getElementById('rowsPerPage').value='10'; currentPage=1; renderTable(); }

    // summary small table
    function renderSummary(){
      const tbody = document.querySelector('#summaryTable tbody');
      tbody.innerHTML = '';
      for (let i=0;i<Math.min(8, sampleData.length); i++){
        const r = sampleData[i];
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${r.id}</td><td>${r.name}</td><td>${r.role}</td>`;
        tbody.appendChild(tr);
      }
    }
    function gotoFirstPage(){ currentPage = 1; renderTable(); window.scrollTo({top:0, behavior:'smooth'}); }

    /********** Wizard logic (3 steps) **********/
    let wizStep = 1;
    const maxWiz = 3;
    function setWizStep(n){
      wizStep = Math.max(1, Math.min(maxWiz, n));
      // toggle step classes
      document.querySelectorAll('.wizard-step').forEach(el=>{
        el.classList.toggle('active', parseInt(el.dataset.step,10) === wizStep);
      });
      // panels
      document.querySelectorAll('.wiz-panel').forEach(p=>{
        p.style.display = (parseInt(p.getAttribute('data-wiz'),10) === wizStep) ? 'block' : 'none';
      });

      // next/back button states
      document.getElementById('wizBack').disabled = (wizStep === 1);
      document.getElementById('wizNext').textContent = (wizStep === maxWiz) ? 'Finish' : 'Next';

      // if on review step, show summary
      if (wizStep === 3) updateWizReview();
    }

    function wizardNext(){
      if (!validateWizardStep(wizStep)) return;
      if (wizStep < maxWiz) setWizStep(wizStep + 1);
      else finishWizard();
    }
    function wizardPrev(){ if (wizStep>1) setWizStep(wizStep - 1); }

    function validateWizardStep(step){
      const form = document.getElementById('wizardForm');
      const panel = form.querySelector('[data-wiz="'+step+'"]');
      const reqs = panel.querySelectorAll('[required]');
      let ok = true;
      reqs.forEach(inp=>{
        const err = form.querySelector('[data-for="'+inp.id+'"]');
        if (!inp.value.trim()){
          ok=false; inp.classList.add('invalid'); if (err) err.textContent = 'This field is required';
        } else { inp.classList.remove('invalid'); if (err) err.textContent = ''; }
      });
      return ok;
    }

    function updateWizReview(){
      const user = document.getElementById('wUser').value || '-';
      const email = document.getElementById('wEmail').value || '-';
      const full = document.getElementById('wFull').value || '-';
      const phone = document.getElementById('wPhone').value || '-';
      document.getElementById('wizReview').innerHTML = `
        <div><strong>Account:</strong> ${user} — ${email}</div>
        <div class="mt-2"><strong>Details:</strong> ${full} — ${phone}</div>
      `;
    }

    function finishWizard(){
      // simple finish handler: gather data and show a message
      const user = document.getElementById('wUser').value;
      const email = document.getElementById('wEmail').value;
      alert('Wizard finished for ' + user + ' (' + email + '). Demo only.');
      // reset wizard
      resetWizard();
    }

    function resetWizard(){
      document.getElementById('wizardForm').reset();
      document.querySelectorAll('.error-msg').forEach(e => e.textContent = '');
      setWizStep(1);
    }

    // init
    document.addEventListener('DOMContentLoaded', function(){
      renderTable();
      setWizStep(1);
      // sync sample slider initial value
      document.getElementById('rVal').textContent = document.getElementById('rVolume').value || '50';
    });


    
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

  <!-- Bootstrap JS (for dropdowns etc if needed). Not used by wizard. -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
