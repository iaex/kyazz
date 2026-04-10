<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM invoices WHERE id = :id");
$stmt->execute([":id" => $id]);
$inv = $stmt->fetch();
if (!$inv) redirect("/purchase_order.php");

$itemsStmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = :id ORDER BY id ASC");
$itemsStmt->execute([":id" => $id]);
$items = $itemsStmt->fetchAll();

?>
<?php include "../../include/head.php" ?>
<?php include "../../include/header.php" ?>
<?php include "../../include/sidebar.php" ?>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Edit Invoice</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li><a href="index.php"><i class="bx bx-home-alt"></i></a></li>
                <li><span>Documents</span></li>
                <li><span>Edit Invoice</span></li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12">
            <section class="card">
                <div class="card-body">
                    <div class="mb-4">
                        <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$inv["id"] ?>" class="btn btn-outline-secondary">Back to View</a>
                    </div>

                    <form method="POST" action="<?= BASE_URL ?>/modules/invoices/update.php" id="invoiceForm">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int)$inv["id"] ?>">

                        <div class="row gy-4">
                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header"><h4 class="card-title">Invoice Header</h4></div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Invoice No</label>
                                            <input type="text" name="invoice_number" class="form-control" value="<?= e($inv["invoice_number"]) ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="invoice_date" class="form-control" value="<?= e($inv["invoice_date"]) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Shipping Terms</label>
                                            <input type="text" name="shipping_terms" class="form-control" value="<?= e($inv["shipping_terms"] ?? "") ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Payment Term</label>
                                            <input type="text" name="payment_term" class="form-control" value="<?= e($inv["payment_term"] ?? "") ?>">
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header"><h4 class="card-title">Customer</h4></div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Attn</label>
                                            <input type="text" name="customer_attn" class="form-control" value="<?= e($inv["customer_attn"] ?? "") ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="customer_email" class="form-control" value="<?= e($inv["customer_email"] ?? "") ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Phone</label>
                                            <input type="text" name="customer_tel" class="form-control" value="<?= e($inv["customer_tel"] ?? "") ?>">
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header"><h4 class="card-title">Items</h4></div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="itemsTable">
                                                <thead>
                                                    <tr>
                                                        <th>Part No</th><th>Brand</th><th>Qty</th><th>Unit Price</th><th>Total</th><th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach ($items as $it): ?>
                                                    <tr>
                                                        <td><input name="part_no[]" class="form-control" value="<?= e($it["part_no"] ?? "") ?>"></td>
                                                        <td><input name="brand[]" class="form-control" value="<?= e($it["brand"] ?? "") ?>"></td>
                                                        <td><input name="qty[]" type="number" step="0.01" class="form-control item-qty" value="<?= (float)$it["quantity"] ?>" required></td>
                                                        <td><input name="price[]" type="number" step="0.01" class="form-control item-price" value="<?= (float)$it["unit_price"] ?>" required></td>
                                                        <td><input class="form-control item-total" readonly value="$<?= number_format((float)$it["line_total"], 2) ?>"></td>
                                                        <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Delete</button></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-primary mt-3" onclick="addItemRow()">Add Item</button>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success">Update Invoice</button>
                                    <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$inv["id"] ?>" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <?php include "../../include/sidebar-right.php" ?>
</section>

<script>
function updateTotals() {
    document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.item-qty')?.value || 0) || 0;
        const price = parseFloat(row.querySelector('.item-price')?.value || 0) || 0;
        const total = qty * price;
        row.querySelector('.item-total').value = '$' + total.toFixed(2);
    });
}

function addItemRow() {
    const tbody = document.querySelector('#itemsTable tbody');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td><input name="part_no[]" class="form-control"></td>
        <td><input name="brand[]" class="form-control"></td>
        <td><input name="qty[]" type="number" step="0.01" class="form-control item-qty" value="1" required></td>
        <td><input name="price[]" type="number" step="0.01" class="form-control item-price" value="0.00" required></td>
        <td><input class="form-control item-total" readonly value="$0.00"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="this.closest('tr').remove()">Delete</button></td>
    `;
    tbody.appendChild(row);
}

document.addEventListener('input', e => {
    if (e.target.matches('.item-qty, .item-price')) updateTotals();
});

window.addEventListener('load', updateTotals);
</script>
<?php include "../../include/footer.php" ?>
