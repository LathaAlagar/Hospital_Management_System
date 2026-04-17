<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor'){
    header('Location: ../auth/login.php'); exit;
}

// Get doctor's appointments
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
           u.name as patient_name, u.email as patient_email, u.id as patient_id
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.doctor_id = (SELECT id FROM users WHERE id = ? AND role = 'doctor')
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
    LIMIT 10
");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();

// Get statistics
$stats = [];
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = (SELECT id FROM users WHERE id = ?)");
$stmt->execute([$_SESSION['user_id']]);
$stats['total_appointments'] = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM prescriptions WHERE doctor_id = ? AND issued_status = 'issued'");
$stmt->execute([$_SESSION['user_id']]);
$stats['issued_prescriptions'] = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = (SELECT id FROM users WHERE id = ?) AND appointment_date = CURDATE()");
$stmt->execute([$_SESSION['user_id']]);
$stats['today_appointments'] = $stmt->fetch()['count'];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Doctor Dashboard - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .stat-card { background: white; border-left: 4px solid #0d6efd; }
  .stat-card h4 { color: #0d6efd; font-weight: bold; }
</style>
</head>
<body>
<nav class="navbar navbar-dark px-3">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1"><i class="bi bi-hospital"></i> Hospital Management System</span>
    <div>
      <span class="me-3">Welcome, <strong>Dr. <?=htmlspecialchars($_SESSION['name'])?></strong></span>
      <a href="../auth/logout.php" class="btn btn-sm btn-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar">
      <h6 class="mb-3">DOCTOR MENU</h6>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="patients.php"><i class="bi bi-people"></i> My Patients</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>      <hr>
      <a href="../chatbot/index.php"><i class="bi bi-robot"></i> AI Assistant</a>    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Doctor Dashboard</h2>
      
      <!-- Statistics Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['today_appointments']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-day"></i> Today's Appointments</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['total_appointments']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-event"></i> Total Appointments</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['issued_prescriptions']?></h4>
            <p class="text-muted"><i class="bi bi-prescription"></i> Prescriptions Issued</p>
          </div>
        </div>
      </div>

      <!-- Recent Appointments -->
      <h5 class="mt-4">Recent Appointments</h5>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($appointments as $apt): ?>
            <tr>
              <td><?=htmlspecialchars($apt['patient_name'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td>
                <span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : 'warning'?>">
                  <?=$apt['status']?>
                </span>
              </td>
              <td>
                <a href="patient_details.php?id=<?=$apt['patient_id']?>" class="btn btn-sm btn-info" title="View Details">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="issue_prescription.php?patient_id=<?=$apt['patient_id']?>" class="btn btn-sm btn-success" title="Issue Prescription">
                  <i class="bi bi-prescription"></i>
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($appointments)): ?>
        <div class="alert alert-info">No appointments yet.</div>
      <?php endif; ?>

      <!-- Quick Actions -->
      <div class="row mt-4">
        <div class="col-md-12">
          <h5>Quick Actions</h5>
          <a href="appointments.php" class="btn btn-primary me-2"><i class="bi bi-calendar-check"></i> View All Appointments</a>
          <a href="patients.php" class="btn btn-info me-2"><i class="bi bi-people"></i> My Patients</a>
          <a href="prescriptions.php" class="btn btn-success"><i class="bi bi-prescription"></i> My Prescriptions</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
