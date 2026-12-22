<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/db.php';

$existingUser = getCurrentUser();
if ($existingUser !== null) {
    header('Location: ' . dashboardPathForRole($existingUser['role']));
    exit;
}

$selectedRole = 'Student';
$accountId = '';
$fullName = '';
$rollNo = '';
$className = 'M.Sc. CS - Sem 1';
$usernameValue = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedRole = trim($_POST['role'] ?? 'Student');
    $accountId = trim($_POST['account_id'] ?? '');
    $fullName = trim($_POST['name'] ?? '');
    $rollNo = trim($_POST['roll_no'] ?? '');
    $className = trim($_POST['class_name'] ?? '');
    $usernameValue = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (!in_array($selectedRole, VALID_ROLES, true)) {
        $errorMessage = 'Please select a valid role (Admin, Teacher, or Student).';
    } elseif ($accountId === '' || $fullName === '' || $usernameValue === '' || $password === '') {
        $errorMessage = 'Please fill in all required account fields.';
    } elseif (strlen($password) < 6) {
        $errorMessage = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirmPassword) {
        $errorMessage = 'Password and Confirm Password do not match.';
    } elseif ($selectedRole === 'Student' && ($rollNo === '' || $className === '')) {
        $errorMessage = 'Roll Number and Class are required for student registration.';
    } else {
        try {
            $pdo = getDbConnection();
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if ($selectedRole === 'Admin') {
                $dup = $pdo->prepare('SELECT 1 FROM Admin WHERE Admin_ID = ? OR Username = ?');
                $dup->execute([$accountId, $usernameValue]);
                if ($dup->fetchColumn()) {
                    $errorMessage = 'An Admin with that Admin ID or Username already exists.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO Admin (Admin_ID, Name, Username, Password) VALUES (?, ?, ?, ?)');
                    $stmt->execute([$accountId, $fullName, $usernameValue, $passwordHash]);
                }
            } elseif ($selectedRole === 'Teacher') {
                $dup = $pdo->prepare('SELECT 1 FROM Teacher WHERE Teacher_ID = ? OR Username = ?');
                $dup->execute([$accountId, $usernameValue]);
                if ($dup->fetchColumn()) {
                    $errorMessage = 'A Teacher with that Teacher ID or Username already exists.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO Teacher (Teacher_ID, Name, Username, Password, Admin_ID) VALUES (?, ?, ?, ?, NULL)');
                    $stmt->execute([$accountId, $fullName, $usernameValue, $passwordHash]);
                }
            } else {
                $dup = $pdo->prepare('SELECT 1 FROM Student WHERE Student_ID = ? OR Username = ? OR (Roll_No = ? AND Class = ?)');
                $dup->execute([$accountId, $usernameValue, $rollNo, $className]);
                if ($dup->fetchColumn()) {
                    $errorMessage = 'A Student with that Student ID, Username, or Roll No in the same class already exists.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO Student (Student_ID, Roll_No, Name, Class, Username, Password, Admin_ID) VALUES (?, ?, ?, ?, ?, ?, NULL)');
                    $stmt->execute([$accountId, $rollNo, $fullName, $className, $usernameValue, $passwordHash]);
                }
            }

            if ($errorMessage === '') {
                setSessionUser([
                    'role' => $selectedRole,
                    'id' => $accountId,
                    'name' => $fullName,
                    'username' => $usernameValue,
                ]);
                header('Location: ' . dashboardPathForRole($selectedRole));
                exit;
            }
        } catch (Throwable $e) {
            $errorMessage = 'Could not register account. Verify database connection and schema.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up — Student Attendance System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="auth-wrapper">
    <section class="auth-card auth-card-wide">
      <div class="auth-header">
        <p class="dept-kicker">Department of Computer Science &middot; Gauhati University</p>
        <h1 class="auth-title">Create Portal Account</h1>
        <p class="auth-subtitle">Register a new Admin, Teacher, or Student record in the database.</p>
      </div>

      <form id="signup-form" method="post" action="signup.php" class="form-stack" novalidate>
        <input type="hidden" id="signup-role" name="role" value="<?= e($selectedRole) ?>">

        <div class="form-group">
          <span class="form-label">Register As</span>
          <div class="role-tabs" role="group" aria-label="Registration role">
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

        <div class="form-grid-2">
          <div class="form-group">
            <label for="signup-account-id" id="signup-id-label" class="form-label">Student ID</label>
            <input
              id="signup-account-id"
              name="account_id"
              type="text"
              class="form-input"
              value="<?= e($accountId) ?>"
              placeholder="e.g., PS-251-811-0021"
              required
            >
            <span id="signup-id-hint" class="form-hint">Gauhati University registration ID.</span>
          </div>

          <div class="form-group">
            <label for="signup-name" class="form-label">Full Name</label>
            <input
              id="signup-name"
              name="name"
              type="text"
              class="form-input"
              value="<?= e($fullName) ?>"
              placeholder="Enter full name"
              required
            >
          </div>
        </div>

        <div id="student-only-fields" class="form-grid-2" <?= $selectedRole !== 'Student' ? 'hidden' : '' ?>>
          <div class="form-group">
            <label for="signup-roll-no" class="form-label">Roll Number</label>
            <input
              id="signup-roll-no"
              name="roll_no"
              type="text"
              class="form-input"
              value="<?= e($rollNo) ?>"
              placeholder="e.g., CS-11"
              <?= $selectedRole !== 'Student' ? 'disabled' : '' ?>
              required
            >
          </div>

          <div class="form-group">
            <label for="signup-class" class="form-label">Class / Semester</label>
            <select
              id="signup-class"
              name="class_name"
              class="form-select"
              <?= $selectedRole !== 'Student' ? 'disabled' : '' ?>
            >
              <option value="M.Sc. CS - Sem 1" <?= $className === 'M.Sc. CS - Sem 1' ? 'selected' : '' ?>>M.Sc. CS - Sem 1</option>
              <option value="M.Sc. CS - Sem 3" <?= $className === 'M.Sc. CS - Sem 3' ? 'selected' : '' ?>>M.Sc. CS - Sem 3</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="signup-username" class="form-label">Username</label>
          <input
            id="signup-username"
            name="username"
            type="text"
            class="form-input"
            value="<?= e($usernameValue) ?>"
            placeholder="Choose a unique username"
            autocomplete="username"
            required
          >
        </div>

        <div class="form-grid-2">
          <div class="form-group">
            <label for="signup-password" class="form-label">Password</label>
            <div class="password-wrap">
              <input
                id="signup-password"
                name="password"
                type="password"
                class="form-input"
                placeholder="Minimum 6 characters"
                minlength="6"
                autocomplete="new-password"
                required
              >
              <button type="button" class="toggle-password" data-toggle-password="signup-password">Show</button>
            </div>
          </div>

          <div class="form-group">
            <label for="signup-confirm-password" class="form-label">Confirm Password</label>
            <div class="password-wrap">
              <input
                id="signup-confirm-password"
                name="confirm_password"
                type="password"
                class="form-input"
                placeholder="Re-enter password"
                minlength="6"
                autocomplete="new-password"
                required
              >
              <button type="button" class="toggle-password" data-toggle-password="signup-confirm-password">Show</button>
            </div>
          </div>
        </div>

        <div id="signup-client-error" class="alert alert-error" role="alert" hidden></div>

        <?php if ($errorMessage !== ''): ?>
          <div class="alert alert-error" role="alert"><?= e($errorMessage) ?></div>
        <?php endif; ?>

        <button id="signup-submit" type="submit" class="btn btn-primary">
          Create <?= e($selectedRole) ?> Account
        </button>
      </form>

      <p class="auth-switch">
        Already registered? <a href="login.php">Sign in to your portal</a>
      </p>
    </section>
  </main>

  <script src="assets/js/main.js"></script>
</body>
</html>
