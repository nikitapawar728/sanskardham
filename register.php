<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '') {
        $err = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Please enter a valid email.';
    } elseif ($password !== $confirm_password) {
        $err = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $err = 'Password must be at least 6 characters long.';
    } else {
        // Is email taken?
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $err = 'Email already registered.';
        } else {
            // Unique username from email local part
            $base = explode('@', $email)[0];
            $username = $base;
            $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
            for ($i = 1; ; $i++) {
                $check->bind_param('s', $username);
                $check->execute();
                $check->store_result();
                if ($check->num_rows === 0) break;
                $username = $base . $i;
            }

            $hash = password_hash($password, PASSWORD_BCRYPT);
            $role_id = 3; // default = student

            $ins = $conn->prepare("INSERT INTO users (role_id, username, email, password_hash, full_name, status) VALUES (?,?,?,?,?,'active')");
            $ins->bind_param('issss', $role_id, $username, $email, $hash, $full_name);
            $ins->execute();

            $user_id = $ins->insert_id;

            // Optional: create student profile row
            $stu = $conn->prepare("INSERT INTO students (user_id, class_id, admission_date) VALUES (?, NULL, CURDATE())");
            $stu->bind_param('i', $user_id);
            $stu->execute();

            // Log in
            $_SESSION['user_id']   = $user_id;
            $_SESSION['role_id']   = $role_id;
            $_SESSION['username']  = $username;
            $_SESSION['full_name'] = $full_name;

            header('Location: dashboard.php');
            exit();
        }
    }
}
?>

<?php include __DIR__ . '/partials/header.php'; ?>

<style>
.auth-page-container {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 85vh;
  display: flex;
  align-items: center;
  padding: 3rem 0;
}

.auth-box {
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(8px);
  padding: 2.5rem;
  border-radius: 1.2rem;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  max-width: 450px;
  width: 100%;
  margin: 0 auto;
}

.auth-box h2 {
  margin-bottom: 1.5rem;
  font-weight: 800;
  color: #0f172a;
  text-align: center;
}

.alert.error {
  background: #fee2e2;
  color: #b91c1c;
  padding: 0.75rem;
  border-radius: 8px;
  font-weight: 600;
  margin-bottom: 1rem;
  border: 1px solid #fecaca;
}

.form-label {
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
  display: block;
}

.form-control {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
  margin-bottom: 1rem;
  transition: border-color 0.2s ease;
}

.form-control:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-primary-custom {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  border: none;
  padding: 0.75rem;
  border-radius: 10px;
  width: 100%;
  font-weight: 700;
  font-size: 1rem;
  cursor: pointer;
  transition: transform 0.2s ease;
}

.btn-primary-custom:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.auth-links {
  text-align: center;
  margin-top: 1rem;
  color: #64748b;
}

.auth-links a {
  color: #667eea;
  font-weight: 600;
  text-decoration: none;
}
</style>

<div class="auth-page-container">
  <div class="container">
<div class="auth-box">
  <h2>Create Account</h2>
      <?php if ($err): ?>
        <div class="alert error"><?= htmlspecialchars($err) ?></div>
      <?php endif; ?>
      
      <form method="post" autocomplete="on">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" 
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required 
               placeholder="Enter your full name">
        
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" 
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required 
               placeholder="your.email@example.com" autocomplete="username">
        
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required 
               placeholder="Minimum 6 characters" autocomplete="new-password" minlength="6">
        
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required 
               placeholder="Re-enter your password" autocomplete="new-password" minlength="6">
        
        <button class="btn btn-primary-custom" type="submit">Create Account</button>
  </form>
      
      <div class="auth-links">
        Already have an account? <a href="login.php">Login here</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
