<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = [];
try {
    $products = $pdo->query("SELECT id, sku, name, unit_price, stock_qty FROM products ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $products = [];
}
require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Create Invoice</h4>
    <a href="<?= BASE_URL ?>/modules/invoices/index.php" class="btn btn-outline-secondary">Back</a>
</div>

<form method="POST" action="<?= BASE_URL ?>/modules/invoices/store.php" id="invoiceForm">
    <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

    <div class="card mb-4">
        <div class="card-header">
            <strong>Invoice Information</strong>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">Select customer</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= (int)$c["id"] ?>"><?= e($c["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Invoice Type</label>
                <select name="invoice_type" class="form-select">
                    <option value="Invoice">Invoice</option>
                    <option value="Proforma Invoice">Proforma Invoice</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Invoice Date</label>
                <input type="date" name="invoice_date" class="form-control" value="<?= date("Y-m-d") ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control" value="<?= date("Y-m-d", strtotime("+7 days")) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Shipping Address</label>
                <textarea name="shipping_address" class="form-control" rows="3" placeholder="Optional shipping address"></textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Notes / Terms</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Optional notes for the customer"></textarea>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Invoice Items</span>
            <button type="button" class="btn btn-sm btn-primary" onclick="addRow('itemsTable')">Add Item</button>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="itemsTable">
                <thead>
                    <tr>
                        <th style="min-width:240px;">Product</th>
                        <th>Description</th>
                        <th style="width:100px;">Qty</th>
                        <th style="width:130px;">Unit Price</th>
                        <th style="width:130px;">Line Total</th>
                        <th style="width:70px;"></th>
                    </tr>
                </thead>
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
                    <td><input name="qty[]" type="number" min="1" value="1" class="form-control item-qty" required></td>
                    <td><input name="price[]" type="number" step="0.01" min="0" value="0.00" class="form-control item-price" required></td>
                    <td><input class="form-control item-total" readonly value="$0.00"></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">X</button></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-end align-items-center mb-4">
        <div class="text-end">
            <div class="text-muted small">Subtotal</div>
            <div class="fs-4 fw-bold" id="invoiceTotal">$0.00</div>
        </div>
    </div>

    <button class="btn btn-success btn-lg">Create Invoice</button>
</form>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
