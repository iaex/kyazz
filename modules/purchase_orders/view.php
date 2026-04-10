<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare(
    "SELECT p.*, v.name AS vendor_name, u.full_name AS employee_name
     FROM purchase_orders p
     JOIN vendors v ON v.id = p.vendor_id
     JOIN users u ON u.id = p.user_id
     WHERE p.id = :id"
);
$stmt->execute([":id" => $id]);
$po = $stmt->fetch();
if (!$po) {
    redirect("/modules/purchase_orders/list.php");
}

$itemsStmt = $pdo->prepare("SELECT * FROM purchase_order_items WHERE purchase_order_id = :id ORDER BY id ASC");
$itemsStmt->execute([":id" => $id]);
$items = $itemsStmt->fetchAll();

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Purchase Order <?= e($po["po_number"]) ?></h4>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>/modules/purchase_orders/list.php" class="btn btn-outline-secondary">Back to List</a>
        <a href="<?= BASE_URL ?>/modules/purchase_orders/edit.php?id=<?= (int)$po["id"] ?>" class="btn btn-warning">Edit</a>
        <form method="POST" action="<?= BASE_URL ?>/modules/purchase_orders/convert_to_invoice.php" class="d-inline">
            <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="purchase_order_id" value="<?= (int)$po["id"] ?>">
            <button class="btn btn-primary">Convert to Invoice</button>
        </form>
        <a href="<?= BASE_URL ?>/modules/purchase_orders/delete.php?id=<?= (int)$po["id"] ?>" class="btn btn-danger">Delete</a>
    </div>
</div>
<div class="card mb-3"><div class="card-body">
    <p><strong>Vendor:</strong> <?= e($po["vendor_name"]) ?></p>
    <p><strong>Employee:</strong> <?= e($po["employee_name"]) ?></p>
    <p><strong>Date:</strong> <?= e($po["po_date"]) ?></p>
    <p><strong>Total:</strong> $<?= number_format((float)$po["total_amount"], 2) ?></p>
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($po["pdf_path"]): ?><a target="_blank" class="btn btn-success" href="<?= BASE_URL . $po["pdf_path"] ?>">Open PDF</a><?php endif; ?>
        <?php if ($po["pdf_path"]): ?><button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#emailBox">Email PDF</button><?php endif; ?>
    </div>

    <div class="collapse mt-3" id="emailBox">
        <form method="POST" action="<?= BASE_URL ?>/modules/purchase_orders/send_email.php" class="row g-2">
            <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="purchase_order_id" value="<?= (int)$po["id"] ?>">
            <div class="col-md-6">
                <input class="form-control" type="email" name="to_email" placeholder="Recipient email" required>
            </div>
            <div class="col-md-4">
                <input class="form-control" type="text" name="to_name" placeholder="Recipient name (optional)">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Send</button>
            </div>
        </form>
    </div>
</div></div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Description</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= e($item["description"]) ?></td>
                    <td><?= (float)$item["quantity"] ?></td>
                    <td>$<?= number_format((float)$item["unit_price"], 2) ?></td>
                    <td>$<?= number_format((float)$item["line_total"], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
