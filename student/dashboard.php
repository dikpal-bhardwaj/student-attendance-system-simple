<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$user = requireRole('Student', '../');
$pdo = getDbConnection();

$stmt = $pdo->prepare(
    'SELECT Student_ID, Roll_No, Name, Class, Username FROM Student WHERE Student_ID = ?'
);
$stmt->execute([$user['id']]);
$student = $stmt->fetch() ?: [
    'Student_ID' => $user['id'],
    'Roll_No' => 'Pending',
    'Name' => $user['name'],
    'Class' => 'Pending',
    'Username' => $user['username'],
];

$totalStmt = $pdo->prepare('SELECT COUNT(*) FROM Attendance WHERE Student_ID = ?');
$totalStmt->execute([$user['id']]);
$totalClasses = (int) $totalStmt->fetchColumn();

$presentStmt = $pdo->prepare(
    "SELECT COUNT(*) FROM Attendance WHERE Student_ID = ? AND Status = 'Present'"
);
$presentStmt->execute([$user['id']]);
$presentCount = (int) $presentStmt->fetchColumn();

$percentage = $totalClasses > 0 ? round(($presentCount / $totalClasses) * 100, 1) : 0.0;

$pageTitle = 'Student Portal';
$portalTitle = 'Student Portal';
$assetPrefix = '../';
require __DIR__ . '/../includes/portal_header.php';
?>

<section class="page-banner">
  <h2 class="page-heading">Student Portal</h2>
  <p class="page-subtitle">
    Signed in as <?= e($student['Name']) ?> (<?= e($student['Student_ID']) ?>).
  </p>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Student Profile Details</h3>
      <p class="panel-subtitle">Loaded directly from Student table</p>
    </div>
    <span class="badge badge-done">Verified Account</span>
  </div>
  <div class="panel-body">
    <dl class="profile-grid">
      <div class="profile-item">
        <dt>Student ID</dt>
        <dd class="mono"><?= e($student['Student_ID']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Roll Number</dt>
        <dd class="mono"><?= e($student['Roll_No']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Class</dt>
        <dd><?= e($student['Class']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Username</dt>
        <dd class="mono"><?= e($student['Username']) ?></dd>
      </div>
    </dl>
  </div>
</section>

<section class="stats-grid" aria-label="Student attendance preview">
  <div class="stat-card">
    <p class="stat-label">Recorded Classes</p>
    <p class="stat-value"><?= $totalClasses ?></p>
    <p class="stat-detail">Entries saved in database</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Present Days</p>
    <p class="stat-value"><?= $presentCount ?></p>
    <p class="stat-detail">Marked Present</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Current Rate</p>
    <p class="stat-value"><?= $totalClasses > 0 ? $percentage . '%' : 'N/A' ?></p>
    <p class="stat-detail">From sample records</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Report Module</p>
    <p class="stat-value">Upcoming</p>
    <p class="stat-detail">Date-wise log in next step</p>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Implementation Status (Part 2 — Ongoing)</h3>
      <p class="panel-subtitle">Student registration, login, and profile verification are complete</p>
    </div>
    <span class="badge badge-ongoing">In Progress</span>
  </div>
  <div class="panel-body">
    <p style="margin: 0; font-size: 14px; color: var(--text-muted);">
      Your Student account is active in the database. Full date-wise attendance history, automatic shortage alerts (&lt; 75%), and printable attendance reports will be completed in the remaining steps of Part 2 and Part 3.
    </p>
  </div>
</section>

<?php require __DIR__ . '/../includes/portal_footer.php'; ?>
