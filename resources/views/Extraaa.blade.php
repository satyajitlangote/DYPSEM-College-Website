<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard Template</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
  <link rel="stylesheet" href="{{ asset('admin.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 <link rel="stylesheet" href="{{ asset('Form.css') }}">

</head>
<body>
  <div class="overlay" id="overlay"></div>


  <div class="app">
    <aside class="sidebar" role="navigation">
      <div class="brand">
        <div class="brand-logo">
          <!-- using uploaded image as logo -->
          <img src="{{ asset('dyp_pic.png') }}" alt="logo">
        </div>
        <div>
          <!-- <h1>LOREM IPSUM</h1> -->
          <!-- <div class="small muted">Admin Panel</div> -->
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



        <!-- ================= MAIN ================= -->
  <main class="main">

    <!-- Topbar -->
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

    <!-- ================= CONTENT ================= -->
    <div class="container">

      <!-- ===== Breadcrumb / Page Path =====
      <div class="breadcrumb">
        <i class="fa fa-home"></i>
        <span>Dashboard</span>
        <i class="fa fa-angle-right"></i>
        <span>Masters</span>
        <i class="fa fa-angle-right"></i>
        <span>Role Master</span>
      </div> -->




      <!-- Page Path -->
<div class="page-path">
  <i class="fa fa-home"></i>
  <a href="home.html">home.html</a>
  <span>/</span>
  <span>role-master.html</span>
</div>

      <!-- ================= FORM CARD ================= -->
      <div class="card">
        <h2>Role Master</h2>

        <div class="form-grid">
          <input type="hidden" id="RoleID">

          <div>
            <label>Role Name *</label>
            <input id="RoleName">
          </div>

          <div class="full">
            <label>Role Description</label>
            <textarea id="RoleDescription"></textarea>
          </div>

          <div>
            <label>Created By User *</label>
            <input id="CreatedByUser" type="number">
          </div>

          <div>
            <label>Created By Date *</label>
            <input id="CreatedByDate" type="datetime-local">
          </div>

          <div>
            <label>Created By MAC *</label>
            <input id="CreatedByMac">
          </div>

          <div>
            <label>Modified By User</label>
            <input id="ModifiedByUser" type="number">
          </div>

          <div>
            <label>Modified By Date</label>
            <input id="ModifiedByDate" type="datetime-local">
          </div>

          <div>
            <label>Modified By MAC</label>
            <input id="ModifiedByMac">
          </div>
        </div>

        <div class="actions">
          <button class="btn btn-success" onclick="addData()">Add</button>
          <button class="btn btn-primary" onclick="updateData()">Update</button>
          <button class="btn btn-danger" onclick="deleteData()">Delete</button>
          <button class="btn btn-muted" onclick="clearForm()">Clear</button>
        </div>
      </div>

      <!-- ================= TABLE CARD ================= -->
      <div class="card">
        <h2>Role List</h2>

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Role Name</th>
              <th>Description</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tbody"></tbody>
        </table>

        <div class="pagination" id="pagination"></div>
      </div>

    </div>

    <footer>© 2025 Admin Dashboard</footer>
  </main>
</div>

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



//   RoleMaster script

let data = [], editId = null, page = 1;
const limit = 5;

function val(id){ return document.getElementById(id).value.trim(); }

function addData(){
  if(!val("RoleName")){
    alert("Role Name is required");
    return;
  }

  if(data.some(r => r.RoleName.toLowerCase() === val("RoleName").toLowerCase())){
    alert("Role already exists");
    return;
  }

  data.push({
    RoleID: Date.now(),
    RoleName: val("RoleName"),
    RoleDescription: val("RoleDescription")
  });

  clearForm();
  render();
}

function editRow(id){
  let r = data.find(x => x.RoleID === id);
  editId = id;
  RoleName.value = r.RoleName;
  RoleDescription.value = r.RoleDescription;
}

function updateData(){
  if(!editId) return;
  let r = data.find(x => x.RoleID === editId);
  r.RoleName = RoleName.value;
  r.RoleDescription = RoleDescription.value;
  clearForm();
  editId = null;
  render();
}

function deleteData(){
  if(!editId) return;
  if(confirm("Delete this role?")){
    data = data.filter(x => x.RoleID !== editId);
    clearForm();
    editId = null;
    render();
  }
}

function clearForm(){
  document.querySelectorAll("input,textarea").forEach(e => e.value="");
}

function render(){
  let start = (page - 1) * limit;
  let rows = data.slice(start, start + limit);
  tbody.innerHTML = "";
  rows.forEach(r => {
    tbody.innerHTML += `
      <tr>
        <td>${r.RoleID}</td>
        <td>${r.RoleName}</td>
        <td>${r.RoleDescription || "-"}</td>
        <td>
          <button class="btn-primary" onclick="editRow(${r.RoleID})">Edit</button>
        </td>
      </tr>`;
  });
  paginate(data.length);
}

function paginate(total){
  pagination.innerHTML = "";
  let pages = Math.ceil(total / limit);
  for(let i=1;i<=pages;i++){
    pagination.innerHTML += `<button class="${i===page?'active':''}" onclick="page=${i};render()">${i}</button>`;
  }
}

render();



  </script>
</body>
</html>
