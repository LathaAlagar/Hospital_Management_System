<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'user'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';
$err_msg = '';

// Get patient details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$patient = $stmt->fetch();

// Get medical record
$stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$medical = $stmt->fetch();

// Handle profile update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if(!$name || !$email){
        $err_msg = 'Name and email are required';
    } else {
        try {
            // Update user
            if(!empty($password)){
                if(strlen($password) < 6){
                    $err_msg = 'Password must be at least 6 characters';
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                    $stmt->execute([$name, md5($password), $email, $_SESSION['user_id']]);
                }
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->execute([$name, $email, $_SESSION['user_id']]);
            }
            
            // Update or create medical record
            if($medical){
                $stmt = $pdo->prepare("UPDATE patients SET dob = ?, phone = ? WHERE user_id = ?");
                $stmt->execute([$dob ?: NULL, $phone, $_SESSION['user_id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO patients (user_id, dob, phone) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $dob ?: NULL, $phone]);
            }
            
            $_SESSION['name'] = $name;
            $msg = 'Profile updated successfully!';
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $patient = $stmt->fetch();
            
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $medical = $stmt->fetch();
        } catch(Exception $e){
            $err_msg = 'Error updating profile: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Profile - HMS</title>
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
      <a href="prescriptions.php"><i class="bi bi-prescription"></i> Prescriptions</a>
      <a href="medical_history.php"><i class="bi bi-clipboard-data"></i> Medical History</a>
      <a href="profile.php" class="active"><i class="bi bi-person-circle"></i> Profile</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-person-circle"></i> My Profile</h2>
      
      <?php if($msg): ?>
        <div class="alert alert-success"><?=htmlspecialchars($msg)?></div>
      <?php endif; ?>
      
      <?php if($err_msg): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($err_msg)?></div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-8">
          <div class="form-container">
            <h5 class="mb-4">Edit Profile</h5>
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?=htmlspecialchars($patient['name'])?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($patient['email'])?>" required>
              </div>

              <h6 class="mt-4 mb-3">Medical Information</h6>

              <div class="mb-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" class="form-control" value="<?=$medical && $medical['dob'] ? $medical['dob'] : ''?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" value="<?=htmlspecialchars($medical['phone'] ?? '')?>">
              </div>

              <h6 class="mt-4 mb-3">Password (Leave blank to keep current)</h6>

              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Optional (min 6 characters)">
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Save Changes</button>
                <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-info-circle"></i> Account Info</h5>
              <p><strong>ID:</strong> #<?=$patient['id']?></p>
              <p><strong>Member Since:</strong> <?=date('M d, Y', strtotime($patient['created_at']))?></p>
              <p><strong>Status:</strong> <span class="badge bg-<?=$patient['status'] === 'active' ? 'success' : 'danger'?>"><?=ucfirst($patient['status'])?></span></p>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-shield-check"></i> Security</h5>
              <p><small class="text-muted">Keep your password secure. Never share it with anyone.</small></p>
              <p><small class="text-muted">Last updated: <?=date('M d, Y', strtotime($patient['updated_at']))?></small></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
