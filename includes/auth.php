<?php
/**
 * Session management and Role-Based Access Control (RBAC) helpers.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

const VALID_ROLES = ['Admin', 'Teacher', 'Student'];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function getCurrentUser(): ?array
{
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        return null;
    }
    $user = $_SESSION['user'];
    if (!isset($user['role'], $user['id'], $user['username'], $user['name'])) {
        return null;
    }
    if (!in_array($user['role'], VALID_ROLES, true)) {
        return null;
    }
    return $user;
}

function setSessionUser(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'role' => $user['role'],
        'id' => $user['id'],
        'name' => $user['name'],
        'username' => $user['username'],
    ];
}

function dashboardPathForRole(string $role, string $prefix = ''): string
{
    return match ($role) {
        'Admin' => $prefix . 'admin/dashboard.php',
        'Teacher' => $prefix . 'teacher/dashboard.php',
        'Student' => $prefix . 'student/dashboard.php',
        default => $prefix . 'login.php',
    };
}

function requireRole(string $expectedRole, string $prefix = '../'): array
{
    $user = getCurrentUser();
    if ($user === null) {
        header('Location: ' . $prefix . 'login.php');
        exit;
    }

    if ($user['role'] !== $expectedRole) {
        header('Location: ' . dashboardPathForRole($user['role'], $prefix));
        exit;
    }

    return $user;
}
