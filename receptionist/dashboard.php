<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist'){
    header('Location: ../auth/login.php'); exit;
}

// Get statistics
$stats = [];

// Pending appointments
$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Pending'");
$stats['pending'] = $stmt->fetch()['count'];

// Approved today
$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE status = 'Approved' AND DATE(appointment_date) = CURDATE()");
$stats['today_approved'] = $stmt->fetch()['count'];

// Total today
$stmt = $pdo->query("SELECT COUNT(*) as count FROM appointments WHERE DATE(appointment_date) = CURDATE()");
$stats['today_total'] = $stmt->fetch()['count'];

// Get pending appointments
$stmt = $pdo->query("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status,
           p.name as patient_name, d.name as doctor_name
    FROM appointments a
    JOIN users p ON a.patient_id = p.id
    JOIN users d ON a.doctor_id = d.id
    WHERE a.status = 'Pending'
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
    LIMIT 10
");
$pending_appointments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Receptionist Dashboard - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #28a745; color: white; }
  .stat-card { background: white; border-left: 4px solid #28a745; }
  .stat-card h4 { color: #28a745; font-weight: bold; }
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
      <h6 class="mb-3">RECEPTIONIST MENU</h6>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="queue.php"><i class="bi bi-list-ul"></i> Daily Queue</a>
      <a href="notify_doctor.php"><i class="bi bi-bell"></i> Notify Doctor</a>      <hr>
      <a href="../chatbot/index.php"><i class="bi bi-robot"></i> AI Assistant</a>    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Receptionist Dashboard</h2>
      
      <!-- Statistics Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['pending']?></h4>
            <p class="text-muted"><i class="bi bi-hourglass-split"></i> Pending Approvals</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['today_approved']?></h4>
            <p class="text-muted"><i class="bi bi-check-circle"></i> Today's Approved</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['today_total']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-day"></i> Today's Appointments</p>
          </div>
        </div>
      </div>

      <!-- Pending Appointments needing approval -->
      <h5 class="mt-4">Pending Approvals</h5>
      <div class="table-responsive mb-4">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($pending_appointments as $apt): ?>
            <tr>
              <td><?=htmlspecialchars($apt['patient_name'])?></td>
              <td><?=htmlspecialchars($apt['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td>
                <a href="appointments.php?action=approve&id=<?=$apt['id']?>" class="btn btn-sm btn-success" title="Approve">
                  <i class="bi bi-check-circle"></i>
                </a>
                <a href="appointments.php?action=reject&id=<?=$apt['id']?>" class="btn btn-sm btn-danger" title="Reject">
                  <i class="bi bi-x-circle"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($pending_appointments)): ?>
        <div class="alert alert-info">No pending appointments for approval!</div>
      <?php endif; ?>

      <!-- Quick Actions -->
      <div class="row">
        <div class="col-md-12">
          <h5>Quick Actions</h5>
          <a href="appointments.php" class="btn btn-primary me-2"><i class="bi bi-calendar-check"></i> Manage Appointments</a>
          <a href="queue.php" class="btn btn-info me-2"><i class="bi bi-list-check"></i> View Daily Queue</a>
          <a href="notify_doctor.php" class="btn btn-warning"><i class="bi bi-send"></i> Notify Doctor</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
