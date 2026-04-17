<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'pharmacist'){
    header('Location: ../auth/login.php'); exit;
}

// For demo, we'll show medicines from recent prescriptions (in real app, we'd have a medicines table)
$stmt = $pdo->query("
    SELECT DISTINCT medicine, COUNT(*) as usage_count, MAX(created_at) as last_used
    FROM prescriptions
    GROUP BY medicine
    ORDER BY usage_count DESC
");
$medicines = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Medicines - HMS</title>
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
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medicines.php" class="active"><i class="bi bi-capsule"></i> Medicines</a>
      <a href="inventory.php"><i class="bi bi-box-seam"></i> Inventory</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-capsule"></i> Medicines Database</h2>
      
      <p class="text-muted">All medicines used in prescriptions</p>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Medicine Name</th>
              <th>Times Used</th>
              <th>Last Used</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($medicines as $med): ?>
            <tr>
              <td><?=htmlspecialchars($med['medicine'])?></td>
              <td><span class="badge bg-info"><?=$med['usage_count']?></span></td>
              <td><?=date('M d, Y', strtotime($med['last_used']))?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($medicines)): ?>
        <div class="alert alert-info">No medicines in database yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
