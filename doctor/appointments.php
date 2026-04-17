<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor'){
    header('Location: ../auth/login.php'); exit;
}

$filter = $_GET['filter'] ?? 'all';

$query = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
                 u.name as patient_name, u.email as patient_email, u.id as patient_id
          FROM appointments a
          JOIN users u ON a.patient_id = u.id
          WHERE a.doctor_id = (SELECT id FROM users WHERE id = ?)";

if($filter === 'today'){
    $query .= " AND DATE(a.appointment_date) = CURDATE()";
} elseif($filter === 'pending'){
    $query .= " AND a.status = 'Pending'";
} elseif($filter === 'approved'){
    $query .= " AND a.status = 'Approved'";
}

$query .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Appointments - HMS</title>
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
      <a href="appointments.php" class="active"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="patients.php"><i class="bi bi-people"></i> My Patients</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-calendar-event"></i> My Appointments</h2>
      
      <div class="mb-3">
        <a href="?filter=all" class="btn <?=$filter === 'all' ? 'btn-primary' : 'btn-outline-primary'?>">All</a>
        <a href="?filter=today" class="btn <?=$filter === 'today' ? 'btn-primary' : 'btn-outline-primary'?>">Today</a>
        <a href="?filter=pending" class="btn <?=$filter === 'pending' ? 'btn-primary' : 'btn-outline-primary'?>">Pending</a>
        <a href="?filter=approved" class="btn <?=$filter === 'approved' ? 'btn-primary' : 'btn-outline-primary'?>">Approved</a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient Name</th>
              <th>Email</th>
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
              <td><?=htmlspecialchars($apt['patient_email'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td>
                <span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : 'warning'?>">
                  <?=$apt['status']?>
                </span>
              </td>
              <td>
                <a href="patient_details.php?id=<?=$apt['patient_id']?>" class="btn btn-sm btn-info">
                  <i class="bi bi-eye"></i> View
                </a>
                <a href="issue_prescription.php?patient_id=<?=$apt['patient_id']?>" class="btn btn-sm btn-success">
                  <i class="bi bi-prescription"></i> Rx
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($appointments)): ?>
        <div class="alert alert-info">No appointments found.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
