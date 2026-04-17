<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

$err = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    if(!$name || !$email || !$password){
        $err = 'All fields are required';
    } else if(strlen($password) < 6){
        $err = 'Password must be at least 6 characters';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, 'active')");
            $stmt->execute([$name, $email, md5($password), $role]);
            $success = 'User added successfully! Redirecting...';
            header('refresh:2;url=users.php');
        } catch(Exception $e){
            $err = 'Email already exists or database error';
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Add User - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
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
      <h6 class="mb-3">ADMIN MENU</h6>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
      <a href="users.php"><i class="bi bi-people"></i> Manage Users</a>
      <a href="add_user.php" class="active"><i class="bi bi-person-plus"></i> Add User</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="reports.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-person-plus"></i> Add New User</h2>
      
      <?php if($err): ?>
        <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
      <?php endif; ?>
      
      <?php if($success): ?>
        <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
      <?php endif; ?>

      <div class="row">
        <div class="col-md-6">
          <div class="form-container">
            <form method="post">
              <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?=$_POST['name'] ?? ''?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" value="<?=$_POST['email'] ?? ''?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Password (min 6 chars) *</label>
                <input type="password" name="password" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Role *</label>
                <select name="role" class="form-select" required>
                  <option value="user">Patient</option>
                  <option value="doctor">Doctor</option>
                  <option value="receptionist">Receptionist</option>
                  <option value="pharmacist">Pharmacist</option>
                  <option value="admin">Admin</option>
                </select>
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Add User</button>
                <a href="users.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-info-circle"></i> User Roles</h5>
              <ul class="list-unstyled">
                <li><strong>Patient:</strong> Can book appointments, view prescriptions</li>
                <li><strong>Doctor:</strong> Can view appointments, issue prescriptions</li>
                <li><strong>Receptionist:</strong> Manages appointments and scheduling</li>
                <li><strong>Pharmacist:</strong> Manages prescriptions and medicines</li>
                <li><strong>Admin:</strong> System administration and user management</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
