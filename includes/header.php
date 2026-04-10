<?php
declare(strict_types=1);

$activePath = $_SERVER["PHP_SELF"] ?? "";
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>/dashboard.php"><?= e(APP_NAME) ?></a>
        <?php if ($user): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link<?= str_contains($activePath, "dashboard.php") ? " active" : "" ?>" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link<?= str_contains($activePath, "/invoices/") ? " active" : "" ?>" href="<?= BASE_URL ?>/modules/invoices/index.php">Invoices</a></li>
                    <li class="nav-item"><a class="nav-link<?= str_contains($activePath, "/purchase_orders/") ? " active" : "" ?>" href="<?= BASE_URL ?>/modules/purchase_orders/index.php">Purchase Orders</a></li>
                </ul>
                <span class="navbar-text me-3"><?= e($user["full_name"]) ?></span>
                <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout.php">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container py-4">
