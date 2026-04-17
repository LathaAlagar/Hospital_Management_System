<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist'){
    header('Location: ../auth/login.php'); exit;
}

// Get today's appointments sorted by time
$stmt = $pdo->query("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status,
           p.name as patient_name, d.name as doctor_name, p.phone, p.email
    FROM appointments a
    JOIN users p ON a.patient_id = p.id
    JOIN users d ON a.doctor_id = d.id
    WHERE DATE(a.appointment_date) = CURDATE() AND a.status = 'Approved'
    ORDER BY a.appointment_time ASC
");
$today_queue = $stmt->fetchAll();

// Get upcoming appointments
$stmt = $pdo->query("
    SELECT a.appointment_date, COUNT(*) as count
    FROM appointments a
    WHERE a.appointment_date > CURDATE() AND a.status = 'Approved'
    GROUP BY DATE(a.appointment_date)
    ORDER BY a.appointment_date ASC
    LIMIT 7
");
$upcoming = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daily Queue - HMS</title>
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
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="queue.php" class="active"><i class="bi bi-list-ul"></i> Daily Queue</a>
      <a href="notify_doctor.php"><i class="bi bi-bell"></i> Notify Doctor</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-list-ul"></i> Today's Appointment Queue - <?=date('M d, Y')?></h2>
      
      <div class="row mb-4">
        <div class="col-md-8">
          <h5>Today's Schedule</h5>
          <div class="table-responsive">
            <table class="table table-striped table-sm">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Time</th>
                  <th>Patient</th>
                  <th>Doctor</th>
                  <th>Phone</th>
                </tr>
              </thead>
              <tbody>
                <?php $counter = 1; foreach($today_queue as $apt): ?>
                <tr class="<?=$counter === 1 ? 'table-success' : ''?>">
                  <td><strong><?=$counter?></strong></td>
                  <td><?=date('H:i', strtotime($apt['appointment_time']))?></td>
                  <td><?=htmlspecialchars($apt['patient_name'])?></td>
                  <td><?=htmlspecialchars($apt['doctor_name'])?></td>
                  <td><?=htmlspecialchars($apt['phone'] ?? 'N/A')?></td>
                </tr>
                <?php $counter++; endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php if(empty($today_queue)): ?>
            <div class="alert alert-info">No appointments for today.</div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <h5>Upcoming Days</h5>
          <div class="list-group">
            <?php foreach($upcoming as $day): ?>
            <div class="list-group-item">
              <strong><?=date('M d', strtotime($day['appointment_date']))?></strong>
              <span class="badge bg-info float-end"><?=$day['count']?> appointments</span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div>
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print Queue</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
