<?php
/**
 * Shared HTML page header for authenticated role portals.
 * Expects $pageTitle, $portalTitle, $user, and optional $assetPrefix ('../').
 */
$assetPrefix = $assetPrefix ?? '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — Student Attendance System</title>
  <link rel="stylesheet" href="<?= e($assetPrefix) ?>assets/css/style.css">
</head>
<body>
  <header class="portal-header">
    <div class="container header-inner">
      <div class="brand-block">
        <p class="dept-kicker">Gauhati University &middot; Department of Computer Science</p>
        <h1 class="system-title">Student Attendance System &mdash; <?= e($portalTitle) ?></h1>
      </div>
      <div class="header-actions">
        <div class="user-summary">
          <span class="user-name"><?= e($user['name']) ?></span>
          <span class="user-meta"><?= e($user['role']) ?> &middot; <?= e($user['id']) ?></span>
        </div>
        <form method="post" action="<?= e($assetPrefix) ?>logout.php" style="margin: 0;">
          <button type="submit" class="btn btn-outline">Sign Out</button>
        </form>
      </div>
    </div>
  </header>

  <main class="container main-content">
