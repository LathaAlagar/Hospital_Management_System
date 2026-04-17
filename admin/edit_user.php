<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

if(!isset($_GET['id'])){
    header('Location: users.php'); exit;
}

$user_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user){
    header('Location: users.php'); exit;
}

$err = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $password = $_POST['password'] ?? '';
    
    if(!$name || !$email){
        $err = 'Name and email are required';
    } else {
        try {
            if(!empty($password)){
                if(strlen($password) < 6){
                    $err = 'Password must be at least 6 characters';
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ? WHERE id = ?");
                    $stmt->execute([$name, $email, md5($password), $role, $user_id]);
                    $success = 'User updated successfully!';
                }
            } else {
                $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$name, $email, $role, $user_id]);
                $success = 'User updated successfully!';
            }
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } catch(Exception $e){
            $err = 'Error updating user: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit User - HMS</title>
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
      <a href="users.php" class="active"><i class="bi bi-people"></i> Manage Users</a>
      <a href="add_user.php"><i class="bi bi-person-plus"></i> Add User</a>
      <a href="appointments.php"><i class="bi bi-calendar-event"></i> Appointments</a>
      <a href="reports.php"><i class="bi bi-file-earmark-pdf"></i> Reports</a>
    </div>
    
    <div class="col-md-10 p-4">
      <h2 class="mb-4"><i class="bi bi-pencil"></i> Edit User: <?=htmlspecialchars($user['name'])?></h2>
      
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
                <label class="form-label">User ID</label>
                <input type="text" class="form-control" value="<?=$user['id']?>" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?=htmlspecialchars($user['name'])?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($user['email'])?>" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Role *</label>
                <select name="role" class="form-select" required>
                  <option value="user" <?=$user['role'] === 'user' ? 'selected' : ''?>>Patient</option>
                  <option value="doctor" <?=$user['role'] === 'doctor' ? 'selected' : ''?>>Doctor</option>
                  <option value="receptionist" <?=$user['role'] === 'receptionist' ? 'selected' : ''?>>Receptionist</option>
                  <option value="pharmacist" <?=$user['role'] === 'pharmacist' ? 'selected' : ''?>>Pharmacist</option>
                  <option value="admin" <?=$user['role'] === 'admin' ? 'selected' : ''?>>Admin</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control" placeholder="Optional">
                <small class="text-muted">If provided, must be at least 6 characters</small>
              </div>

              <div class="mb-3">
                <label class="form-label">Account Status</label>
                <input type="text" class="form-control" value="<?=ucfirst($user['status'])?>" disabled>
              </div>

              <div class="mb-3">
                <label class="form-label">Created</label>
                <input type="text" class="form-control" value="<?=date('M d, Y H:i', strtotime($user['created_at']))?>" disabled>
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> Update User</button>
                <a href="users.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-info-circle"></i> User Details</h5>
              <p><strong>Email:</strong> <?=htmlspecialchars($user['email'])?></p>
              <p><strong>Role:</strong> <span class="badge bg-<?=$user['role'] === 'admin' ? 'danger' : ($user['role'] === 'doctor' ? 'primary' : 'success')?>"><?=ucfirst($user['role'])?></span></p>
              <p><strong>Status:</strong> <span class="<?=$user['status'] === 'active' ? 'text-success' : 'text-danger'?> fw-bold"><?=ucfirst($user['status'])?></span></p>
            </div>
          </div>

          <div class="card">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-shield-check"></i> Security Info</h5>
              <p><small class="text-muted">Password is stored as MD5 hash (demo only - use bcrypt in production)</small></p>
              <p><small class="text-muted">Last Updated: <?=date('M d, Y H:i', strtotime($user['updated_at']))?></small></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
