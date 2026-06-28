<?php
/** Bagian atas tiap halaman (HTML head + buka layout). */
require_once __DIR__ . '/functions.php';
require_login();
$u = current_user();
$flash = get_flash();
$page  = $page ?? 'Aplikasi Kasir';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page) ?> &middot; POS Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="content flex-grow-1">
        <nav class="topbar d-flex justify-content-between align-items-center px-4 py-2">
            <h5 class="mb-0"><?= e($page) ?></h5>
            <div class="text-end">
                <i class="bi bi-person-circle"></i>
                <strong><?= e($u['nama']) ?></strong>
                <span class="badge bg-secondary text-uppercase"><?= e($u['role']) ?></span>
            </div>
        </nav>
        <div class="p-4">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
