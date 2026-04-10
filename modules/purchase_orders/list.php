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

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Purchase Orders</h4>
    <a href="<?= BASE_URL ?>/modules/purchase_orders/create.php" class="btn btn-primary">Create PO</a>
</div>

<form class="mb-3">
    <div class="input-group">
        <input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search PO number or vendor">
        <button class="btn btn-outline-secondary">Search</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>PO Number</th><th>Vendor</th><th>Date</th><th>Total</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($purchaseOrders as $row): ?>
                <tr>
                    <td><?= e($row["po_number"]) ?></td>
                    <td><?= e($row["vendor_name"]) ?></td>
                    <td><?= e($row["po_date"]) ?></td>
                    <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/modules/purchase_orders/view.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-primary">View</a>
                        <?php if (!empty($row["pdf_path"])): ?>
                            <a target="_blank" href="<?= BASE_URL . $row["pdf_path"] ?>" class="btn btn-sm btn-success">PDF</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
