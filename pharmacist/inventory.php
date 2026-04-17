<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'pharmacist'){
    header('Location: ../auth/login.php'); exit;
}

// Get distinct medicines for demo inventory tracking
$stmt = $pdo->query("
    SELECT DISTINCT medicine FROM prescriptions ORDER BY medicine
");
$med_list = $stmt->fetchAll();

// Mock inventory data (in real app, would come from medicines table with stock levels)
$inventory = [];
foreach($med_list as $med) {
    $inventory[] = [
        'medicine' => $med['medicine'],
        'quantity' => rand(10, 500),
        'expiry_date' => date('Y-m-d', strtotime('+' . rand(30, 365) . ' days')),
        'category' => ['Antibiotic', 'Painkiller', 'Antiviral', 'Vitamin'][rand(0,3)]
    ];
}

// Sort by quantity (low stock alert)
usort($inventory, fn($a, $b) => $a['quantity'] - $b['quantity']);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Inventory - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #fd7e14 0%, #ff6b35 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #fd7e14; color: white; }
  .low-stock { background-color: #fff3cd; }
  .expiring-soon { color: #ff6b35; font-weight: bold; }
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
      <a href="medicines.php"><i class="bi bi-capsule"></i> Medicines</a>
      <a href="inventory.php" class="active"><i class="bi bi-box-seam"></i> Inventory</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-box-seam"></i> Stock Inventory & Expiry Tracking</h2>
      
      <div class="row mb-3">
        <div class="col-md-3">
          <div class="card bg-warning bg-opacity-10">
            <div class="card-body">
              <h6 class="card-title">Low Stock Items</h6>
              <h4><?=count(array_filter($inventory, fn($i) => $i['quantity'] < 50))?>/<strong><?=count($inventory)?></strong></h4>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card bg-danger bg-opacity-10">
            <div class="card-body">
              <h6 class="card-title">Expiring Soon (&lt;60 days)</h6>
              <h4><?=count(array_filter($inventory, fn($i) => strtotime($i['expiry_date']) - time() < 60*24*3600))?>/<strong><?=count($inventory)?></strong></h4>
            </div>
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Medicine</th>
              <th>Category</th>
              <th>Quantity</th>
              <th>Expiry Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($inventory as $item): 
              $is_low = $item['quantity'] < 50;
              $is_expiring = strtotime($item['expiry_date']) - time() < 60*24*3600;
              $row_class = ($is_low || $is_expiring) ? 'low-stock' : '';
            ?>
            <tr class="<?=$row_class?>">
              <td><?=htmlspecialchars($item['medicine'])?></td>
              <td><span class="badge bg-secondary"><?=$item['category']?></span></td>
              <td><?=$item['quantity']?> units</td>
              <td><?=date('M d, Y', strtotime($item['expiry_date']))?></td>
              <td>
                <?php if($is_low): ?>
                  <span class="badge bg-warning"><i class="bi bi-exclamation-circle"></i> Low Stock</span>
                <?php endif; ?>
                <?php if($is_expiring): ?>
                  <span class="badge bg-danger"><i class="bi bi-clock"></i> Expiring Soon</span>
                <?php endif; ?>
                <?php if(!$is_low && !$is_expiring): ?>
                  <span class="badge bg-success">OK</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html>
