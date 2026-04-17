<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Check admin access
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

// Get statistics
$stats = [];
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['patients'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'doctor'");
$stats['doctors'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE appointment_date = CURDATE()");
$stats['today_appointments'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
$stats['active_users'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM prescriptions WHERE issued_status = 'issued'");
$stats['prescriptions'] = $stmt->fetch()['count'];

$stmt = $pdo->query("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
$stats['unread_notifications'] = $stmt->fetch()['count'];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .stat-card { background: white; border-left: 4px solid #0d6efd; }
  .stat-card h4 { color: #0d6efd; font-weight: bold; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .navbar-brand, .navbar-brand, nav { color: white !important; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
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
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="users.php"><i class="bi bi-people"></i> Manage Users</a>
      <a href="add_user.php"><i class="bi bi-person-plus"></i> Add User</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="reports.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
      <hr>
      <a href="../chatbot/index.php"><i class="bi bi-robot"></i> AI Assistant</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Overview</h2>
      
      <!-- Statistics Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['patients']?></h4>
            <p class="text-muted"><i class="bi bi-person-check"></i> Total Patients</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['doctors']?></h4>
            <p class="text-muted"><i class="bi bi-person-hearts"></i> Total Doctors</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['today_appointments']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-day"></i> Today's Appointments</p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['active_users']?></h4>
            <p class="text-muted"><i class="bi bi-check-circle"></i> Active Users</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['prescriptions']?></h4>
            <p class="text-muted"><i class="bi bi-prescription"></i> Issued Prescriptions</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['unread_notifications']?></h4>
            <p class="text-muted"><i class="bi bi-bell"></i> Unread Notifications</p>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="row mt-4">
        <div class="col-md-12">
          <h5>Quick Actions</h5>
          <a href="add_user.php" class="btn btn-primary me-2"><i class="bi bi-plus-circle"></i> Add New User</a>
          <a href="users.php" class="btn btn-info me-2"><i class="bi bi-list"></i> View All Users</a>
          <a href="appointments.php" class="btn btn-success"><i class="bi bi-calendar-check"></i> View Appointments</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
