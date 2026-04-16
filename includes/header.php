<?php
require_once __DIR__ . '/auth.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME; ?></title>
    <link rel="stylesheet" href="<?= url('/assets/css/style.css'); ?>">
</head>
<body>
<header class="topbar">
    <h1><?= APP_NAME; ?></h1>
    <?php if ($user): ?>
        <nav>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="<?= url('/admin/dashboard.php'); ?>">Dashboard</a>
                <a href="<?= url('/admin/books.php'); ?>">Books</a>
                <a href="<?= url('/admin/users.php'); ?>">Users</a>
                <a href="<?= url('/admin/transactions.php'); ?>">Transactions</a>
            <?php else: ?>
                <a href="<?= url('/user/dashboard.php'); ?>">Dashboard</a>
                <a href="<?= url('/user/books.php'); ?>">Books</a>
                <a href="<?= url('/user/my_books.php'); ?>">My Books</a>
            <?php endif; ?>
            <a href="<?= url('/logout.php'); ?>">Logout (<?= sanitize($user['name']); ?>)</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
    <?php if ($error = getFlash('error')): ?>
        <div class="alert alert-error"><?= sanitize($error); ?></div>
    <?php endif; ?>
    <?php if ($success = getFlash('success')): ?>
        <div class="alert alert-success"><?= sanitize($success); ?></div>
    <?php endif; ?>
