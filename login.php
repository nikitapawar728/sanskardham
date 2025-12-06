<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $err = 'Email and password are required.';
    } else {
        $stmt = $conn->prepare("
            SELECT id, role_id, username, full_name, password_hash, status
            FROM users
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $role_id, $username, $full_name, $password_hash, $status);
            $stmt->fetch();

            $ok = false;
            if ($status === 'active') {
                // If stored value looks like a bcrypt hash, use password_verify
                if (is_string($password_hash) && substr($password_hash,0,4) === '$2y$') {
                    if (password_verify($password, $password_hash)) $ok = true;
                } else {
                    // fallback: direct plain-text compare (for your seeded plain passwords)
                    if ($password === $password_hash) $ok = true;
                }
            }

            if ($ok) {
                $_SESSION['user_id']   = (int)$id;
                $_SESSION['role_id']   = (int)$role_id;
                $_SESSION['username']  = $username;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['user']      = true;
                $stmt->close();
                header('Location: dashboard.php');
                exit();
            }
        }
        $stmt->close();
        $err = 'Invalid credentials';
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
      <h2>Welcome Back</h2>
  <?php if ($err): ?>
    <div class="alert error"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <form method="post" autocomplete="on">
        <label class="form-label">Email Address</label>
        <input class="form-control" type="email" name="email" required 
               placeholder="your.email@example.com" autocomplete="username"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required 
               placeholder="Enter your password" autocomplete="current-password">
        
    <button class="btn btn-primary-custom" type="submit">Login</button>
  </form>
      
      <div class="auth-links">
        Don't have an account? <a href="register.php">Register here</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
