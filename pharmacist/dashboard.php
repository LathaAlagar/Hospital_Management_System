<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'pharmacist'){
    header('Location: ../auth/login.php'); exit;
}

// Get statistics
$stats = [];

// Pending prescriptions
$stmt = $pdo->query("SELECT COUNT(*) as count FROM prescriptions WHERE issued_status = 'pending'");
$stats['pending'] = $stmt->fetch()['count'];

// Issued today
$stmt = $pdo->query("SELECT COUNT(*) as count FROM prescriptions WHERE issued_status = 'issued' AND DATE(created_at) = CURDATE()");
$stats['issued_today'] = $stmt->fetch()['count'];

// Recent pending prescriptions
$stmt = $pdo->query("
    SELECT p.id, p.medicine, p.dosage, p.created_at, u.name as patient_name, d.name as doctor_name
    FROM prescriptions p
    JOIN users u ON p.patient_id = u.id
    JOIN users d ON p.doctor_id = d.id
    WHERE p.issued_status = 'pending'
    ORDER BY p.created_at DESC
    LIMIT 5
");
$pending_prescriptions = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pharmacist Dashboard - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #fd7e14 0%, #ff6b35 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #fd7e14; color: white; }
  .stat-card { background: white; border-left: 4px solid #fd7e14; }
  .stat-card h4 { color: #fd7e14; font-weight: bold; }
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
      <h6 class="mb-3">PHARMACIST MENU</h6>
      <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medicines.php"><i class="bi bi-capsule"></i> Medicines</a>
      <a href="inventory.php"><i class="bi bi-box-seam"></i> Inventory</a>
      <hr>
      <a href="../chatbot/index.php"><i class="bi bi-robot"></i> AI Assistant</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Pharmacist Dashboard</h2>
      
      <!-- Statistics Cards -->
      <div class="row mb-4">
        <div class="col-md-6">
          <div class="card stat-card p-3">
            <h4><?=$stats['pending']?></h4>
            <p class="text-muted"><i class="bi bi-hourglass-split"></i> Pending Prescriptions</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card stat-card p-3">
            <h4><?=$stats['issued_today']?></h4>
            <p class="text-muted"><i class="bi bi-check-circle"></i> Dispensed Today</p>
          </div>
        </div>
      </div>

      <!-- Pending Prescriptions -->
      <h5 class="mt-4">Pending Prescriptions</h5>
      <div class="table-responsive mb-4">
        <table class="table table-striped table-hover table-sm">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Medicine</th>
              <th>Dosage</th>
              <th>Doctor</th>
              <th>Requested</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($pending_prescriptions as $rx): ?>
            <tr>
              <td><?=htmlspecialchars($rx['patient_name'])?></td>
              <td><?=htmlspecialchars($rx['medicine'])?></td>
              <td><?=htmlspecialchars($rx['dosage'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['doctor_name'])?></td>
              <td><?=date('H:i', strtotime($rx['created_at']))?></td>
              <td>
                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#rxModal<?=$rx['id']?>">
                  <i class="bi bi-eye"></i> View
                </button>
              </td>
            </tr>

            <!-- Modal -->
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
                    <p><strong>Dosage:</strong> <?=htmlspecialchars($rx['dosage'] ?? 'As directed')?></p>
                    <p><strong>Doctor:</strong> Dr. <?=htmlspecialchars($rx['doctor_name'])?></p>
                  </div>
                  <div class="modal-footer">
                    <a href="prescriptions.php?action=dispense&id=<?=$rx['id']?>" class="btn btn-success">
                      <i class="bi bi-check-circle"></i> Dispense
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($pending_prescriptions)): ?>
        <div class="alert alert-info">No pending prescriptions!</div>
      <?php endif; ?>

      <!-- Quick Actions -->
      <div class="row">
        <div class="col-md-12">
          <h5>Quick Actions</h5>
          <a href="prescriptions.php" class="btn btn-primary me-2"><i class="bi bi-compass"></i> View All Prescriptions</a>
          <a href="medicines.php" class="btn btn-info me-2"><i class="bi bi-capsule"></i> Manage Medicines</a>
          <a href="inventory.php" class="btn btn-warning"><i class="bi bi-exclamation-triangle"></i> Check Inventory</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
