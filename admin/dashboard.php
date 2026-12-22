<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$user = requireRole('Admin', '../');
$pdo = getDbConnection();

$totalStudents = (int) $pdo->query('SELECT COUNT(*) FROM Student')->fetchColumn();
$totalTeachers = (int) $pdo->query('SELECT COUNT(*) FROM Teacher')->fetchColumn();
$totalAdmins = (int) $pdo->query('SELECT COUNT(*) FROM Admin')->fetchColumn();
$totalAttendance = (int) $pdo->query('SELECT COUNT(*) FROM Attendance')->fetchColumn();

$teachers = $pdo->query(
    'SELECT Teacher_ID, Name, Username FROM Teacher ORDER BY Teacher_ID LIMIT 10'
)->fetchAll();

$students = $pdo->query(
    'SELECT Student_ID, Roll_No, Name, Class, Username FROM Student ORDER BY Class, Roll_No LIMIT 12'
)->fetchAll();

$pageTitle = 'Administrator Portal';
$portalTitle = 'Administrator Portal';
$assetPrefix = '../';
require __DIR__ . '/../includes/portal_header.php';
?>

<section class="page-banner">
  <h2 class="page-heading">Administrator Overview</h2>
  <p class="page-subtitle">
    Signed in as <?= e($user['name']) ?> (<?= e($user['id']) ?>). Database schema, login, and role registration are active.
  </p>
</section>

<section class="stats-grid" aria-label="Database table totals">
  <div class="stat-card">
    <p class="stat-label">Total Students</p>
    <p class="stat-value"><?= $totalStudents ?></p>
    <p class="stat-detail">Rows in Student table</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Total Teachers</p>
    <p class="stat-value"><?= $totalTeachers ?></p>
    <p class="stat-detail">Rows in Teacher table</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Administrators</p>
    <p class="stat-value"><?= $totalAdmins ?></p>
    <p class="stat-detail">Rows in Admin table</p>
  </div>
  <div class="stat-card">
    <p class="stat-label">Attendance Entries</p>
    <p class="stat-value"><?= $totalAttendance ?></p>
    <p class="stat-detail">Sample rows in Attendance table</p>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Project Progress Status</h3>
      <p class="panel-subtitle">Current scope demonstrated at Seminar # 2 (Completed vs. Upcoming)</p>
    </div>
    <span class="badge badge-done">Seminar # 2 Base Active</span>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Project Area</th>
          <th>Module / Deliverable</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Planning &amp; Design</td>
          <td>Problem Statement, Literature Review, Use Case, Level 0/1 DFD, ERD</td>
          <td><span class="badge badge-done">Completed</span></td>
        </tr>
        <tr>
          <td>Database &amp; Seeding</td>
          <td>MySQL 4-Table Schema (Admin, Teacher, Student, Attendance) &amp; Seed Data</td>
          <td><span class="badge badge-done">Completed</span></td>
        </tr>
        <tr>
          <td>Authentication</td>
          <td>Role-Based Login, Signup &amp; Session Guards (Admin, Teacher, Student)</td>
          <td><span class="badge badge-done">Completed</span></td>
        </tr>
        <tr>
          <td>Core Website Modules</td>
          <td>Role Dashboards, Admin CRUD, Daily Attendance Marking &amp; Percentage Reports</td>
          <td><span class="badge badge-upcoming">Upcoming</span></td>
        </tr>
        <tr>
          <td>Testing &amp; Finalization</td>
          <td>XAMPP Validation Testing, Print Reports, Documentation &amp; Final Demo</td>
          <td><span class="badge badge-upcoming">Upcoming</span></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Registered Faculty Accounts (Teacher Table)</h3>
      <p class="panel-subtitle">Read directly from database</p>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Teacher ID</th>
          <th>Full Name</th>
          <th>Username</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($teachers as $row): ?>
          <tr>
            <td class="mono"><?= e($row['Teacher_ID']) ?></td>
            <td><?= e($row['Name']) ?></td>
            <td class="mono"><?= e($row['Username']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h3 class="panel-title">Registered Student Accounts (Student Table)</h3>
      <p class="panel-subtitle">Read directly from database</p>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Roll No</th>
          <th>Full Name</th>
          <th>Class</th>
          <th>Username</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $row): ?>
          <tr>
            <td class="mono"><?= e($row['Student_ID']) ?></td>
            <td class="mono"><?= e($row['Roll_No']) ?></td>
            <td><?= e($row['Name']) ?></td>
            <td><?= e($row['Class']) ?></td>
            <td class="mono"><?= e($row['Username']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__ . '/../includes/portal_footer.php'; ?>
