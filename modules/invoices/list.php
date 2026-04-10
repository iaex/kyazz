<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$q = trim($_GET["q"] ?? "");
$sql = "SELECT i.id, i.invoice_number, i.invoice_date, i.total_amount, i.pdf_path, c.name AS customer_name
        FROM invoices i
        JOIN customers c ON c.id = i.customer_id";
$params = [];
if ($q !== "") {
    $sql .= " WHERE i.invoice_number LIKE :q OR c.name LIKE :q";
    $params[":q"] = "%" . $q . "%";
}
$sql .= " ORDER BY i.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$invoices = $stmt->fetchAll();

require_once __DIR__ . "/../../include/head.php";
require_once __DIR__ . "/../../include/header.php";
require_once __DIR__ . "/../../include/sidebar.php";
?>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Invoices</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li><a href="../index.php"><i class="bx bx-home-alt"></i></a></li>
                <li><span>Documents</span></li>
                <li><span>Invoice List</span></li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-0">All Invoices</h4>
                            <a href="<?= BASE_URL ?>/storage.php" class="btn btn-outline-secondary btn-sm">View PDF Storage</a>
                        </div>
                        <a href="<?= BASE_URL ?>/purchase_order.php" class="btn btn-primary">+ New Invoice</a>
                    </div>

                    <form class="mb-4">
                        <div class="input-group">
                            <input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search invoice number or customer...">
                            <button class="btn btn-outline-primary">Search</button>
                            <?php if ($q !== ""): ?><a href="<?= BASE_URL ?>/modules/invoices/list.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice Number</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($invoices)): ?>
                                <?php foreach ($invoices as $row): ?>
                                    <tr>
                                        <td><strong><?= e($row["invoice_number"]) ?></strong></td>
                                        <td><?= e($row["customer_name"]) ?></td>
                                        <td><?= e($row["invoice_date"]) ?></td>
                                        <td><span class="badge bg-success">$<?= number_format((float)$row["total_amount"], 2) ?></span></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$row["id"] ?>" class="btn btn-outline-primary" title="View"><i class="bx bx-eye"></i> View</a>
                                                <?php if (!empty($row["pdf_path"])): ?>
                                                    <a target="_blank" href="<?= BASE_URL . $row["pdf_path"] ?>" class="btn btn-success" title="Download PDF"><i class="bx bxs-file-pdf"></i> PDF</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">No invoices found</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php require_once __DIR__ . "/../../include/sidebar-right.php"; ?>
</section>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
