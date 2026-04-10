<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f5f7fb; }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #111827;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            color: #9ca3af;
            display: block;
            padding: 10px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: white;
        }

        .content {
            margin-left: 260px;
            padding: 20px;
        }

        .navbar {
            background: white;
            padding: 15px;
            border-radius: 10px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4>My ERP</h4>
    <a href="/modules/dashboard/index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/modules/invoices/index.php"><i class="bi bi-receipt"></i> Invoices</a>
    <a href="/modules/purchase_orders/index.php"><i class="bi bi-cart"></i> Purchase Orders</a>
    <a href="/modules/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="navbar d-flex justify-content-between">
        <h5>Welcome, <?= $_SESSION['user']['name'] ?? 'User' ?></h5>
        <span><?= date("Y-m-d") ?></span>
    </div>

    <br>