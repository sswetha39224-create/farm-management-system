<?php
require_once '../config.php';

// Search
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$where  = $search ? "WHERE farmer_name LIKE '%$search%' OR phone LIKE '%$search%' OR address LIKE '%$search%'" : '';
$result = mysqli_query($conn, "SELECT * FROM farmers $where ORDER BY farmer_id DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Farmers — FarmTrack</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --green-900: #14532d; --green-800: #166534; --green-700: #15803d;
      --green-600: #16a34a; --green-500: #22c55e; --green-400: #4ade80;
      --green-100: #dcfce7; --green-50:  #f0fdf4;
      --earth-700: #92400e; --earth-100: #fef3c7;
      --red-600: #dc2626;   --red-100: #fee2e2;
      --gray-900: #111827;  --gray-700: #374151; --gray-500: #6b7280;
      --gray-200: #e5e7eb;  --gray-100: #f3f4f6;
      --sidebar-w: 260px;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--gray-100); color: var(--gray-900); min-height: 100vh; }

    /* SIDEBAR */
    .sidebar {
      position: fixed; top: 0; left: 0; width: var(--sidebar-w); height: 100vh;
      background: linear-gradient(160deg, var(--green-900) 0%, var(--green-700) 100%);
      display: flex; flex-direction: column; z-index: 1000;
      box-shadow: 4px 0 24px rgba(0,0,0,.18); transition: transform .3s ease;
    }
    .sidebar-brand { padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,.12); }
    .sidebar-brand .brand-icon {
      width: 44px; height: 44px; background: var(--green-500); border-radius: 12px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 22px; color: #fff; margin-bottom: 10px;
    }
    .sidebar-brand h1 { font-size: 1.25rem; font-weight: 800; color: #fff; letter-spacing: -.3px; line-height: 1; }
    .sidebar-brand p  { font-size: .72rem; color: var(--green-400); font-weight: 500; margin-top: 2px; text-transform: uppercase; letter-spacing: .8px; }
    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }
    .nav-section-label { font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px; color: var(--green-400); padding: 10px 10px 6px; margin-top: 6px; }
    .sidebar-nav .nav-link {
      display: flex; align-items: center; gap: 11px; padding: 10px 14px; border-radius: 10px;
      color: rgba(255,255,255,.78); font-size: .875rem; font-weight: 500;
      text-decoration: none; transition: all .18s ease; margin-bottom: 2px;
    }
    .sidebar-nav .nav-link i { width: 18px; text-align: center; font-size: .95rem; }
    .sidebar-nav .nav-link:hover,
    .sidebar-nav .nav-link.active { background: rgba(255,255,255,.13); color: #fff; transform: translateX(3px); }
    .sidebar-nav .nav-link.active { background: var(--green-500); color: #fff; }
    .sidebar-footer { padding: 16px 24px; border-top: 1px solid rgba(255,255,255,.12); font-size: .75rem; color: rgba(255,255,255,.45); }

    /* TOPBAR */
    .topbar {
      position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: 68px;
      background: #fff; display: flex; align-items: center; justify-content: space-between;
      padding: 0 28px; box-shadow: 0 1px 0 var(--gray-200); z-index: 900;
    }
    .topbar-left { display: flex; align-items: center; gap: 14px; }
    .hamburger { display: none; background: none; border: none; font-size: 1.3rem; color: var(--gray-700); cursor: pointer; }
    .page-title { font-size: 1.1rem; font-weight: 700; color: var(--gray-900); }
    .page-sub   { font-size: .78rem; color: var(--gray-500); margin-top: 1px; }
    .topbar-right { display: flex; align-items: center; gap: 16px; }
    .topbar-date  { font-size: .8rem; color: var(--gray-500); font-weight: 500; }
    .avatar { width: 38px; height: 38px; border-radius: 50%; background: var(--green-600); color: #fff; font-weight: 700; font-size: .9rem; display: flex; align-items: center; justify-content: center; }

    /* MAIN */
    .main { margin-left: var(--sidebar-w); padding-top: 68px; min-height: 100vh; }
    .content { padding: 28px; }

    /* BREADCRUMB */
    .breadcrumb-bar { display: flex; align-items: center; gap: 6px; font-size: .8rem; color: var(--gray-500); margin-bottom: 20px; }
    .breadcrumb-bar a { color: var(--green-700); text-decoration: none; font-weight: 500; }
    .breadcrumb-bar a:hover { text-decoration: underline; }
    .breadcrumb-bar i { font-size: .6rem; }

    /* TABLE CARD */
    .table-card { background: #fff; border-radius: 16px; box-shadow: 0 1px 4px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04); overflow: hidden; }
    .table-card-header {
      padding: 20px 24px 16px; border-bottom: 1px solid var(--gray-200);
      display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
    }
    .table-card-header h5 { font-size: 1rem; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 8px; }
    .table-card-header h5 i { color: var(--green-600); }

    .search-box {
      position: relative; min-width: 220px;
    }
    .search-box input {
      padding: 8px 14px 8px 36px; border-radius: 9px;
      border: 1.5px solid var(--gray-200); font-size: .83rem;
      font-family: inherit; width: 100%; transition: border-color .2s;
    }
    .search-box input:focus { outline: none; border-color: var(--green-500); box-shadow: 0 0 0 3px rgba(34,197,94,.12); }
    .search-box i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--gray-500); font-size: .83rem; }

    .count-badge {
      background: var(--green-100); color: var(--green-800);
      font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 20px;
    }

    .table { margin: 0; font-size: .855rem; }
    .table thead th {
      background: var(--green-50); color: var(--green-900);
      font-weight: 700; font-size: .73rem; text-transform: uppercase;
      letter-spacing: .5px; border-bottom: 2px solid var(--green-100);
      padding: 12px 18px; white-space: nowrap;
    }
    .table tbody td { padding: 12px 18px; vertical-align: middle; border-bottom: 1px solid var(--gray-100); }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr:hover td { background: var(--green-50); }

    .farmer-avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: var(--green-100); color: var(--green-700);
      display: inline-flex; align-items: center; justify-content: center;
      font-weight: 700; font-size: .85rem; margin-right: 10px; flex-shrink: 0;
    }
    .farmer-name { font-weight: 600; }
    .farmer-id   { font-size: .75rem; color: var(--gray-500); }

    .btn-edit {
      background: var(--green-50); color: var(--green-700); border: 1.5px solid var(--green-200);
      padding: 5px 12px; border-radius: 7px; font-size: .78rem; font-weight: 600;
      text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
      transition: all .18s;
    }
    .btn-edit:hover { background: var(--green-600); color: #fff; border-color: var(--green-600); }

    .btn-del {
      background: var(--red-100); color: var(--red-600); border: 1.5px solid #fecaca;
      padding: 5px 12px; border-radius: 7px; font-size: .78rem; font-weight: 600;
      text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
      transition: all .18s; cursor: pointer;
    }
    .btn-del:hover { background: var(--red-600); color: #fff; border-color: var(--red-600); }

    /* EMPTY STATE */
    .empty-state { padding: 56px 20px; text-align: center; }
    .empty-state i { font-size: 3rem; color: var(--green-300, #86efac); margin-bottom: 14px; }
    .empty-state h6 { font-weight: 700; font-size: 1rem; margin-bottom: 6px; }
    .empty-state p  { font-size: .85rem; color: var(--gray-500); margin-bottom: 18px; }

    /* ADD BTN */
    .btn-add {
      background: var(--green-600); color: #fff; border: none;
      padding: 9px 18px; border-radius: 9px; font-size: .83rem; font-weight: 600;
      text-decoration: none; display: inline-flex; align-items: center; gap: 7px;
      transition: background .18s;
    }
    .btn-add:hover { background: var(--green-700); color: #fff; }

    /* ALERT */
    .alert-success-custom {
      background: var(--green-50); border: 1.5px solid var(--green-200); color: var(--green-800);
      border-radius: 10px; padding: 12px 18px; font-size: .86rem; font-weight: 500;
      display: flex; align-items: center; gap: 10px; margin-bottom: 20px;
    }

    /* MODAL */
    .modal-header { background: var(--green-900); color: #fff; border-radius: 12px 12px 0 0; }
    .modal-header .btn-close { filter: invert(1); }
    .modal-content { border-radius: 14px; border: none; overflow: hidden; }
    .modal-footer .btn-danger { background: #dc2626; border-color: #dc2626; }

    /* MOBILE */
    .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 999; }
    .sidebar-overlay.open { display: block; }
    @media (max-width: 991px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main { margin-left: 0; }
      .topbar { left: 0; }
      .hamburger { display: block; }
    }
    @media (max-width: 575px) { .content { padding: 14px; } }
  </style>
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fa-solid fa-seedling"></i></div>
    <h1>FarmTrack</h1>
    <p>Management System</p>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="../index.php" class="nav-link"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
    <div class="nav-section-label">Farmers</div>
    <a href="add_farmer.php" class="nav-link"><i class="fa-solid fa-user-plus"></i> Add Farmer</a>
    <a href="view_farmers.php" class="nav-link active"><i class="fa-solid fa-users"></i> View Farmers</a>
    <div class="nav-section-label">Crops</div>
    <a href="add_crop.php" class="nav-link"><i class="fa-solid fa-plus-circle"></i> Add Crop</a>
    <a href="view_crops.php" class="nav-link"><i class="fa-solid fa-wheat-awn"></i> View Crops</a>
  </nav>
  <div class="sidebar-footer">&copy; <?php echo date('Y'); ?> FarmTrack &mdash; XAMPP Local</div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
  <div class="topbar-left">
    <button class="hamburger" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
    <div>
      <div class="page-title">Farmers</div>
      <div class="page-sub">Manage all registered farmers</div>
    </div>
  </div>
  <div class="topbar-right">
    <span class="topbar-date d-none d-md-block">
      <i class="fa-regular fa-calendar me-1"></i><?php echo date('D, d M Y'); ?>
    </span>
    <div class="avatar">F</div>
  </div>
</header>

<!-- MAIN -->
<main class="main">
  <div class="content">

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar">
      <a href="../index.php"><i class="fa-solid fa-house"></i> Dashboard</a>
      <i class="fa-solid fa-chevron-right"></i>
      <span>View Farmers</span>
    </div>

    <!-- Success alert -->
    <?php if (isset($_GET['success'])): ?>
      <div class="alert-success-custom">
        <i class="fa-solid fa-circle-check fa-lg" style="color:var(--green-600);"></i>
        <?php
          $msg = $_GET['success'] === 'added'   ? 'Farmer added successfully!' :
                ($_GET['success'] === 'updated' ? 'Farmer updated successfully!' :
                ($_GET['success'] === 'deleted' ? 'Farmer deleted successfully!' : 'Operation successful!'));
          echo htmlspecialchars($msg);
        ?>
      </div>
    <?php endif; ?>

    <!-- Table Card -->
    <div class="table-card">
      <div class="table-card-header">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
          <h5><i class="fa-solid fa-users"></i> All Farmers</h5>
          <span class="count-badge"><?php echo $total; ?> record<?php echo $total !== 1 ? 's' : ''; ?></span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
          <!-- Search -->
          <form method="GET" action="">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" name="search" placeholder="Search farmers…"
                     value="<?php echo htmlspecialchars($search); ?>"
                     oninput="this.form.submit()"/>
            </div>
          </form>
          <a href="add_farmer.php" class="btn-add">
            <i class="fa-solid fa-user-plus"></i> Add Farmer
          </a>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Farmer</th>
              <th>Phone</th>
              <th>Address</th>
              <th style="text-align:center;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($total > 0): ?>
              <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                  <td class="farmer-id"><?php echo $i++; ?></td>
                  <td>
                    <div style="display:flex;align-items:center;">
                      <div class="farmer-avatar">
                        <?php echo strtoupper(substr($row['farmer_name'], 0, 1)); ?>
                      </div>
                      <div>
                        <div class="farmer-name"><?php echo htmlspecialchars($row['farmer_name']); ?></div>
                        <div class="farmer-id">ID #<?php echo $row['farmer_id']; ?></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <i class="fa-solid fa-phone fa-xs me-1" style="color:var(--green-600);"></i>
                    <?php echo htmlspecialchars($row['phone']); ?>
                  </td>
                  <td style="max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?php echo htmlspecialchars($row['address']); ?>">
                    <i class="fa-solid fa-location-dot fa-xs me-1" style="color:var(--gray-500);"></i>
                    <?php echo htmlspecialchars($row['address']); ?>
                  </td>
                  <td style="text-align:center;white-space:nowrap;">
                    <a href="edit_farmer.php?id=<?php echo $row['farmer_id']; ?>" class="btn-edit me-1">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </a>
                    <button class="btn-del"
                      onclick="confirmDelete(<?php echo $row['farmer_id']; ?>, '<?php echo htmlspecialchars(addslashes($row['farmer_name'])); ?>')">
                      <i class="fa-solid fa-trash"></i> Delete
                    </button>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5">
                  <div class="empty-state">
                    <i class="fa-solid fa-users-slash d-block"></i>
                    <h6><?php echo $search ? 'No farmers match your search.' : 'No farmers registered yet.'; ?></h6>
                    <p><?php echo $search ? 'Try a different keyword.' : 'Get started by adding your first farmer.'; ?></p>
                    <?php if (!$search): ?>
                      <a href="add_farmer.php" class="btn-add">
                        <i class="fa-solid fa-user-plus"></i> Add First Farmer
                      </a>
                    <?php else: ?>
                      <a href="view_farmers.php" class="btn-add">
                        <i class="fa-solid fa-xmark"></i> Clear Search
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div><!-- /table-card -->

  </div><!-- /content -->
</main>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa-solid fa-triangle-exclamation me-2"></i>Confirm Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body py-4" style="text-align:center;">
        <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
          <i class="fa-solid fa-trash fa-xl" style="color:#dc2626;"></i>
        </div>
        <h6 style="font-size:1rem;font-weight:700;margin-bottom:6px;">Delete Farmer?</h6>
        <p style="color:var(--gray-500);font-size:.88rem;margin:0;">
          You are about to delete <strong id="deleteName"></strong>. This action cannot be undone.
        </p>
      </div>
      <div class="modal-footer" style="justify-content:center;gap:10px;">
        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
          <i class="fa-solid fa-xmark me-1"></i>Cancel
        </button>
        <a id="deleteConfirmBtn" href="#" class="btn btn-danger px-4">
          <i class="fa-solid fa-trash me-1"></i>Yes, Delete
        </a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('open');
  }

  function confirmDelete(id, name) {
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteConfirmBtn').href = 'delete_farmer.php?id=' + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
  }

  // Auto-hide success alert after 4 seconds
  const alert = document.querySelector('.alert-success-custom');
  if (alert) setTimeout(() => alert.style.display = 'none', 4000);
</script>
</body>
</html>