<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Check if already logged in
if(isset($_SESSION['role']) && isset($_SESSION['user_id'])){
    if($_SESSION['role'] === 'admin') header('Location: ../admin/dashboard.php');
    elseif($_SESSION['role'] === 'doctor') header('Location: ../doctor/dashboard.php');
    elseif($_SESSION['role'] === 'receptionist') header('Location: ../receptionist/dashboard.php');
    elseif($_SESSION['role'] === 'pharmacist') header('Location: ../pharmacist/dashboard.php');
    else header('Location: ../user/dashboard.php');
    exit;
}

$err = '';
$email = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if(empty($email) || empty($password)){
        $err = 'Please enter both email and password';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if($user){
                $password_hash = md5($password);
                if($password_hash === $user['password']){
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    
                    if($user['role'] === 'admin') header('Location: ../admin/dashboard.php', true, 303);
                    elseif($user['role'] === 'doctor') header('Location: ../doctor/dashboard.php', true, 303);
                    elseif($user['role'] === 'receptionist') header('Location: ../receptionist/dashboard.php', true, 303);
                    elseif($user['role'] === 'pharmacist') header('Location: ../pharmacist/dashboard.php', true, 303);
                    else header('Location: ../user/dashboard.php', true, 303);
                    exit;
                } else {
                    $err = 'Invalid password';
                }
            } else {
                $err = 'Email not found';
            }
        } catch (Exception $e) {
            $err = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login - HMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
  .card { border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
  .form-control, .form-select { border: 1px solid #ddd; }
  .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
</style>
</head>
<body class="d-flex align-items-center">
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h3 class="mb-4 text-center"><i class="bi bi-hospital"></i> Sign In</h3>
        <?php if($err): ?><div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> <?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method="post" action="">
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="admin@hms.test" value="<?=htmlspecialchars($email)?>" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Your password" required>
          </div>
          <div class="d-grid mb-3"><button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Sign In</button></div>
        </form>
        <hr>
        <small class="text-muted d-block text-center">
          <strong>Demo Accounts:</strong><br>
          Admin: admin@hms.test / admin123<br>
          Doctor: karthik@hms.test / doctor123<br>
          Patient: anjan@hms.test / user123
        </small>
        <div class="mt-3 text-center">
          <a href="../index.php" class="btn btn-sm btn-outline-secondary">← Back to Home</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
