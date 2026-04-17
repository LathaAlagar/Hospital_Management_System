<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';
$err_msg = '';

// Handle actions
if(isset($_GET['action']) && isset($_GET['id'])){
    $apt_id = (int)$_GET['id'];
    
    if($_GET['action'] === 'approve'){
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'Approved' WHERE id = ?");
        $stmt->execute([$apt_id]);
        
        // Send notification to doctor
        $stmt = $pdo->prepare("SELECT doctor_id, patient_id FROM appointments WHERE id = ?");
        $stmt->execute([$apt_id]);
        $apt = $stmt->fetch();
        
        $stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
        $stmt->execute([$apt['patient_id']]);
        $patient_name = $stmt->fetch()['name'];
        
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, title, message, type)
            VALUES (?, ?, ?, 'appointment')
        ");
        $stmt->execute([$apt['doctor_id'], 'Appointment Approved', 'Appointment with ' . $patient_name . ' has been approved']);
        
        $msg = 'Appointment approved!';
    } elseif($_GET['action'] === 'reject'){
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'Rejected' WHERE id = ?");
        $stmt->execute([$apt_id]);
        $msg = 'Appointment rejected!';
    }
}

$filter = $_GET['filter'] ?? 'all';
$query = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
                 p.name as patient_name, d.name as doctor_name, p.id as patient_id, d.id as doctor_id
          FROM appointments a
          JOIN users p ON a.patient_id = p.id
          JOIN users d ON a.doctor_id = d.id";

if($filter === 'pending'){
    $query .= " WHERE a.status = 'Pending'";
} elseif($filter === 'approved'){
    $query .= " WHERE a.status = 'Approved'";
}

$query .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $pdo->query($query);
$appointments = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Appointments - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #28a745; color: white; }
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
      <h6 class="mb-3">RECEPTIONIST MENU</h6>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php" class="active"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="queue.php"><i class="bi bi-list-ul"></i> Daily Queue</a>
      <a href="notify_doctor.php"><i class="bi bi-bell"></i> Notify Doctor</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-calendar-event"></i> Manage Appointments</h2>
      
      <?php if($msg): ?>
        <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
      <?php endif; ?>
      
      <div class="mb-3">
        <a href="?filter=all" class="btn <?=$filter === 'all' ? 'btn-success' : 'btn-outline-success'?>">All</a>
        <a href="?filter=pending" class="btn <?=$filter === 'pending' ? 'btn-success' : 'btn-outline-success'?>">Pending</a>
        <a href="?filter=approved" class="btn <?=$filter === 'approved' ? 'btn-success' : 'btn-outline-success'?>">Approved</a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Patient</th>
              <th>Doctor</th>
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
              <td><?=htmlspecialchars($apt['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($apt['appointment_date']))?></td>
              <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
              <td>
                <span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : ($apt['status'] === 'Pending' ? 'warning' : 'danger')?>">
                  <?=$apt['status']?>
                </span>
              </td>
              <td>
                <?php if($apt['status'] === 'Pending'): ?>
                  <a href="?filter=<?=$filter?>&action=approve&id=<?=$apt['id']?>" class="btn btn-sm btn-success" title="Approve" onclick="return confirm('Approve this appointment?')">
                    <i class="bi bi-check-circle"></i>
                  </a>
                  <a href="?filter=<?=$filter?>&action=reject&id=<?=$apt['id']?>" class="btn btn-sm btn-danger" title="Reject" onclick="return confirm('Reject this appointment?')">
                    <i class="bi bi-x-circle"></i>
                  </a>
                <?php endif; ?>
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
