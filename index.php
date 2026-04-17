<?php
session_start();
require_once __DIR__ . '/includes/db.php';

// Redirect if already logged in
if(isset($_SESSION['role'])){
    if($_SESSION['role'] === 'admin') header('Location: admin/dashboard.php');
    elseif($_SESSION['role'] === 'doctor') header('Location: doctor/dashboard.php');
    elseif($_SESSION['role'] === 'receptionist') header('Location: receptionist/dashboard.php');
    elseif($_SESSION['role'] === 'pharmacist') header('Location: pharmacist/dashboard.php');
    else header('Location: user/dashboard.php');
    exit;
}

$error = '';
$email = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if(empty($email) || empty($password)){
        $error = 'Please enter both email and password';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if($user && md5($password) === $user['password']){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                if($user['role'] === 'admin') header('Location: admin/dashboard.php', true, 303);
                elseif($user['role'] === 'doctor') header('Location: doctor/dashboard.php', true, 303);
                elseif($user['role'] === 'receptionist') header('Location: receptionist/dashboard.php', true, 303);
                elseif($user['role'] === 'pharmacist') header('Location: pharmacist/dashboard.php', true, 303);
                else header('Location: user/dashboard.php', true, 303);
                exit;
            }
            $error = 'Invalid email or password';
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HMS - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      body { background-color: #f5f7fa; }
      .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
      .navbar-brand { color: white !important; font-size: 1.5em; }
      header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; }
      .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s; }
      .card:hover { transform: translateY(-5px); box-shadow: 0 8px 12px rgba(0,0,0,0.15); }
      #login { margin-top: 40px; }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark px-3">
      <div class="container">
        <span class="navbar-brand mb-0"><i class="bi bi-hospital"></i> Hospital Management System</span>
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link text-white" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#features">Features</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="#login">Login</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <header class="text-white py-5 mb-4" id="home">
      <div class="container text-center">
        <h1 class="fw-bolder" style="font-size: 3em;"><i class="bi bi-hospital"></i> Hospital Management System</h1>
        <p class="lead mt-3">Complete Patient Care & Administrative Platform</p>
      </div>
    </header>

    <main class="container mb-5">
      <section id="features" class="mb-5">
        <h2 class="mb-4 text-center">Platform Features</h2>
        <div class="row g-4">
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-person-check text-primary"></i> Patient Portal</h5>
              <p class="card-text small text-muted">Book appointments, view prescriptions, track medical history, manage profile</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-stethoscope text-success"></i> Doctor Dashboard</h5>
              <p class="card-text small text-muted">Manage appointments, access patient records, issue prescriptions</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-shield-check text-info"></i> Admin Panel</h5>
              <p class="card-text small text-muted">User management, system monitoring, comprehensive reports</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-calendar-check text-warning"></i> Receptionist Tools</h5>
              <p class="card-text small text-muted">Approve appointments, manage queue, notify doctors</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-capsule text-danger"></i> Pharmacy Management</h5>
              <p class="card-text small text-muted">Dispense prescriptions, track inventory, monitor expiry dates</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="card p-4 h-100">
              <h5 class="card-title"><i class="bi bi-robot text-secondary"></i> AI Assistant</h5>
              <p class="card-text small text-muted">Health guidance, symptom checker, emergency support</p>
            </div>
          </div>
        </div>
      </section>

      <section id="login" class="row justify-content-center mb-5">
        <div class="col-md-6 col-lg-5">
          <div class="card p-4 shadow">
            <h4 class="mb-4 text-center"><i class="bi bi-lock"></i> Sign In to HMS</h4>
            <?php if($error): ?><div class="alert alert-danger small"><i class="bi bi-exclamation-circle"></i> <?=htmlspecialchars($error)?></div><?php endif; ?>
            <form method="post" action="">
              <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@hms.test" value="<?=htmlspecialchars($email)?>" required autofocus>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Your password" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-box-arrow-in-right"></i> Login</button>
              </div>
            </form>
            
            <hr class="my-4">
            <h6 class="mb-3 text-center">Demo Credentials</h6>
            <div class="row g-2 small">
              <div class="col-6">
                <div class="p-2 bg-light rounded">
                  <strong class="d-block mb-1"><i class="bi bi-shield-check"></i> Admin</strong>
                  <code>admin@hms.test</code><br>
                  <code>admin123</code>
                </div>
              </div>
              <div class="col-6">
                <div class="p-2 bg-light rounded">
                  <strong class="d-block mb-1"><i class="bi bi-stethoscope"></i> Doctor</strong>
                  <code>karthik@hms.test</code><br>
                  <code>doctor123</code>
                </div>
              </div>
              <div class="col-6">
                <div class="p-2 bg-light rounded">
                  <strong class="d-block mb-1"><i class="bi bi-person-check"></i> Patient</strong>
                  <code>anjan@hms.test</code><br>
                  <code>user123</code>
                </div>
              </div>
              <div class="col-6">
                <div class="p-2 bg-light rounded">
                  <strong class="d-block mb-1"><i class="bi bi-capsule"></i> Pharmacist</strong>
                  <code>brundha@doctor.com</code><br>
                  <code>pharma123</code>
                </div>
              </div>
              <div class="col-12">
                <div class="p-2 bg-light rounded">
                  <strong class="d-block mb-1"><i class="bi bi-calendar-check"></i> Receptionist</strong>
                  <code>receptionist@hms.test</code><br>
                  <code>rec123</code>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
      <div class="container">
        <p class="mb-0">Hospital Management System v1.0 | Built with PHP + MySQL + Bootstrap</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
          </div>
        </div>
      </section>
    </main>

    <footer class="border-top text-center py-3 mt-5 bg-light">
      <small>&copy; 2026 Hospital Management System Demo</small>
    </footer>

  </body>
</html>
