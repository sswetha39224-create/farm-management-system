<?php
require_once 'config.php';

// Fetch counts
$farmer_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM farmers"))['total'];
$crop_count   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM crops"))['total'];

// Fetch recent farmers (last 5)
$recent_farmers = mysqli_query($conn, "SELECT * FROM farmers ORDER BY farmer_id DESC LIMIT 5");

// Fetch recent crops (last 5)
$recent_crops = mysqli_query($conn, "SELECT * FROM crops ORDER BY crop_id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FarmTrack — Farm Management System</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Font Awesome 6 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --green-900: #14532d;
      --green-800: #166534;
      --green-700: #15803d;
      --green-600: #16a34a;
      --green-500: #22c55e;
      --green-400: #4ade80;
      --green-100: #dcfce7;
      --green-50:  #f0fdf4;
      --earth-700: #92400e;
      --earth-100: #fef3c7;
      --sky-600:   #0284c7;
      --sky-100:   #e0f2fe;
      --gray-900:  #111827;
      --gray-700:  #374151;
      --gray-500:  #6b7280;
      --gray-200:  #e5e7eb;
      --gray-100:  #f3f4f6;
      --sidebar-w: 260px;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--gray-100);
      color: var(--gray-900);
      min-height: 100vh;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      position: fixed; top: 0; left: 0;
      width: var(--sidebar-w);
      height: 100vh;
      background: linear-gradient(160deg, var(--green-900) 0%, var(--green-700) 100%);
      display: flex; flex-direction: column;
      z-index: 1000;
      box-shadow: 4px 0 24px rgba(0,0,0,.18);
      transition: transform .3s ease;
    }

    .sidebar-brand {
      padding: 28px 24px 20px;
      border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .sidebar-brand .brand-icon {
      width: 44px; height: 44px;
      background: var(--green-500);
      border-radius: 12px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 22px; color: #fff;
      margin-bottom: 10px;
    }

    .sidebar-brand h1 {
      font-size: 1.25rem; font-weight: 800;
      color: #fff; letter-spacing: -.3px;
      line-height: 1;
    }

    .sidebar-brand p {
      font-size: .72rem; color: var(--green-400);
      font-weight: 500; margin-top: 2px;
      text-transform: uppercase; letter-spacing: .8px;
    }

    .sidebar-nav { flex: 1; padding: 20px 14px; overflow-y: auto; }

    .nav-section-label {
      font-size: .65rem; font-weight: 700;
      text-transform: uppercase; letter-spacing: 1.2px;
      color: var(--green-400); padding: 10px 10px 6px;
      margin-top: 6px;
    }

    .sidebar-nav .nav-link {
      display: flex; align-items: center; gap: 11px;
      padding: 10px 14px; border-radius: 10px;
      color: rgba(255,255,255,.78); font-size: .875rem; font-weight: 500;
      text-decoration: none; transition: all .18s ease;
      margin-bottom: 2px;
    }

    .sidebar-nav .nav-link i { width: 18px; text-align: center; font-size: .95rem; }

    .sidebar-nav .nav-link:hover,
    .sidebar-nav .nav-link.active {
      background: rgba(255,255,255,.13);
      color: #fff;
      transform: translateX(3px);
    }

    .sidebar-nav .nav-link.active { background: var(--green-500); color: #fff; }

    .sidebar-footer {
      padding: 16px 24px;
      border-top: 1px solid rgba(255,255,255,.12);
      font-size: .75rem; color: rgba(255,255,255,.45);
    }

    /* ── TOPBAR ── */
    .topbar {
      position: fixed; top: 0;
      left: var(--sidebar-w); right: 0;
      height: 68px;
      background: #fff;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 28px;
      box-shadow: 0 1px 0 var(--gray-200);
      z-index: 900;
    }

    .topbar-left { display: flex; align-items: center; gap: 14px; }

    .hamburger {
      display: none;
      background: none; border: none;
      font-size: 1.3rem; color: var(--gray-700); cursor: pointer;
    }

    .page-title { font-size: 1.1rem; font-weight: 700; color: var(--gray-900); }
    .page-sub   { font-size: .78rem; color: var(--gray-500); margin-top: 1px; }

    .topbar-right { display: flex; align-items: center; gap: 16px; }

    .topbar-date {
      font-size: .8rem; color: var(--gray-500); font-weight: 500;
    }

    .avatar {
      width: 38px; height: 38px; border-radius: 50%;
      background: var(--green-600);
      color: #fff; font-weight: 700; font-size: .9rem;
      display: flex; align-items: center; justify-content: center;
    }

    /* ── MAIN CONTENT ── */
    .main {
      margin-left: var(--sidebar-w);
      padding-top: 68px;
      min-height: 100vh;
    }

    .content { padding: 28px; }

    /* ── HERO BANNER ── */
    .hero-banner {
      background: linear-gradient(110deg, var(--green-800) 0%, var(--green-600) 60%, var(--green-500) 100%);
      border-radius: 18px;
      padding: 32px 36px;
      color: #fff;
      position: relative;
      overflow: hidden;
      margin-bottom: 28px;
    }

    .hero-banner::before {
      content: '\f06c';
      font-family: 'Font Awesome 6 Free'; font-weight: 900;
      position: absolute; right: -20px; top: -30px;
      font-size: 160px; opacity: .06; pointer-events: none;
    }

    .hero-banner h2 { font-size: 1.65rem; font-weight: 800; line-height: 1.2; }
    .hero-banner p  { font-size: .92rem; opacity: .85; margin-top: 6px; max-width: 480px; }

    .hero-actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }

    .btn-hero {
      padding: 9px 20px; border-radius: 9px; font-weight: 600;
      font-size: .85rem; display: inline-flex; align-items: center; gap: 7px;
      text-decoration: none; transition: all .2s ease;
    }

    .btn-hero-white {
      background: #fff; color: var(--green-800);
    }
    .btn-hero-white:hover { background: var(--green-50); color: var(--green-900); }

    .btn-hero-outline {
      background: transparent; color: #fff;
      border: 1.5px solid rgba(255,255,255,.55);
    }
    .btn-hero-outline:hover { background: rgba(255,255,255,.12); color: #fff; }

    /* ── STAT CARDS ── */
    .stat-card {
      background: #fff;
      border-radius: 16px;
      padding: 22px 24px;
      box-shadow: 0 1px 4px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
      display: flex; align-items: center; gap: 18px;
      transition: transform .2s, box-shadow .2s;
      text-decoration: none; color: inherit;
    }

    .stat-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 28px rgba(0,0,0,.1);
    }

    .stat-icon {
      width: 58px; height: 58px; border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.5rem; flex-shrink: 0;
    }

    .stat-icon.green { background: var(--green-100); color: var(--green-700); }
    .stat-icon.earth { background: var(--earth-100); color: var(--earth-700); }
    .stat-icon.sky   { background: var(--sky-100);   color: var(--sky-600);   }

    .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; }
    .stat-label { font-size: .8rem; color: var(--gray-500); font-weight: 500; margin-top: 3px; }
    .stat-badge {
      margin-top: 6px; display: inline-flex; align-items: center; gap: 4px;
      font-size: .72rem; font-weight: 600;
      background: var(--green-100); color: var(--green-700);
      padding: 3px 8px; border-radius: 20px;
    }

    /* ── QUICK ACTION CARDS ── */
    .action-card {
      background: #fff; border-radius: 14px;
      padding: 20px; text-align: center;
      box-shadow: 0 1px 4px rgba(0,0,0,.06);
      text-decoration: none; color: var(--gray-900);
      display: block; transition: all .2s;
      border: 1.5px solid var(--gray-200);
    }

    .action-card:hover {
      border-color: var(--green-500);
      box-shadow: 0 4px 20px rgba(34,197,94,.15);
      transform: translateY(-2px);
    }

    .action-icon {
      width: 52px; height: 52px; border-radius: 13px;
      background: var(--green-100); color: var(--green-700);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.3rem; margin: 0 auto 12px;
    }

    .action-card h6 { font-size: .85rem; font-weight: 700; margin-bottom: 3px; }
    .action-card p  { font-size: .75rem; color: var(--gray-500); margin: 0; }

    /* ── TABLES ── */
    .table-card {
      background: #fff; border-radius: 16px;
      box-shadow: 0 1px 4px rgba(0,0,0,.06);
      overflow: hidden;
    }

    .table-card-header {
      padding: 18px 22px 14px;
      border-bottom: 1px solid var(--gray-200);
      display: flex; align-items: center; justify-content: space-between;
      gap: 12px; flex-wrap: wrap;
    }

    .table-card-header h5 {
      font-size: .95rem; font-weight: 700; margin: 0;
      display: flex; align-items: center; gap: 8px;
    }

    .table-card-header h5 i { color: var(--green-600); }

    .table-card .table { margin: 0; font-size: .845rem; }
    .table-card .table thead th {
      background: var(--green-50);
      color: var(--green-900);
      font-weight: 700; font-size: .75rem;
      text-transform: uppercase; letter-spacing: .5px;
      border-bottom: 2px solid var(--green-100);
      padding: 11px 16px; white-space: nowrap;
    }

    .table-card .table tbody td {
      padding: 11px 16px; vertical-align: middle;
      border-bottom: 1px solid var(--gray-100);
    }

    .table-card .table tbody tr:last-child td { border-bottom: none; }

    .table-card .table tbody tr:hover td { background: var(--green-50); }

    .badge-season {
      display: inline-block; padding: 3px 10px; border-radius: 20px;
      font-size: .72rem; font-weight: 600;
      background: var(--earth-100); color: var(--earth-700);
    }

    /* ── BTN OVERRIDES ── */
    .btn-success   { background: var(--green-600); border-color: var(--green-600); }
    .btn-success:hover { background: var(--green-700); border-color: var(--green-700); }

    .btn-view-all {
      font-size: .78rem; font-weight: 600;
      color: var(--green-700); text-decoration: none;
      display: inline-flex; align-items: center; gap: 5px;
      transition: gap .15s;
    }
    .btn-view-all:hover { gap: 8px; color: var(--green-900); }

    /* ── MOBILE ── */
    @media (max-width: 991px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main { margin-left: 0; }
      .topbar { left: 0; }
      .hamburger { display: block; }
    }

    @media (max-width: 575px) {
      .content { padding: 16px; }
      .hero-banner { padding: 22px 20px; }
      .hero-banner h2 { font-size: 1.3rem; }
    }

    /* ── OVERLAY ── */
    .sidebar-overlay {
      display: none; position: fixed; inset: 0;
      background: rgba(0,0,0,.45); z-index: 999;
    }
    .sidebar-overlay.open { display: block; }
  </style>
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- ── SIDEBAR ── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fa-solid fa-seedling"></i></div>
    <h1>FarmTrack</h1>
    <p>Management System</p>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="index.php" class="nav-link active">
      <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>

    <div class="nav-section-label">Farmers</div>
    <a href="pages/add_farmer.php" class="nav-link">
      <i class="fa-solid fa-user-plus"></i> Add Farmer
    </a>
    <a href="pages/view_farmers.php" class="nav-link">
      <i class="fa-solid fa-users"></i> View Farmers
    </a>

    <div class="nav-section-label">Crops</div>
    <a href="pages/add_crop.php" class="nav-link">
      <i class="fa-solid fa-plus-circle"></i> Add Crop
    </a>
    <a href="pages/view_crops.php" class="nav-link">
      <i class="fa-solid fa-wheat-awn"></i> View Crops
    </a>
  </nav>

  <div class="sidebar-footer">
    &copy; <?php echo date('Y'); ?> FarmTrack &mdash; XAMPP Local
  </div>
</aside>

<!-- ── TOPBAR ── -->
<header class="topbar">
  <div class="topbar-left">
    <button class="hamburger" onclick="toggleSidebar()">
      <i class="fa-solid fa-bars"></i>
    </button>
    <div>
      <div class="page-title">Dashboard</div>
      <div class="page-sub">Welcome back &mdash; here's your farm overview</div>
    </div>
  </div>
  <div class="topbar-right">
    <span class="topbar-date d-none d-md-block">
      <i class="fa-regular fa-calendar me-1"></i>
      <?php echo date('D, d M Y'); ?>
    </span>
    <div class="avatar">F</div>
  </div>
</header>

<!-- ── MAIN ── -->
<main class="main">
  <div class="content">

    <!-- Hero Banner -->
    <div class="hero-banner">
      <h2><i class="fa-solid fa-leaf me-2"></i>Farm Management Dashboard</h2>
      <p>Track your farmers, manage crop inventories, and keep your agricultural operations running smoothly.</p>
      <div class="hero-actions">
        <a href="pages/add_farmer.php" class="btn-hero btn-hero-white">
          <i class="fa-solid fa-user-plus"></i> Add Farmer
        </a>
        <a href="pages/add_crop.php" class="btn-hero btn-hero-outline">
          <i class="fa-solid fa-seedling"></i> Add Crop
        </a>
      </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-lg-4">
        <a href="pages/view_farmers.php" class="stat-card">
          <div class="stat-icon green"><i class="fa-solid fa-users"></i></div>
          <div>
            <div class="stat-value"><?php echo $farmer_count; ?></div>
            <div class="stat-label">Registered Farmers</div>
            <div class="stat-badge"><i class="fa-solid fa-arrow-up-right-from-square"></i> View All</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-lg-4">
        <a href="pages/view_crops.php" class="stat-card">
          <div class="stat-icon earth"><i class="fa-solid fa-wheat-awn"></i></div>
          <div>
            <div class="stat-value"><?php echo $crop_count; ?></div>
            <div class="stat-label">Crop Records</div>
            <div class="stat-badge"><i class="fa-solid fa-arrow-up-right-from-square"></i> View All</div>
          </div>
        </a>
      </div>
      <div class="col-sm-6 col-lg-4">
        <?php
          $total_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) as total FROM crops"))['total'];
          $total_qty = $total_qty ?? 0;
        ?>
        <div class="stat-card">
          <div class="stat-icon sky"><i class="fa-solid fa-boxes-stacked"></i></div>
          <div>
            <div class="stat-value"><?php echo number_format($total_qty); ?></div>
            <div class="stat-label">Total Crop Quantity</div>
            <div class="stat-badge"><i class="fa-solid fa-scale-balanced"></i> Units in Stock</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <h6 class="fw-700 mb-3" style="font-weight:700;color:var(--gray-700);font-size:.82rem;text-transform:uppercase;letter-spacing:.6px;">
      Quick Actions
    </h6>
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <a href="pages/add_farmer.php" class="action-card">
          <div class="action-icon"><i class="fa-solid fa-user-plus"></i></div>
          <h6>Add Farmer</h6>
          <p>Register a new farmer</p>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pages/view_farmers.php" class="action-card">
          <div class="action-icon"><i class="fa-solid fa-users"></i></div>
          <h6>View Farmers</h6>
          <p>Browse all records</p>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pages/add_crop.php" class="action-card">
          <div class="action-icon"><i class="fa-solid fa-seedling"></i></div>
          <h6>Add Crop</h6>
          <p>Log a new crop</p>
        </a>
      </div>
      <div class="col-6 col-md-3">
        <a href="pages/view_crops.php" class="action-card">
          <div class="action-icon"><i class="fa-solid fa-wheat-awn"></i></div>
          <h6>View Crops</h6>
          <p>Manage crop inventory</p>
        </a>
      </div>
    </div>

    <!-- Recent Tables -->
    <div class="row g-4">

      <!-- Recent Farmers -->
      <div class="col-lg-6">
        <div class="table-card">
          <div class="table-card-header">
            <h5><i class="fa-solid fa-users"></i> Recent Farmers</h5>
            <a href="pages/view_farmers.php" class="btn-view-all">
              View all <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Name</th>
                  <th>Phone</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($recent_farmers) > 0): ?>
                  <?php while ($f = mysqli_fetch_assoc($recent_farmers)): ?>
                    <tr>
                      <td><span style="color:var(--gray-500);font-size:.78rem;"><?php echo $f['farmer_id']; ?></span></td>
                      <td><strong><?php echo htmlspecialchars($f['farmer_name']); ?></strong></td>
                      <td><?php echo htmlspecialchars($f['phone']); ?></td>
                      <td>
                        <a href="pages/edit_farmer.php?id=<?php echo $f['farmer_id']; ?>"
                           class="btn btn-sm btn-outline-success py-0 px-2" title="Edit">
                          <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center py-4" style="color:var(--gray-500);">
                      <i class="fa-solid fa-seedling fa-lg mb-2 d-block" style="color:var(--green-400);"></i>
                      No farmers registered yet.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Recent Crops -->
      <div class="col-lg-6">
        <div class="table-card">
          <div class="table-card-header">
            <h5><i class="fa-solid fa-wheat-awn"></i> Recent Crops</h5>
            <a href="pages/view_crops.php" class="btn-view-all">
              View all <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Crop</th>
                  <th>Season</th>
                  <th>Qty</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($recent_crops) > 0): ?>
                  <?php while ($c = mysqli_fetch_assoc($recent_crops)): ?>
                    <tr>
                      <td><span style="color:var(--gray-500);font-size:.78rem;"><?php echo $c['crop_id']; ?></span></td>
                      <td><strong><?php echo htmlspecialchars($c['crop_name']); ?></strong></td>
                      <td><span class="badge-season"><?php echo htmlspecialchars($c['season']); ?></span></td>
                      <td><?php echo number_format($c['quantity']); ?></td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center py-4" style="color:var(--gray-500);">
                      <i class="fa-solid fa-leaf fa-lg mb-2 d-block" style="color:var(--green-400);"></i>
                      No crops added yet.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div><!-- /row -->
  </div><!-- /content -->
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('open');
  }
</script>
</body>
</html>