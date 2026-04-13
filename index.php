<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/auth.php";
requireAuth();

$user = currentUser();
$role = strtolower((string)($user["role"] ?? "user"));
$q = trim((string)($_GET["q"] ?? ""));

$invoiceCount = 0;
$poCount = 0;
$customerCount = 0;
$vendorCount = 0;

try { $invoiceCount = (int)$pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn(); } catch (Throwable $e) {}
try { $poCount = (int)$pdo->query("SELECT COUNT(*) FROM purchase_orders")->fetchColumn(); } catch (Throwable $e) {}
try { $customerCount = (int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn(); } catch (Throwable $e) {}
try { $vendorCount = (int)$pdo->query("SELECT COUNT(*) FROM vendors")->fetchColumn(); } catch (Throwable $e) {}

$invoiceResults = [];
$poResults = [];
$customerResults = [];
$vendorResults = [];
$userResults = [];

if ($q !== "") {
    $like = "%" . $q . "%";

    try {
        $stmt = $pdo->prepare(
            "SELECT i.id, i.invoice_number, i.invoice_date, i.total_amount,
                    c.name AS customer_name,
                    GROUP_CONCAT(DISTINCT ii.part_no SEPARATOR ', ') AS parts
             FROM invoices i
             LEFT JOIN customers c ON c.id = i.customer_id
             LEFT JOIN invoice_items ii ON ii.invoice_id = i.id
             WHERE i.invoice_number LIKE :q
                OR c.name LIKE :q
                OR i.customer_attn LIKE :q
                OR i.customer_email LIKE :q
                OR i.sales_person LIKE :q
                OR ii.part_no LIKE :q
                OR ii.brand LIKE :q
             GROUP BY i.id, i.invoice_number, i.invoice_date, i.total_amount, c.name
             ORDER BY i.id DESC
             LIMIT 20"
        );
        $stmt->execute([":q" => $like]);
        $invoiceResults = $stmt->fetchAll();
    } catch (Throwable $e) {}

    try {
        $stmt = $pdo->prepare(
            "SELECT p.id, p.po_number, p.po_date, p.total_amount,
                    COALESCE(v.name, p.supplier_company, 'N/A') AS supplier_name,
                    GROUP_CONCAT(DISTINCT poi.part_no SEPARATOR ', ') AS parts
             FROM purchase_orders p
             LEFT JOIN vendors v ON v.id = p.vendor_id
             LEFT JOIN purchase_order_items poi ON poi.purchase_order_id = p.id
             WHERE p.po_number LIKE :q
                OR v.name LIKE :q
                OR p.supplier_company LIKE :q
                OR p.supplier_attn LIKE :q
                OR p.supplier_email LIKE :q
                OR p.buyer_name LIKE :q
                OR poi.part_no LIKE :q
                OR poi.description LIKE :q
             GROUP BY p.id, p.po_number, p.po_date, p.total_amount, supplier_name
             ORDER BY p.id DESC
             LIMIT 20"
        );
        $stmt->execute([":q" => $like]);
        $poResults = $stmt->fetchAll();
    } catch (Throwable $e) {}

    try {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, phone
             FROM customers
             WHERE name LIKE :q OR email LIKE :q OR phone LIKE :q
             ORDER BY id DESC
             LIMIT 20"
        );
        $stmt->execute([":q" => $like]);
        $customerResults = $stmt->fetchAll();
    } catch (Throwable $e) {}

    try {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, phone
             FROM vendors
             WHERE name LIKE :q OR email LIKE :q OR phone LIKE :q
             ORDER BY id DESC
             LIMIT 20"
        );
        $stmt->execute([":q" => $like]);
        $vendorResults = $stmt->fetchAll();
    } catch (Throwable $e) {}

    if ($role === "admin") {
        try {
            $cols = ["id", "full_name", "employee_code", "email"];
            if (dbHasColumn($pdo, "users", "role")) $cols[] = "role";
            if (dbHasColumn($pdo, "users", "is_active")) $cols[] = "is_active";

            $stmt = $pdo->prepare(
                "SELECT " . implode(", ", $cols) . "
                 FROM users
                 WHERE full_name LIKE :q OR email LIKE :q OR employee_code LIKE :q
                 ORDER BY id DESC
                 LIMIT 20"
            );
            $stmt->execute([":q" => $like]);
            $userResults = $stmt->fetchAll();
        } catch (Throwable $e) {}
    }
}
?>
<?php include "include/head.php"; ?>
<?php include "include/header.php"; ?>
<?php include "include/sidebar.php"; ?>


<section role="main" class="content-body">
    <header class="page-header">
        <h2>RFQ</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li><a href="<?= BASE_URL ?>/index.php"><i class="bx bx-home-alt"></i></a></li>
                <li><span>Dashboard</span></li>
                <li><span>RFQ</span></li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-3 col-md-6 mb-3"><section class="card"><div class="card-body"><h6 class="text-muted mb-2">Invoices</h6><h2 class="mb-0"><?= $invoiceCount ?></h2></div></section></div>
        <div class="col-lg-3 col-md-6 mb-3"><section class="card"><div class="card-body"><h6 class="text-muted mb-2">Purchase Orders</h6><h2 class="mb-0"><?= $poCount ?></h2></div></section></div>
        <div class="col-lg-3 col-md-6 mb-3"><section class="card"><div class="card-body"><h6 class="text-muted mb-2">Customers</h6><h2 class="mb-0"><?= $customerCount ?></h2></div></section></div>
        <div class="col-lg-3 col-md-6 mb-3"><section class="card"><div class="card-body"><h6 class="text-muted mb-2">Vendors</h6><h2 class="mb-0"><?= $vendorCount ?></h2></div></section></div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-3">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h4 class="mb-0">Search All RFQ</h4>
                            <p class="text-muted mb-0">Invoices, purchase orders, customers, vendors, users, part numbers, contacts.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/invoice.php" class="btn btn-primary">Create Invoice</a>
                            <a href="<?= BASE_URL ?>/purchase_order.php" class="btn btn-info">Create Purchase Order</a>
                            <?php if ($role === "admin"): ?>
                                <a href="<?= BASE_URL ?>/modules/users/list.php" class="btn btn-dark">Manage Users</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form method="GET" action="<?= BASE_URL ?>/index.php">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Search invoice no, PO no, part no, customer, vendor, email, user...">
                            <button class="btn btn-primary" type="submit">Search</button>
                            <?php if ($q !== ""): ?>
                                <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-secondary">Clear</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <?php if ($q !== ""): ?>
        <div class="row">
            <div class="col-lg-6 mb-3">
                <section class="card"><div class="card-body">
                    <h4 class="mb-3">Invoices</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead><tr><th>No</th><th>Customer</th><th>Parts</th><th>Total</th></tr></thead>
                            <tbody>
                            <?php foreach ($invoiceResults as $row): ?>
                                <tr>
                                    <td><a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$row["id"] ?>"><?= e($row["invoice_number"]) ?></a></td>
                                    <td><?= e((string)($row["customer_name"] ?? "N/A")) ?></td>
                                    <td><?= e((string)($row["parts"] ?? "")) ?></td>
                                    <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$invoiceResults): ?><tr><td colspan="4" class="text-muted">No invoice results.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div></section>
            </div>

            <div class="col-lg-6 mb-3">
                <section class="card"><div class="card-body">
                    <h4 class="mb-3">Purchase Orders</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead><tr><th>No</th><th>Supplier</th><th>Parts</th><th>Total</th></tr></thead>
                            <tbody>
                            <?php foreach ($poResults as $row): ?>
                                <tr>
                                    <td><a href="<?= BASE_URL ?>/modules/purchase_orders/view.php?id=<?= (int)$row["id"] ?>"><?= e($row["po_number"]) ?></a></td>
                                    <td><?= e((string)($row["supplier_name"] ?? "N/A")) ?></td>
                                    <td><?= e((string)($row["parts"] ?? "")) ?></td>
                                    <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$poResults): ?><tr><td colspan="4" class="text-muted">No PO results.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div></section>
            </div>

            <div class="col-lg-6 mb-3">
                <section class="card"><div class="card-body">
                    <h4 class="mb-3">Customers</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
                            <tbody>
                            <?php foreach ($customerResults as $row): ?>
                                <tr>
                                    <td><?= e($row["name"]) ?></td>
                                    <td><?= e((string)$row["email"]) ?></td>
                                    <td><?= e((string)$row["phone"]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$customerResults): ?><tr><td colspan="3" class="text-muted">No customer results.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div></section>
            </div>

            <div class="col-lg-6 mb-3">
                <section class="card"><div class="card-body">
                    <h4 class="mb-3">Vendors</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
                            <tbody>
                            <?php foreach ($vendorResults as $row): ?>
                                <tr>
                                    <td><?= e($row["name"]) ?></td>
                                    <td><?= e((string)$row["email"]) ?></td>
                                    <td><?= e((string)$row["phone"]) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$vendorResults): ?><tr><td colspan="3" class="text-muted">No vendor results.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div></section>
            </div>

            <?php if ($role === "admin"): ?>
            <div class="col-lg-12 mb-3">
                <section class="card"><div class="card-body">
                    <h4 class="mb-3">Users</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead><tr><th>Name</th><th>Code</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php foreach ($userResults as $row): ?>
                                <tr>
                                    <td><?= e($row["full_name"]) ?></td>
                                    <td><?= e($row["employee_code"]) ?></td>
                                    <td><?= e($row["email"]) ?></td>
                                    <td><?= e((string)($row["role"] ?? "user")) ?></td>
                                    <td><?= isset($row["is_active"]) ? ((int)$row["is_active"] === 1 ? "Active" : "Inactive") : "Active" ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$userResults): ?><tr><td colspan="5" class="text-muted">No user results.</td></tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div></section>
            </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (file_exists(__DIR__ . "/include/sidebar-right.php")) include "include/sidebar-right.php"; ?>
</section>


<?php if (file_exists(__DIR__ . "/include/footer.php")): ?>
    <?php include "include/footer.php"; ?>
<?php endif; ?>
