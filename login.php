<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$existingUser = getCurrentUser();
if ($existingUser !== null) {
    header('Location: ' . dashboardPathForRole($existingUser['role']));
    exit;
}

$selectedRole = 'Admin';
$usernameValue = '';
$errorMessage = '';
$infoMessage = isset($_GET['logged_out']) ? 'You have signed out cleanly.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedRole = trim($_POST['role'] ?? 'Admin');
    $usernameValue = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!in_array($selectedRole, VALID_ROLES, true)) {
        $errorMessage = 'Please select a valid account role.';
    } elseif ($usernameValue === '' || $password === '') {
        $errorMessage = 'Please enter both your username and password.';
    } else {
        try {
            $pdo = getDbConnection();

            $queries = [
                'Admin' => 'SELECT Admin_ID AS id, Name AS name, Username AS username, Password AS password FROM Admin WHERE Username = ?',
                'Teacher' => 'SELECT Teacher_ID AS id, Name AS name, Username AS username, Password AS password FROM Teacher WHERE Username = ?',
                'Student' => 'SELECT Student_ID AS id, Name AS name, Username AS username, Password AS password FROM Student WHERE Username = ?',
            ];

            $stmt = $pdo->prepare($queries[$selectedRole]);
            $stmt->execute([$usernameValue]);
            $record = $stmt->fetch();

            if ($record && password_verify($password, $record['password'])) {
                setSessionUser([
                    'role' => $selectedRole,
                    'id' => $record['id'],
                    'name' => $record['name'],
                    'username' => $record['username'],
                ]);
                header('Location: ' . dashboardPathForRole($selectedRole));
                exit;
            }

            $errorMessage = 'Invalid username or password for the selected role.';
        } catch (Throwable $e) {
            $errorMessage = 'Database connection error. Ensure MySQL is running and schema.sql is imported.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Student Attendance System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="auth-wrapper">
    <section class="auth-card">
      <div class="auth-header">
        <p class="dept-kicker">Department of Computer Science &middot; Gauhati University</p>
        <h1 class="auth-title">Student Attendance System</h1>
        <p class="auth-subtitle">Sign in as Admin, Teacher, or Student to continue.</p>
      </div>

      <form id="login-form" method="post" action="login.php" class="form-stack" novalidate>
        <input type="hidden" id="login-role" name="role" value="<?= e($selectedRole) ?>">

        <div class="form-group">
          <span class="form-label">Account Role</span>
          <div class="role-tabs" role="group" aria-label="Account role">
            <?php foreach (VALID_ROLES as $roleOption): ?>
              <button
                type="button"
                class="role-tab <?= $selectedRole === $roleOption ? 'active' : '' ?>"
                data-role-option="<?= e($roleOption) ?>"
                aria-pressed="<?= $selectedRole === $roleOption ? 'true' : 'false' ?>"
              >
                <?= e($roleOption) ?>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-group">
          <label for="login-username" class="form-label">Username</label>
          <input
            id="login-username"
            name="username"
            type="text"
            class="form-input"
            value="<?= e($usernameValue) ?>"
            placeholder="Enter your username"
            autocomplete="username"
            required
          >
        </div>

        <div class="form-group">
          <label for="login-password" class="form-label">Password</label>
          <div class="password-wrap">
            <input
              id="login-password"
              name="password"
              type="password"
              class="form-input"
              placeholder="Enter your password"
              autocomplete="current-password"
              required
            >
            <button type="button" class="toggle-password" data-toggle-password="login-password">Show</button>
          </div>
        </div>

        <?php if ($errorMessage !== ''): ?>
          <div class="alert alert-error" role="alert"><?= e($errorMessage) ?></div>
        <?php elseif ($infoMessage !== ''): ?>
          <div class="alert alert-success" role="status"><?= e($infoMessage) ?></div>
        <?php endif; ?>

        <button id="login-submit" type="submit" class="btn btn-primary">
          Sign In as <?= e($selectedRole) ?>
        </button>
      </form>

      <div class="demo-box">
        <p class="demo-title">Demo quick-fill accounts</p>
        <div class="demo-buttons">
          <button type="button" class="btn-demo" data-demo-role="Admin" data-demo-user="admin" data-demo-pass="Admin@123">Admin</button>
          <button type="button" class="btn-demo" data-demo-role="Teacher" data-demo-user="anjana.mahanta" data-demo-pass="Teacher@123">Teacher</button>
          <button type="button" class="btn-demo" data-demo-role="Student" data-demo-user="abhinav.hazarika" data-demo-pass="Student@123">Student</button>
        </div>
      </div>

      <p class="auth-switch">
        New user? <a href="signup.php">Create an Admin, Teacher, or Student account</a>
      </p>
    </section>
  </main>

  <script src="assets/js/main.js"></script>
</body>
</html>
