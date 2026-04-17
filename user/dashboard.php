<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header('Location: ../auth/login.php'); exit;
}

// Get patient statistics
$stats = [];

// Get upcoming appointments
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count FROM appointments 
    WHERE patient_id = ? AND appointment_date >= CURDATE()
");
$stmt->execute([$_SESSION['user_id']]);
$stats['upcoming'] = $stmt->fetch()['count'];

// Get past appointments
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count FROM appointments 
    WHERE patient_id = ? AND appointment_date < CURDATE()
");
$stmt->execute([$_SESSION['user_id']]);
$stats['past'] = $stmt->fetch()['count'];

// Get prescriptions
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM prescriptions WHERE patient_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$stats['prescriptions'] = $stmt->fetch()['count'];

// Get recent appointments
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status, d.name as doctor_name
    FROM appointments a
    JOIN users d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$recent_appointments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patient Dashboard - HMS</title>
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
      <span class="me-3">Welcome, <strong><?=htmlspecialchars($_SESSION['name'])?></strong></span>
      <a href="../auth/logout.php" class="btn btn-sm btn-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar">
      <h6 class="mb-3">PATIENT MENU</h6>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medical_history.php"><i class="bi bi-clipboard-data"></i> Medical History</a>
      <a href="profile.php"><i class="bi bi-person-circle"></i> Profile</a>      <hr>
      <a href="../chatbot/index.php"><i class="bi bi-robot"></i> AI Assistant</a>    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Patient Dashboard</h2>
      
      <!-- Statistics Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['upcoming']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-event"></i> Upcoming Appointments</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['past']?></h4>
            <p class="text-muted"><i class="bi bi-calendar-check"></i> Past Visits</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card stat-card p-3">
            <h4><?=$stats['prescriptions']?></h4>
            <p class="text-muted"><i class="bi bi-prescription"></i> Prescriptions</p>
          </div>
        </div>
      </div>

      <!-- Recent Appointments -->
      <h5 class="mt-4">Recent Appointments</h5>
      <div class="table-responsive mb-4">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($recent_appointments as $apt): ?>
            <tr>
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

      <?php if(empty($recent_appointments)): ?>
        <div class="alert alert-info mb-4">No appointments yet.</div>
      <?php endif; ?>

      <!-- Quick Actions -->
      <div class="row">
        <div class="col-md-12">
          <h5>Quick Actions</h5>
          <a href="appointments.php" class="btn btn-primary me-2"><i class="bi bi-calendar-plus"></i> View/Book Appointments</a>
          <a href="prescriptions.php" class="btn btn-success me-2"><i class="bi bi-download"></i> My Prescriptions</a>
          <a href="medical_history.php" class="btn btn-info me-2"><i class="bi bi-file-earmark-medical"></i> Medical Records</a>
          <a href="profile.php" class="btn btn-secondary"><i class="bi bi-person-vcard"></i> Edit Profile</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
