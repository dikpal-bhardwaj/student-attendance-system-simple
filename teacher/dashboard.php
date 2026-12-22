<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$user = requireRole('Teacher', '../');
$pdo = getDbConnection();

$stmt = $pdo->prepare('SELECT Teacher_ID, Name, Username FROM Teacher WHERE Teacher_ID = ?');
$stmt->execute([$user['id']]);
$teacher = $stmt->fetch() ?: [
    'Teacher_ID' => $user['id'],
    'Name' => $user['name'],
    'Username' => $user['username'],
];

$totalStudents = (int) $pdo->query('SELECT COUNT(*) FROM Student')->fetchColumn();
$classCount = (int) $pdo->query('SELECT COUNT(DISTINCT Class) FROM Student')->fetchColumn();

$markedStmt = $pdo->prepare('SELECT COUNT(*) FROM Attendance WHERE Teacher_ID = ?');
$markedStmt->execute([$user['id']]);
$markedCount = (int) $markedStmt->fetchColumn();

$students = $pdo->query(
    'SELECT Student_ID, Roll_No, Name, Class FROM Student ORDER BY Class, Roll_No'
)->fetchAll();

$pageTitle = 'Faculty Portal';
$portalTitle = 'Faculty Portal';
$assetPrefix = '../';
require __DIR__ . '/../includes/portal_header.php';
?>

<section class="page-banner">
  <h2 class="page-heading">Faculty Overview</h2>
  <p class="page-subtitle">
    Welcome, <?= e($teacher['Name']) ?> (<?= e($teacher['Teacher_ID']) ?>). Authentication and faculty portal shell are active.
  </p>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Faculty Profile</h3>
      <p class="panel-subtitle">Loaded from Teacher table</p>
    </div>
    <span class="badge badge-done">Verified Session</span>
  </div>
  <div class="panel-body">
    <dl class="profile-grid">
      <div class="profile-item">
        <dt>Teacher ID</dt>
        <dd class="mono"><?= e($teacher['Teacher_ID']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Full Name</dt>
        <dd><?= e($teacher['Name']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Username</dt>
        <dd class="mono"><?= e($teacher['Username']) ?></dd>
      </div>
      <div class="profile-item">
        <dt>Recorded Entries</dt>
        <dd><?= $markedCount ?> sample logs</dd>
      </div>
    </dl>
  </div>
</section>

<section class="stats-grid" aria-label="Faculty overview metrics">
  <div class="stat-card">
    <p class="stat-label">Enrolled Students</p>
    <p class="stat-value"><?= $totalStudents ?></p>
    <p class="stat-detail">Across department classes</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Active Classes</p>
    <p class="stat-value"><?= $classCount ?></p>
    <p class="stat-detail">M.Sc. Computer Science</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Attendance Entries</p>
    <p class="stat-value"><?= $markedCount ?></p>
    <p class="stat-detail">Recorded by your ID</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Next Module</p>
    <p class="stat-value">Part 2</p>
    <p class="stat-detail">Daily Attendance Form (Ongoing)</p>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Department Class Student Roster</h3>
      <p class="panel-subtitle">Preview loaded from database (attendance marking form in progress)</p>
    </div>
    <span class="badge badge-ongoing">Marking Module Ongoing</span>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Roll No</th>
          <th>Student ID</th>
          <th>Student Name</th>
          <th>Class</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $row): ?>
          <tr>
            <td class="mono"><?= e($row['Roll_No']) ?></td>
            <td class="mono"><?= e($row['Student_ID']) ?></td>
            <td><?= e($row['Name']) ?></td>
            <td><?= e($row['Class']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/../includes/portal_footer.php'; ?>
