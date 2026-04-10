<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$vendors = $pdo->query("SELECT id, name FROM vendors ORDER BY name ASC")->fetchAll();
$products = [];
try {
    $products = $pdo->query("SELECT id, sku, name, unit_price, stock_qty FROM products ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $products = [];
}
require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Create Purchase Order</h4>
    <a href="<?= BASE_URL ?>/modules/purchase_orders/index.php" class="btn btn-outline-secondary">Back</a>
</div>

<form method="POST" action="<?= BASE_URL ?>/modules/purchase_orders/store.php">
    <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
    <div class="card mb-3"><div class="card-body row g-3">
        <div class="col-md-6">
            <label class="form-label">Vendor</label>
            <select name="vendor_id" class="form-select" required>
                <option value="">Select Vendor</option>
                <?php foreach ($vendors as $v): ?>
                    <option value="<?= (int)$v["id"] ?>"><?= e($v["name"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">PO Date</label>
            <input type="date" name="po_date" class="form-control" value="<?= date("Y-m-d") ?>" required>
        </div>
    </div></div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <span>Items</span>
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow('itemsTable')">Add Item</button>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="itemsTable">
                <thead><tr><th style="min-width:240px;">Product</th><th>Description</th><th>Qty</th><th>Price</th><th>Total</th><th></th></tr></thead>
                <tbody>
                <tr>
                    <td>
                        <select name="product_id[]" class="form-select">
                            <option value="">Select product (optional)</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= (int)$p["id"] ?>">
                                    <?= e($p["sku"] . " - " . $p["name"] . " (Stock: " . $p["stock_qty"] . ")") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input name="description[]" class="form-control" required></td>
                    <td><input name="qty[]" type="number" min="1" class="form-control item-qty" required></td>
                    <td><input name="price[]" type="number" step="0.01" min="0" class="form-control item-price" required></td>
                    <td><input class="form-control item-total" readonly></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">X</button></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <button class="btn btn-success">Create Purchase Order</button>
</form>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
