<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$publicPages = ['login.php'];
$currentPage = basename($_SERVER['PHP_SELF']);

if (!in_array($currentPage, $publicPages, true)) {
    require_login();
}

$flash = get_flash();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <?php if ($currentPage !== 'login.php'): ?>
        <header class="topbar">
            <div>
                <h1><?= e(APP_NAME) ?></h1>
                <p class="muted">Welcome, <?= e($user['username'] ?? 'User') ?> (<?= e($user['role'] ?? 'staff') ?>)</p>
            </div>
            <a class="btn btn-secondary" href="logout.php">Logout</a>
        </header>

        <nav class="main-nav">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="products.php" class="<?= $currentPage === 'products.php' ? 'active' : '' ?>">Products</a>
            <a href="stock.php" class="<?= $currentPage === 'stock.php' ? 'active' : '' ?>">Stock Movement</a>
            <a href="reports.php" class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">Reports</a>
            <a href="settings.php" class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>">Settings</a>
        </nav>
    <?php endif; ?>

    <main class="content">
        <?php if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>
