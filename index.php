<?php
require_once __DIR__ . '/includes/auth.php';

$user = getCurrentUser();
if ($user !== null) {
    header('Location: ' . dashboardPathForRole($user['role']));
    exit;
}

header('Location: login.php');
exit;
