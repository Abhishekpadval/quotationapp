<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function login(string $email, string $password): bool
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    unset($user['password']);
    $_SESSION['user'] = $user;
    return true;
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function requireLogin(?string $role = null): void
{
    $user = currentUser();
    if (!$user) {
        redirect('/index.php');
    }

    if ($role !== null && $user['role'] !== $role) {
        setFlash('error', 'You are not authorized to access this page.');
        if ($user['role'] === 'admin') {
            redirect('/admin/dashboard.php');
        }
        redirect('/user/dashboard.php');
    }
}
