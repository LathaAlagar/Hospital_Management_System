<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor' || !isset($_GET['patient_id'])){
    header('Location: ../auth/login.php'); exit;
}

$patient_id = (int)$_GET['patient_id'];

// Verify patient exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

if(!$patient){
    header('Location: patients.php'); exit;
}

$err = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $medicine = $_POST['medicine'] ?? '';
    $dosage = $_POST['dosage'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $diagnosis = $_POST['diagnosis'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if(!$medicine){
        $err = 'Medicine name is required';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO prescriptions 
                (doctor_id, patient_id, medicine, dosage, duration, diagnosis, notes, issued_status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'issued')
            ");
            $stmt->execute([
                $_SESSION['user_id'],
                $patient_id,
                $medicine,
                $dosage,
                $duration,
                $diagnosis,
                $notes
            ]);
            $success = 'Prescription issued successfully!';
        } catch(Exception $e){
            $err = 'Error issuing prescription: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Issue Prescription - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .form-container { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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
      <a href="patients.php"><i class="bi bi-people"></i> My Patients</a>
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-prescription"></i> Issue Prescription</h2>
      
      <div class="row">
        <div class="col-md-8">
          <div class="form-container">
            <?php if($err): ?>
              <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
              <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label class="form-label"><strong>Patient:</strong> <?=htmlspecialchars($patient['name'])?></label>
              </div>

              <div class="mb-3">
                <label class="form-label">Medicine Name *</label>
                <input type="text" name="medicine" class="form-control" placeholder="e.g., Aspirin" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Dosage (e.g., 500mg, 2 tablets)</label>
                <input type="text" name="dosage" class="form-control" placeholder="e.g., 500mg, 2 tablets twice daily">
              </div>

              <div class="mb-3">
                <label class="form-label">Duration (e.g., 7 days, 2 weeks)</label>
                <input type="text" name="duration" class="form-control" placeholder="e.g., 7 days, 2 weeks">
              </div>

              <div class="mb-3">
                <label class="form-label">Diagnosis</label>
                <textarea name="diagnosis" class="form-control" rows="3" placeholder="Enter diagnosis notes..."></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label">Additional Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Any additional instructions..."></textarea>
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Issue Prescription</button>
                <a href="patient_details.php?id=<?=$patient_id?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h6 class="card-title"><i class="bi bi-info-circle"></i> Prescription Tips</h6>
              <ul class="small">
                <li>Be specific with medicine names</li>
                <li>Include dosage and frequency</li>
                <li>Specify duration of treatment</li>
                <li>Add relevant diagnosis</li>
                <li>Include any warnings/precautions</li>
              </ul>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h6 class="card-title"><i class="bi bi-person"></i> Patient Details</h6>
              <p><strong>Name:</strong> <?=htmlspecialchars($patient['name'])?></p>
              <p><strong>Email:</strong> <?=htmlspecialchars($patient['email'])?></p>
              <p><strong>Member Since:</strong> <?=date('M d, Y', strtotime($patient['created_at']))?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
