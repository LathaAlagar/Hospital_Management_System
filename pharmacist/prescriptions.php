<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'pharmacist'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';

// Handle dispense
if(isset($_GET['action']) && $_GET['action'] === 'dispense' && isset($_GET['id'])){
    $rx_id = (int)$_GET['id'];
    $stmt = $pdo->prepare("UPDATE prescriptions SET issued_status = 'issued' WHERE id = ? AND issued_status = 'pending'");
    if($stmt->execute([$rx_id])){
        $msg = 'Prescription dispensed successfully!';
    }
}

$filter = $_GET['filter'] ?? 'pending';
$query = "SELECT p.id, p.medicine, p.dosage, p.duration, p.issued_status, p.created_at, 
                 u.name as patient_name, d.name as doctor_name
          FROM prescriptions p
          JOIN users u ON p.patient_id = u.id
          JOIN users d ON p.doctor_id = d.id";

if($filter === 'pending'){
    $query .= " WHERE p.issued_status = 'pending'";
} elseif($filter === 'issued'){
    $query .= " WHERE p.issued_status = 'issued'";
}

$query .= " ORDER BY p.created_at DESC";
$stmt = $pdo->query($query);
$prescriptions = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Prescriptions - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #fd7e14 0%, #ff6b35 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #fd7e14; color: white; }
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
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="prescriptions.php" class="active"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medicines.php"><i class="bi bi-capsule"></i> Medicines</a>
      <a href="inventory.php"><i class="bi bi-box-seam"></i> Inventory</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-prescription"></i> Prescriptions Management</h2>
      
      <?php if($msg): ?>
        <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
      <?php endif; ?>
      
      <div class="mb-3">
        <a href="?filter=pending" class="btn <?=$filter === 'pending' ? 'btn-warning' : 'btn-outline-warning'?>">Pending</a>
        <a href="?filter=issued" class="btn <?=$filter === 'issued' ? 'btn-success' : 'btn-outline-success'?>">Issued</a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover table-sm">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Medicine</th>
              <th>Dosage</th>
              <th>Doctor</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($prescriptions as $rx): ?>
            <tr>
              <td><?=htmlspecialchars($rx['patient_name'])?></td>
              <td><?=htmlspecialchars($rx['medicine'])?></td>
              <td><?=htmlspecialchars($rx['dosage'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['doctor_name'])?></td>
              <td>
                <span class="badge bg-<?=$rx['issued_status'] === 'issued' ? 'success' : 'warning'?>">
                  <?=ucfirst($rx['issued_status'])?>
                </span>
              </td>
              <td><?=date('M d', strtotime($rx['created_at']))?></td>
              <td>
                <?php if($rx['issued_status'] === 'pending'): ?>
                  <a href="?filter=pending&action=dispense&id=<?=$rx['id']?>" class="btn btn-sm btn-success" title="Dispense" onclick="return confirm('Dispense this prescription?')">
                    <i class="bi bi-check-circle"></i>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($prescriptions)): ?>
        <div class="alert alert-info">No <?=$filter?> prescriptions.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
