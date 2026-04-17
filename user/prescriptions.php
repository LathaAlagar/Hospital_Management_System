<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header('Location: ../auth/login.php'); exit;
}

// Handle prescription download as PDF
if(isset($_GET['download']) && isset($_GET['id'])){
    $rx_id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("
        SELECT p.*, d.name as doctor_name, u.name as patient_name, u.email
        FROM prescriptions p
        JOIN users d ON p.doctor_id = d.id
        JOIN users u ON p.patient_id = u.id
        WHERE p.id = ? AND p.patient_id = ?
    ");
    $stmt->execute([$rx_id, $_SESSION['user_id']]);
    $rx = $stmt->fetch();
    
    if($rx){
        // Generate simple HTML/Text version (in real project, use TCPDF or similar)
        $filename = "prescription_" . $rx_id . "_" . date('Ymd') . ".txt";
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        echo "===========================================\n";
        echo "PRESCRIPTION\n";
        echo "===========================================\n\n";
        echo "Patient: " . $rx['patient_name'] . "\n";
        echo "Email: " . $rx['email'] . "\n";
        echo "Date: " . date('M d, Y', strtotime($rx['created_at'])) . "\n\n";
        
        echo "Doctor: Dr. " . $rx['doctor_name'] . "\n\n";
        
        echo "PRESCRIPTION DETAILS:\n";
        echo "-----------\n";
        echo "Medicine: " . $rx['medicine'] . "\n";
        echo "Dosage: " . ($rx['dosage'] ?? 'Follow doctor instructions') . "\n";
        echo "Duration: " . ($rx['duration'] ?? 'As directed') . "\n\n";
        
        if($rx['diagnosis']){
            echo "Diagnosis: " . $rx['diagnosis'] . "\n\n";
        }
        
        if($rx['notes']){
            echo "Notes: " . $rx['notes'] . "\n\n";
        }
        
        echo "Status: " . ucfirst($rx['issued_status']) . "\n";
        echo "===========================================\n";
        
        exit;
    }
}

// Get all prescriptions for this patient
$stmt = $pdo->prepare("
    SELECT p.id, p.medicine, p.dosage, p.duration, p.diagnosis, p.notes, p.issued_status, p.created_at,
           d.name as doctor_name
    FROM prescriptions p
    JOIN users d ON p.doctor_id = d.id
    WHERE p.patient_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$prescriptions = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Prescriptions - HMS</title>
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
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="prescriptions.php" class="active"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medical_history.php"><i class="bi bi-clipboard-data"></i> Medical History</a>
      <a href="profile.php"><i class="bi bi-person-circle"></i> Profile</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-prescription"></i> My Prescriptions</h2>
      
      <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> You have <strong><?=count($prescriptions)?></strong> prescription(s). Click download icon to get a copy.
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>Medicine</th>
              <th>Dosage</th>
              <th>Duration</th>
              <th>Doctor</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($prescriptions as $rx): ?>
            <tr>
              <td><?=htmlspecialchars($rx['medicine'])?></td>
              <td><?=htmlspecialchars($rx['dosage'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['duration'] ?? '-')?></td>
              <td><?=htmlspecialchars($rx['doctor_name'])?></td>
              <td><?=date('M d, Y', strtotime($rx['created_at']))?></td>
              <td>
                <span class="badge bg-<?=$rx['issued_status'] === 'issued' ? 'success' : 'warning'?>">
                  <?=ucfirst($rx['issued_status'])?>
                </span>
              </td>
              <td>
                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#rxModal<?=$rx['id']?>" title="View">
                  <i class="bi bi-eye"></i>
                </button>
                <a href="?download=true&id=<?=$rx['id']?>" class="btn btn-sm btn-success" title="Download">
                  <i class="bi bi-download"></i>
                </a>
              </td>
            </tr>

            <!-- Modal for prescription details -->
            <div class="modal fade" id="rxModal<?=$rx['id']?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Prescription Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p><strong>Medicine:</strong> <?=htmlspecialchars($rx['medicine'])?></p>
                    <p><strong>Dosage:</strong> <?=htmlspecialchars($rx['dosage'] ?? 'As directed')?></p>
                    <p><strong>Duration:</strong> <?=htmlspecialchars($rx['duration'] ?? 'As directed')?></p>
                    <p><strong>Doctor:</strong> Dr. <?=htmlspecialchars($rx['doctor_name'])?></p>
                    <?php if($rx['diagnosis']): ?>
                      <p><strong>Diagnosis:</strong> <?=htmlspecialchars($rx['diagnosis'])?></p>
                    <?php endif; ?>
                    <?php if($rx['notes']): ?>
                      <p><strong>Notes:</strong> <?=htmlspecialchars($rx['notes'])?></p>
                    <?php endif; ?>
                    <p><strong>Date:</strong> <?=date('M d, Y H:i', strtotime($rx['created_at']))?></p>
                  </div>
                  <div class="modal-footer">
                    <a href="?download=true&id=<?=$rx['id']?>" class="btn btn-success">
                      <i class="bi bi-download"></i> Download
                    </a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($prescriptions)): ?>
        <div class="alert alert-info">No prescriptions yet. Ask your doctor to issue one during your appointment!</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
