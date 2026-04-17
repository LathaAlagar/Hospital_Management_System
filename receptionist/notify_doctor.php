<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'receptionist'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';
$err = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if(!$doctor_id || !$title || !$message){
        $err = 'All fields are required';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO notifications (user_id, title, message, type)
            VALUES (?, ?, ?, 'message')
        ");
        $stmt->execute([$doctor_id, $title, $message]);
        $msg = 'Notification sent to doctor!';
    }
}

// Get all doctors
$stmt = $pdo->query("SELECT id, name FROM users WHERE role = 'doctor' AND status = 'active' ORDER BY name");
$doctors = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Notify Doctor - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #28a745; color: white; }
  .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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
      <a href="queue.php"><i class="bi bi-list-ul"></i> Daily Queue</a>
      <a href="notify_doctor.php" class="active"><i class="bi bi-bell"></i> Notify Doctor</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-bell"></i> Send Notification to Doctor</h2>
      
      <div class="row">
        <div class="col-md-6">
          <div class="form-container">
            <?php if($msg): ?>
              <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
            <?php endif; ?>
            
            <?php if($err): ?>
              <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Select Doctor *</label>
                <select name="doctor_id" class="form-select" required>
                  <option value="">-- Choose Doctor --</option>
                  <?php foreach($doctors as $doc): ?>
                    <option value="<?=$doc['id']?>">Dr. <?=htmlspecialchars($doc['name'])?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Title *</label>
                <input type="text" name="title" class="form-control" placeholder="e.g., Important Update" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Message *</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Enter your message..." required></textarea>
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-success"><i class="bi bi-send"></i> Send Notification</button>
                <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-info-circle"></i> Notification Examples</h5>
              <ul class="small">
                <li><strong>Patient Confirmation:</strong> Patient John Doe confirmed appointment at 2 PM with you today.</li>
                <li><strong>Urgent Note:</strong> Patient has allergies - check before treatment.</li>
                <li><strong>Schedule Change:</strong> One appointment moved to 3 PM. Prepare accordingly.</li>
              </ul>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-stoplights"></i> Available Doctors</h5>
              <div class="list-group list-group-sm">
                <?php foreach($doctors as $doc): ?>
                <div class="list-group-item">
                  <i class="bi bi-person-check"></i> Dr. <?=htmlspecialchars($doc['name'])?>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
