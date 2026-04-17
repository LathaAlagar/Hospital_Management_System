<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

$filter = $_GET['filter'] ?? 'all';
$query = "SELECT a.id, a.appointment_date, a.appointment_time, a.status,
                p.name as patient_name, d.name as doctor_name
          FROM appointments a
          JOIN users p ON a.patient_id = p.id
          JOIN users d ON a.doctor_id = d.id";

if($filter === 'today'){
    $query .= " WHERE DATE(a.appointment_date) = CURDATE()";
} elseif($filter === 'pending'){
    $query .= " WHERE a.status = 'Pending'";
} elseif($filter === 'approved'){
    $query .= " WHERE a.status = 'Approved'";
}

$query .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt = $pdo->query($query);
$appointments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Appointments - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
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
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="users.php"><i class="bi bi-people"></i> Manage Users</a>
      <a href="add_user.php"><i class="bi bi-person-plus"></i> Add User</a>
      <a href="appointments.php" class="active"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="reports.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-calendar-event"></i> Manage Appointments</h2>
      
      <div class="mb-3">
        <a href="?filter=all" class="btn <?=$filter === 'all' ? 'btn-primary' : 'btn-outline-primary'?>">All</a>
        <a href="?filter=today" class="btn <?=$filter === 'today' ? 'btn-primary' : 'btn-outline-primary'?>">Today</a>
        <a href="?filter=pending" class="btn <?=$filter === 'pending' ? 'btn-primary' : 'btn-outline-primary'?>">Pending</a>
        <a href="?filter=approved" class="btn <?=$filter === 'approved' ? 'btn-primary' : 'btn-outline-primary'?>">Approved</a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Patient</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($appointments as $apt): ?>
            <tr>
              <td><?=$apt['id']?></td>
              <td><?=htmlspecialchars($apt['patient_name'])?></td>
              <td><?=htmlspecialchars($apt['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td>
                <span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : 'warning'?>">
                  <?=$apt['status']?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($appointments)): ?>
        <div class="alert alert-info">No appointments found for this filter.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
