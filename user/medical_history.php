<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header('Location: ../auth/login.php'); exit;
}

// Get patient details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch();

// Get medical record
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$medical = $stmt->fetch();

// Get appointment history with doctor notes (from prescriptions)
$stmt = $pdo->prepare("
    SELECT a.appointment_date, a.appointment_time, a.status, d.name as doctor_name,
           COUNT(DISTINCT p.id) as prescription_count
    FROM appointments a
    JOIN users d ON a.doctor_id = d.id
    LEFT JOIN prescriptions p ON p.patient_id = a.patient_id AND DATE(p.created_at) = DATE(a.appointment_date)
    WHERE a.patient_id = ?
    GROUP BY a.id
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$visits = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Medical History - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .info-card { background: white; padding: 15px; border-radius: 5px; margin-bottom: 15px; }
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
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medical_history.php" class="active"><i class="bi bi-clipboard-data"></i> Medical History</a>
      <a href="profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-file-earmark-medical"></i> Medical History</h2>
      
      <!-- Personal Medical Info -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="info-card">
            <h5><i class="bi bi-person"></i> Patient Information</h5>
            <p><strong>Name:</strong> <?=htmlspecialchars($patient['name'])?></p>
            <p><strong>Email:</strong> <?=htmlspecialchars($patient['email'])?></p>
            <p><strong>Member Since:</strong> <?=date('M d, Y', strtotime($patient['created_at']))?></p>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-card">
            <h5><i class="bi bi-heart-pulse"></i> Medical Details</h5>
            <?php if($medical): ?>
              <p><strong>Date of Birth:</strong> <?=$medical['dob'] ? date('M d, Y', strtotime($medical['dob'])) : 'Not provided'?></p>
              <p><strong>Phone:</strong> <?=htmlspecialchars($medical['phone'] ?? 'Not provided')?></p>
            <?php else: ?>
              <p><em>No medical record on file</em></p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Visit History -->
      <h5 class="mt-4">Visit History</h5>
      <div class="table-responsive">
        <table class="table table-striped table-hover table-sm">
          <thead class="table-dark">
            <tr>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
              <th>Prescriptions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($visits as $visit): ?>
            <tr>
              <td><?=htmlspecialchars($visit['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($visit['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($visit['appointment_time']))?></td>
              <td>
                <span class="badge bg-<?=$visit['status'] === 'Approved' ? 'success' : 'warning'?>">
                  <?=$visit['status']?>
                </span>
              </td>
              <td>
                <span class="badge bg-info"><?=$visit['prescription_count']?></span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($visits)): ?>
        <div class="alert alert-info">No visit history available.</div>
      <?php endif; ?>

      <!-- Statistics -->
      <div class="row mt-4">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-calendar-check"></i> Total Visits</h5>
              <h3><?=count($visits)?></h3>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-prescription"></i> Total Prescriptions</h5>
              <?php 
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM prescriptions WHERE patient_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $rx_count = $stmt->fetch()['count'];
              ?>
              <h3><?=$rx_count?></h3>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-calendar-event"></i> Account Status</h5>
              <h3><span class="badge bg-<?=$patient['status'] === 'active' ? 'success' : 'danger'?>"><?=ucfirst($patient['status'])?></span></h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
