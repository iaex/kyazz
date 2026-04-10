<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$q = trim($_GET["q"] ?? "");
$sql = "SELECT p.id, p.po_number, p.po_date, p.total_amount, p.pdf_path, v.name AS vendor_name
        FROM purchase_orders p
        JOIN vendors v ON v.id = p.vendor_id";
$params = [];
if ($q !== "") {
    $sql .= " WHERE p.po_number LIKE :q OR v.name LIKE :q";
    $params[":q"] = "%" . $q . "%";
}
$sql .= " ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$purchaseOrders = $stmt->fetchAll();

require_once __DIR__ . "/../../include/head.php";
require_once __DIR__ . "/../../include/header.php";
require_once __DIR__ . "/../../include/sidebar.php";
?>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Purchase Orders</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li><a href="../index.php"><i class="bx bx-home-alt"></i></a></li>
                <li><span>Documents</span></li>
                <li><span>PO List</span></li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-0">All Purchase Orders</h4>
                            <a href="<?= BASE_URL ?>/storage.php" class="btn btn-outline-secondary btn-sm">View PDF Storage</a>
                        </div>
                        <a href="<?= BASE_URL ?>/invoice.php" class="btn btn-primary">+ New Purchase Order</a>
                    </div>

                    <form class="mb-4">
                        <div class="input-group">
                            <input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search PO number or vendor...">
                            <button class="btn btn-outline-primary">Search</button>
                            <?php if ($q !== ""): ?><a href="<?= BASE_URL ?>/modules/purchase_orders/list.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>PO Number</th>
                                    <th>Supplier</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (!empty($purchaseOrders)): ?>
                                <?php foreach ($purchaseOrders as $row): ?>
                                    <tr>
                                        <td><strong><?= e($row["po_number"]) ?></strong></td>
                                        <td><?= e($row["vendor_name"] ?? "N/A") ?></td>
                                        <td><?= e($row["po_date"]) ?></td>
                                        <td><span class="badge bg-info">$<?= number_format((float)$row["total_amount"], 2) ?></span></td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?= BASE_URL ?>/modules/purchase_orders/view.php?id=<?= (int)$row["id"] ?>" class="btn btn-outline-primary" title="View"><i class="bx bx-eye"></i> View</a>
                                                <?php if (!empty($row["pdf_path"])): ?>
                                                    <a target="_blank" href="<?= BASE_URL . $row["pdf_path"] ?>" class="btn btn-success" title="Download PDF"><i class="bx bxs-file-pdf"></i> PDF</a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">No purchase orders found</td></tr>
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
