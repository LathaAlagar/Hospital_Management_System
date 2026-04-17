<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor'){
    header('Location: ../auth/login.php'); exit;
}

// Get distinct patients this doctor has appointments with
$stmt = $pdo->prepare("
    SELECT DISTINCT u.id, u.name, u.email, COUNT(a.id) as appointment_count, 
           MAX(a.appointment_date) as last_visit
    FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE a.doctor_id = (SELECT id FROM users WHERE id = ?)
    GROUP BY u.id
    ORDER BY u.name
");
$stmt->execute([$_SESSION['user_id']]);
$patients = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Patients - HMS</title>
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
      <a href="patients.php" class="active"><i class="bi bi-people"></i> My Patients</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-people"></i> My Patients</h2>
      
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient Name</th>
              <th>Email</th>
              <th>Visits</th>
              <th>Last Visit</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($patients as $patient): ?>
            <tr>
              <td><?=htmlspecialchars($patient['name'])?></td>
              <td><?=htmlspecialchars($patient['email'])?></td>
              <td><span class="badge bg-primary"><?=$patient['appointment_count']?></span></td>
              <td><?=$patient['last_visit'] ? date('M d, Y', strtotime($patient['last_visit'])) : 'N/A'?></td>
              <td>
                <a href="patient_details.php?id=<?=$patient['id']?>" class="btn btn-sm btn-info">
                  <i class="bi bi-eye"></i> View Details
                </a>
                <a href="issue_prescription.php?patient_id=<?=$patient['id']?>" class="btn btn-sm btn-success">
                  <i class="bi bi-prescription"></i> Rx
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($patients)): ?>
        <div class="alert alert-info">No patients yet.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
