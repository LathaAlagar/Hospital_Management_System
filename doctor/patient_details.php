<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor' || !isset($_GET['id'])){
    header('Location: ../auth/login.php'); exit;
}

$patient_id = (int)$_GET['id'];

// Get patient details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

if(!$patient){
    header('Location: patients.php'); exit;
}

// Get patient medical details
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$patient_id]);
$medical = $stmt->fetch();

// Get appointment history
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status, d.name as doctor_name
    FROM appointments a
    JOIN users d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC
    LIMIT 10
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll();

// Get prescription history
$stmt = $pdo->prepare("
    SELECT p.id, p.medicine, p.dosage, p.duration, p.diagnosis, p.notes, p.issued_status, p.created_at,
           d.name as doctor_name
    FROM prescriptions p
    JOIN users d ON p.doctor_id = d.id
    WHERE p.patient_id = ?
    ORDER BY p.created_at DESC
    LIMIT 10
");
$stmt->execute([$patient_id]);
$prescriptions = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Patient Details - HMS</title>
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
      <span class="me-3">Welcome, <strong>Dr. <?=htmlspecialchars($_SESSION['name'])?></strong></span>
      <a href="../auth/logout.php" class="btn btn-sm btn-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-2 sidebar">
      <h6 class="mb-3">DOCTOR MENU</h6>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="patients.php"><i class="bi bi-people"></i> My Patients</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-person-vcard"></i> Patient: <?=htmlspecialchars($patient['name'])?></h2>
      
      <a href="patients.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>

      <!-- Patient Information -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="info-card">
            <h5><i class="bi bi-info-circle"></i> Patient Information</h5>
            <p><strong>Name:</strong> <?=htmlspecialchars($patient['name'])?></p>
            <p><strong>Email:</strong> <?=htmlspecialchars($patient['email'])?></p>
            <p><strong>Member Since:</strong> <?=date('M d, Y', strtotime($patient['created_at']))?></p>
            <?php if($medical): ?>
              <p><strong>DOB:</strong> <?=$medical['dob'] ? date('M d, Y', strtotime($medical['dob'])) : 'N/A'?></p>
              <p><strong>Phone:</strong> <?=htmlspecialchars($medical['phone'] ?? 'N/A')?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-card">
            <h5><i class="bi bi-graph-up"></i> Statistics</h5>
            <p><strong>Total Appointments:</strong> <span class="badge bg-primary"><?=count($appointments)?></span></p>
            <p><strong>Prescriptions:</strong> <span class="badge bg-success"><?=count($prescriptions)?></span></p>
            <p><strong>Account Status:</strong> <span class="badge bg-<?=$patient['status'] === 'active' ? 'success' : 'danger'?>"><?=ucfirst($patient['status'])?></span></p>
            <a href="issue_prescription.php?patient_id=<?=$patient_id?>" class="btn btn-success btn-sm">
              <i class="bi bi-plus-circle"></i> Issue Prescription
            </a>
          </div>
        </div>
      </div>

      <!-- Appointment History -->
      <h5 class="mt-4">Appointment History</h5>
      <div class="table-responsive mb-4">
        <table class="table table-sm table-striped">
          <thead class="table-dark">
            <tr>
              <th>Doctor</th>
              <th>Date</th>
              <th>Time</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($appointments as $apt): ?>
            <tr>
              <td><?=htmlspecialchars($apt['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td><span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : 'warning'?>"><?=$apt['status']?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Prescription History -->
      <h5>Prescription History</h5>
      <div class="table-responsive">
        <table class="table table-sm table-striped">
          <thead class="table-dark">
            <tr>
              <th>Medicine</th>
              <th>Dosage</th>
              <th>Duration</th>
              <th>Doctor</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($prescriptions as $rx): ?>
            <tr>
              <td><?=htmlspecialchars($rx['medicine'])?></td>
              <td><?=htmlspecialchars($rx['dosage'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['duration'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['doctor_name'])?></td>
              <td><span class="badge bg-<?=$rx['issued_status'] === 'issued' ? 'success' : 'warning'?>"><?=ucfirst($rx['issued_status'])?></span></td>
              <td><?=date('M d, Y', strtotime($rx['created_at']))?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($prescriptions)): ?>
        <div class="alert alert-info">No prescriptions in history.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
