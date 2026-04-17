<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header('Location: ../auth/login.php'); exit;
}

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'deactivate' && isset($_GET['id'])){
    $user_id = (int)$_GET['id'];
    if($user_id !== 1){ // Don't deactivate super admin
        $stmt = $pdo->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
        $stmt->execute([$user_id]);
        $msg = '<div class="alert alert-success">User deactivated successfully!</div>';
    }
}

if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'activate' && isset($_GET['id'])){
    $user_id = (int)$_GET['id'];
    $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
    $stmt->execute([$user_id]);
    $msg = '<div class="alert alert-success">User activated successfully!</div>';
}

if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])){
    $user_id = (int)$_GET['id'];
    if($user_id !== 1 && $user_id !== $_SESSION['user_id']){
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $msg = '<div class="alert alert-success">User deleted successfully!</div>';
    }
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manage Users - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #f5f7fa; }
  .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%); color: white; }
  .sidebar { background: white; border-right: 1px solid #ddd; min-height: 100vh; padding: 20px; }
  .sidebar a { text-decoration: none; color: #333; padding: 10px 15px; display: block; border-radius: 5px; margin-bottom: 5px; }
  .sidebar a:hover, .sidebar a.active { background: #0d6efd; color: white; }
  .status-active { color: green; font-weight: bold; }
  .status-inactive { color: red; font-weight: bold; }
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
      <h2 class="mb-4"><i class="bi bi-people"></i> Manage Users</h2>
      
      <?=$msg?>
      
      <div class="mb-3">
        <a href="add_user.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New User</a>
      </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Created</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($users as $user): ?>
            <tr>
              <td><?=$user['id']?></td>
              <td><?=htmlspecialchars($user['name'])?></td>
              <td><?=htmlspecialchars($user['email'])?></td>
              <td>
                <span class="badge bg-<?=$user['role'] === 'admin' ? 'danger' : ($user['role'] === 'doctor' ? 'primary' : 'success')?>">
                  <?=ucfirst($user['role'])?>
                </span>
              </td>
              <td>
                <span class="<?=$user['status'] === 'active' ? 'status-active' : 'status-inactive'?>">
                  <?=ucfirst($user['status'])?>
                </span>
              </td>
              <td><?=date('M d, Y', strtotime($user['created_at']))?></td>
              <td>
                <a href="edit_user.php?id=<?=$user['id']?>" class="btn btn-sm btn-info" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <?php if($user['id'] !== 1 && $user['id'] !== $_SESSION['user_id']): ?>
                  <?php if($user['status'] === 'active'): ?>
                    <a href="?action=deactivate&id=<?=$user['id']?>" class="btn btn-sm btn-warning" title="Deactivate" onclick="return confirm('Deactivate this user?')">
                      <i class="bi bi-lock"></i>
                    </a>
                  <?php else: ?>
                    <a href="?action=activate&id=<?=$user['id']?>" class="btn btn-sm btn-success" title="Activate">
                      <i class="bi bi-unlock"></i>
                    </a>
                  <?php endif; ?>
                  <a href="?action=delete&id=<?=$user['id']?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this user permanently?')">
                    <i class="bi bi-trash"></i>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if(empty($users)): ?>
        <div class="alert alert-info">No users found.</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>
