<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

// Report Statistics
$stats = [];

// Users by role
$stmt = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$users_by_role = $stmt->fetchAll();

// Appointments this month
$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE MONTH(appointment_date) = MONTH(CURDATE()) AND YEAR(appointment_date) = YEAR(CURDATE())");
$stats['month_appointments'] = $stmt->fetch()['count'];

// Active users
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
$stats['active_users'] = $stmt->fetch()['count'];

// Inactive users
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'inactive'");
$stats['inactive_users'] = $stmt->fetch()['count'];

// Recent activity
$stmt = $pdo->query("SELECT name, role, created_at FROM users ORDER BY created_at DESC LIMIT 10");
$recent_users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reports - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .stat-card { background: white; border-left: 4px solid #0d6efd; padding: 20px; border-radius: 5px; }
  .stat-card h4 { color: #0d6efd; font-weight: bold; }
</style>
</head>
<body>
<nav class="navbar navbar-dark px-3">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1"><i class="bi bi-hospital"></i> Hospital Management System</span>
    <div>
      <span class="me-3">Welcome, <strong><?=htmlspecialchars($_SESSION['name'])?></strong></span>
      <a href="../auth/logout.php" class="btn btn-sm btn-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar">
      <h6 class="mb-3">ADMIN MENU</h6>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="users.php"><i class="bi bi-people"></i> Manage Users</a>
      <a href="add_user.php"><i class="bi bi-person-plus"></i> Add User</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="reports.php" class="active"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-file-earmark-pdf"></i> System Reports</h2>
      
      <!-- Key Metrics -->
      <h5 class="mt-4">Key Metrics</h5>
      <div class="row mb-4">
        <div class="col-md-3">
          <div class="stat-card">
            <h4><?=$stats['active_users']?></h4>
            <p class="text-muted">Active Users</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card">
            <h4><?=$stats['inactive_users']?></h4>
            <p class="text-muted">Inactive Users</p>
          </div>
        </div>
        <div class="col-md-3">
          <div class="stat-card">
            <h4><?=$stats['month_appointments']?></h4>
            <p class="text-muted">Appointments This Month</p>
          </div>
        </div>
      </div>

      <!-- Users by Role -->
      <h5>Users by Role</h5>
      <div class="table-responsive mb-4">
        <table class="table table-striped">
          <thead class="table-dark">
            <tr>
              <th>Role</th>
              <th>Count</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($users_by_role as $row): ?>
            <tr>
              <td><?=ucfirst($row['role'])?></td>
              <td>
                <span class="badge bg-<?=$row['role'] === 'admin' ? 'danger' : ($row['role'] === 'doctor' ? 'primary' : 'success')?>">
                  <?=$row['count']?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Recent User Registrations -->
      <h5>Recent User Registrations</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead class="table-dark">
            <tr>
              <th>Name</th>
              <th>Role</th>
              <th>Created</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($recent_users as $user): ?>
            <tr>
              <td><?=htmlspecialchars($user['name'])?></td>
              <td>
                <span class="badge bg-<?=$user['role'] === 'admin' ? 'danger' : ($user['role'] === 'doctor' ? 'primary' : 'success')?>">
                  <?=ucfirst($user['role'])?>
                </span>
              </td>
              <td><?=date('M d, Y H:i', strtotime($user['created_at']))?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        <button class="btn btn-primary" onclick="window.print()">
          <i class="bi bi-printer"></i> Print Report
        </button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
