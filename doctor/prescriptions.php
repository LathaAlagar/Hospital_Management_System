<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor'){
    header('Location: ../auth/login.php'); exit;
}

// Get all prescriptions issued by this doctor
$stmt = $pdo->prepare("
    SELECT p.id, p.medicine, p.dosage, p.duration, p.diagnosis, p.issued_status, p.created_at,
           u.name as patient_name, u.email as patient_email
    FROM prescriptions p
    JOIN users u ON p.patient_id = u.id
    WHERE p.doctor_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$prescriptions = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Prescriptions - HMS</title>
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
      <a href="prescriptions.php" class="active"><i class="bi bi-prescription"></i> Prescriptions</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-prescription"></i> My Prescriptions</h2>
      
      <div class="mb-3">
        <span class="badge bg-success"><?=count($prescriptions)?></span> Total Prescriptions
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Email</th>
              <th>Medicine</th>
              <th>Dosage</th>
              <th>Duration</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($prescriptions as $rx): ?>
            <tr>
              <td><?=htmlspecialchars($rx['patient_name'])?></td>
              <td><?=htmlspecialchars($rx['patient_email'])?></td>
              <td><?=htmlspecialchars($rx['medicine'])?></td>
              <td><?=htmlspecialchars($rx['dosage'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['duration'] ?? '-')?></td>
              <td>
                <span class="badge bg-<?=$rx['issued_status'] === 'issued' ? 'success' : 'warning'?>">
                  <?=ucfirst($rx['issued_status'])?>
                </span>
              </td>
              <td><?=date('M d, Y', strtotime($rx['created_at']))?></td>
              <td>
                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#rxModal<?=$rx['id']?>" title="View Details">
                  <i class="bi bi-eye"></i>
                </button>
              </td>
            </tr>

            <!-- Modal for prescription details -->
            <div class="modal fade" id="rxModal<?=$rx['id']?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Prescription Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p><strong>Patient:</strong> <?=htmlspecialchars($rx['patient_name'])?></p>
                    <p><strong>Medicine:</strong> <?=htmlspecialchars($rx['medicine'])?></p>
                    <p><strong>Dosage:</strong> <?=htmlspecialchars($rx['dosage'] ?? '-')?></p>
                    <p><strong>Duration:</strong> <?=htmlspecialchars($rx['duration'] ?? '-')?></p>
                    <p><strong>Diagnosis:</strong> <?=htmlspecialchars($rx['diagnosis'] ?? '-')?></p>
                    <p><strong>Notes:</strong> <?=htmlspecialchars($rx['notes'] ?? '-')?></p>
                    <p><strong>Date:</strong> <?=date('M d, Y H:i', strtotime($rx['created_at']))?></p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($prescriptions)): ?>
        <div class="alert alert-info">No prescriptions issued yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
