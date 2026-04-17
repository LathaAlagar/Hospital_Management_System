<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if(!isset($_SESSION['user_id'])){ header('Location: ../auth/login.php'); exit; }
$success = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $doctor_id = $_POST['doctor_id'];
    $user_id = $_SESSION['user_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $stmt = $pdo->prepare('INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time, status, created_at) VALUES (?,?,?,?,?,NOW())');
    $stmt->execute([$doctor_id, $user_id, $date, $time, 'Pending']);
    $success = 'Appointment requested.';
}
$doctors = $pdo->query('SELECT id,name,specialization FROM doctors')->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container py-4">
  <h3>Book Appointment</h3>
  <?php if($success):?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif; ?>
  <form method="post">
    <div class="mb-2"><select name="doctor_id" class="form-select">
      <?php foreach($doctors as $d) echo "<option value='{$d['id']}'>".htmlspecialchars($d['name'])." (".htmlspecialchars($d['specialization']).")</option>"; ?>
    </select></div>
    <div class="mb-2"><input type="date" name="date" class="form-control" required></div>
    <div class="mb-2"><input type="time" name="time" class="form-control" required></div>
    <div class="d-grid"><button class="btn btn-primary">Submit</button></div>
  </form>
</main>
</body>
</html>
