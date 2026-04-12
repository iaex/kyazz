<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/auth.php";
requireAuth();

$user = currentUser();
$q = trim((string)($_GET["q"] ?? ""));

$invoiceCount = 0;
$poCount = 0;
$customerCount = 0;
$vendorCount = 0;

try {
    $invoiceCount = (int)$pdo->query("SELECT COUNT(*) FROM invoices")->fetchColumn();
} catch (Throwable $e) {}

try {
    $poCount = (int)$pdo->query("SELECT COUNT(*) FROM purchase_orders")->fetchColumn();
} catch (Throwable $e) {}

try {
    $customerCount = (int)$pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
} catch (Throwable $e) {}

try {
    $vendorCount = (int)$pdo->query("SELECT COUNT(*) FROM vendors")->fetchColumn();
} catch (Throwable $e) {}

$invoiceResults = [];
$poResults = [];

if ($q !== "") {
    $like = "%" . $q . "%";

    try {
        $stmt = $pdo->prepare(
            "SELECT i.id, i.invoice_number, i.invoice_date, i.total_amount, c.name AS party_name
             FROM invoices i
             LEFT JOIN customers c ON c.id = i.customer_id
             WHERE i.invoice_number LIKE :q
                OR c.name LIKE :q
                OR i.customer_attn LIKE :q
                OR i.customer_email LIKE :q
                OR i.sales_person LIKE :q
             ORDER BY i.id DESC
             LIMIT 15"
        );
        $stmt->execute([":q" => $like]);
        $invoiceResults = $stmt->fetchAll();
    } catch (Throwable $e) {
        $invoiceResults = [];
    }

    try {
        $stmt = $pdo->prepare(
            "SELECT p.id, p.po_number, p.po_date, p.total_amount,
                    COALESCE(v.name, p.supplier_company, 'N/A') AS party_name
             FROM purchase_orders p
             LEFT JOIN vendors v ON v.id = p.vendor_id
             WHERE p.po_number LIKE :q
                OR v.name LIKE :q
                OR p.supplier_company LIKE :q
                OR p.supplier_attn LIKE :q
                OR p.supplier_email LIKE :q
                OR p.buyer_name LIKE :q
             ORDER BY p.id DESC
             LIMIT 15"
        );
        $stmt->execute([":q" => $like]);
        $poResults = $stmt->fetchAll();
    } catch (Throwable $e) {
        $poResults = [];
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
                <li>
                    <a href="<?= BASE_URL ?>/index.php">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>
                <li><span>Dashboard</span></li>
                <li><span>RFQ</span></li>
            </ol>

            <a class="sidebar-right-toggle" data-open="sidebar-right">
                <i class="fas fa-chevron-left"></i>
            </a>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-3 col-md-6 mb-3">
            <section class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Invoices</h6>
                    <h2 class="mb-0"><?= (int)$invoiceCount ?></h2>
                </div>
            </section>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <section class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Purchase Orders</h6>
                    <h2 class="mb-0"><?= (int)$poCount ?></h2>
                </div>
            </section>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <section class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Customers</h6>
                    <h2 class="mb-0"><?= (int)$customerCount ?></h2>
                </div>
            </section>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <section class="card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Vendors</h6>
                    <h2 class="mb-0"><?= (int)$vendorCount ?></h2>
                </div>
            </section>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12 mb-3">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h4 class="mb-0">Search All RFQ</h4>
                            <p class="text-muted mb-0">
                                Search invoice numbers, PO numbers, customers, vendors, contacts, and document references.
                            </p>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/invoice.php" class="btn btn-primary">Create Invoice</a>
                            <a href="<?= BASE_URL ?>/purchase_order.php" class="btn btn-info">Create Purchase Order</a>
                        </div>
                    </div>

                    <form method="GET" action="<?= BASE_URL ?>/dashboard.php" class="mb-0">
                        <div class="input-group">
                            <input
                                type="text"
                                name="q"
                                class="form-control"
                                value="<?= e($q) ?>"
                                placeholder="Search by Invoice No, PO No, customer, vendor, email, contact..."
                            >
                            <button class="btn btn-primary" type="submit">Search</button>
                            <?php if ($q !== ""): ?>
                                <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn-outline-secondary">Clear</a>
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
                <section class="card">
                    <div class="card-body">
                        <h4 class="mb-3">Invoice Results</h4>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Invoice No</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($invoiceResults)): ?>
                                        <?php foreach ($invoiceResults as $row): ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$row["id"] ?>">
                                                        <?= e((string)$row["invoice_number"]) ?>
                                                    </a>
                                                </td>
                                                <td><?= e((string)($row["party_name"] ?? "N/A")) ?></td>
                                                <td><?= e((string)$row["invoice_date"]) ?></td>
                                                <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-muted">No invoice results found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-6 mb-3">
                <section class="card">
                    <div class="card-body">
                        <h4 class="mb-3">Purchase Order Results</h4>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>PO No</th>
                                        <th>Supplier</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($poResults)): ?>
                                        <?php foreach ($poResults as $row): ?>
                                            <tr>
                                                <td>
                                                    <a href="<?= BASE_URL ?>/modules/purchase_orders/view.php?id=<?= (int)$row["id"] ?>">
                                                        <?= e((string)$row["po_number"]) ?>
                                                    </a>
                                                </td>
                                                <td><?= e((string)($row["party_name"] ?? "N/A")) ?></td>
                                                <td><?= e((string)$row["po_date"]) ?></td>
                                                <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-muted">No purchase order results found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-12">
                <section class="card">
                    <div class="card-body">
                        <h4 class="mb-2">Welcome, <?= e((string)($user["full_name"] ?? "User")) ?></h4>
                        <p class="text-muted mb-0">
                            Use the RFQ search above to find invoices and purchase orders quickly, or create a new document from the buttons.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    <?php endif; ?>

    <?php if (file_exists(__DIR__ . "/include/sidebar-right.php")): ?>
        <?php include "include/sidebar-right.php"; ?>
    <?php endif; ?>
</section>

<?php if (file_exists(__DIR__ . "/include/footer.php")): ?>
    <?php include "include/footer.php"; ?>
<?php endif; ?>
