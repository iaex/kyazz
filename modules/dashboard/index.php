<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

// Totals (single pass)
$totalsStmt = $pdo->query(
    "SELECT
        COUNT(*) AS total_invoices,
        COALESCE(SUM(total_amount), 0) AS total_revenue,
        COALESCE(SUM(CASE WHEN DATE(created_at) = CURDATE() THEN total_amount ELSE 0 END), 0) AS today_sales
     FROM invoices"
);
$totals = $totalsStmt->fetch() ?: ["total_invoices" => 0, "total_revenue" => 0, "today_sales" => 0];
$totalInvoices = (int)$totals["total_invoices"];
$totalRevenue = (float)$totals["total_revenue"];
$todaySales = (float)$totals["today_sales"];

// Top employees by sales (JOIN)
$topEmployeesStmt = $pdo->query(
    "SELECT u.id,
            u.full_name,
            u.employee_code,
            COUNT(i.id) AS invoices_count,
            COALESCE(SUM(i.total_amount), 0) AS revenue
     FROM users u
     LEFT JOIN invoices i ON i.user_id = u.id
     GROUP BY u.id, u.full_name, u.employee_code
     ORDER BY revenue DESC
     LIMIT 5"
);
$topEmployees = $topEmployeesStmt->fetchAll();

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Dashboard</h4>
    <div class="text-muted small">Last updated: <?= e(date("Y-m-d H:i")) ?></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Total Invoices</div>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="mb-0"><?= $totalInvoices ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Total Revenue</div>
                <h3 class="mb-0">$<?= number_format($totalRevenue, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Today's Sales</div>
                <h3 class="mb-0">$<?= number_format($todaySales, 2) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted small">Quick Actions</div>
                <div class="d-flex gap-2 flex-wrap">
                    <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>/modules/invoices/create.php">New Invoice</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/modules/purchase_orders/create.php">New PO</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Top 5 Employees by Sales</span>
        <span class="text-muted small">Based on invoice totals</span>
    </div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
            <tr>
                <th>Employee</th>
                <th>Code</th>
                <th class="text-end">Invoices</th>
                <th class="text-end">Revenue</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($topEmployees as $emp): ?>
                <tr>
                    <td><?= e($emp["full_name"]) ?></td>
                    <td><?= e($emp["employee_code"]) ?></td>
                    <td class="text-end"><?= (int)$emp["invoices_count"] ?></td>
                    <td class="text-end">$<?= number_format((float)$emp["revenue"], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>

