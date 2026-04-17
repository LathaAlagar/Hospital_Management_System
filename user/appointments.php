<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';
$err_msg = '';

// Book appointment
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'book'){
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    
    if(!$doctor_id || !$appointment_date || !$appointment_time){
        $err_msg = 'All fields are required';
    } else if(strtotime($appointment_date) < strtotime(date('Y-m-d'))){
        $err_msg = 'Cannot book appointment for past date';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time, status)
                VALUES (?, ?, ?, ?, 'Pending')
            ");
            $stmt->execute([$doctor_id, $_SESSION['user_id'], $appointment_date, $appointment_time]);
            $msg = 'Appointment booked successfully (pending doctor approval)!';
        } catch(Exception $e){
            $err_msg = 'Error booking appointment: ' . $e->getMessage();
        }
    }
}

// Get all appointments for this patient
$stmt = $pdo->prepare("
    SELECT a.id, a.appointment_date, a.appointment_time, a.status, d.name as doctor_name, d.id as doctor_id,
           dp.specialization
    FROM appointments a
    JOIN users d ON a.doctor_id = d.id
    WHERE a.patient_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();

// Get available doctors
$stmt = $pdo->query("SELECT u.id, u.name FROM users u WHERE u.role = 'doctor' AND u.status = 'active'");
$doctors = $stmt->fetchAll();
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
  .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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
      <h6 class="mb-3">PATIENT MENU</h6>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="appointments.php" class="active"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medical_history.php"><i class="bi bi-clipboard-data"></i> Medical History</a>
      <a href="profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-calendar-event"></i> My Appointments</h2>
      
      <?php if($msg): ?>
        <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
      <?php endif; ?>
      
      <?php if($err_msg): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($err_msg)?></div>
      <?php endif; ?>

      <!-- Book Appointment Form -->
      <div class="card form-container mb-4">
        <h5 class="mb-3"><i class="bi bi-plus-circle"></i> Book New Appointment</h5>
        <form method="post">
          <input type="hidden" name="action" value="book">
          <div class="row">
            <div class="col-md-4">
              <label class="form-label">Select Doctor *</label>
              <select name="doctor_id" class="form-select" required>
                <option value="">-- Choose Doctor --</option>
                <?php foreach($doctors as $doc): ?>
                  <option value="<?=$doc['id']?>"><?=htmlspecialchars($doc['name'])?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Appointment Date *</label>
              <input type="date" name="appointment_date" class="form-control" min="<?=date('Y-m-d')?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Time *</label>
              <input type="time" name="appointment_time" class="form-control" required>
            </div>
          </div>
          <div class="mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Book Appointment</button>
          </div>
        </form>
      </div>

      <!-- My Appointments List -->
      <h5 class="mt-4">My Appointments</h5>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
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
              <td>
                <span class="badge bg-<?=$apt['status'] === 'Approved' ? 'success' : ($apt['status'] === 'Pending' ? 'warning' : 'danger')?>">
                  <?=$apt['status']?>
                </span>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($appointments)): ?>
        <div class="alert alert-info">No appointments yet. Book one above!</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
