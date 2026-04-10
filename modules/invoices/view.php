<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$id = (int)($_GET["id"] ?? 0);
$stmt = $pdo->prepare(
    "SELECT i.*, c.name AS customer_name, u.full_name AS employee_name
     FROM invoices i
     JOIN customers c ON c.id = i.customer_id
     JOIN users u ON u.id = i.user_id
     WHERE i.id = :id"
);
$stmt->execute([":id" => $id]);
$invoice = $stmt->fetch();
if (!$invoice) {
    redirect("/modules/invoices/list.php");
}

$itemsStmt = $pdo->prepare("SELECT * FROM invoice_items WHERE invoice_id = :id ORDER BY id ASC");
$itemsStmt->execute([":id" => $id]);
$items = $itemsStmt->fetchAll();

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Invoice <?= e($invoice["invoice_number"]) ?></h4>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= BASE_URL ?>/modules/invoices/list.php" class="btn btn-outline-secondary">Back to List</a>
        <a href="<?= BASE_URL ?>/modules/invoices/edit.php?id=<?= (int)$inv["id"] ?>" class="btn btn-warning">Edit</a>
        <a href="<?= BASE_URL ?>/modules/invoices/delete.php?id=<?= (int)$inv["id"] ?>" class="btn btn-danger">Delete</a>
    </div>
</div>
<div class="card mb-3"><div class="card-body">
    <p><strong>Customer:</strong> <?= e($invoice["customer_name"]) ?></p>
    <p><strong>Employee:</strong> <?= e($invoice["employee_name"]) ?></p>
    <p><strong>Date:</strong> <?= e($invoice["invoice_date"]) ?></p>
    <p><strong>Total:</strong> $<?= number_format((float)$invoice["total_amount"], 2) ?></p>
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($invoice["pdf_path"]): ?><a target="_blank" class="btn btn-success" href="<?= BASE_URL . $invoice["pdf_path"] ?>">Open PDF</a><?php endif; ?>
        <?php if ($invoice["pdf_path"]): ?><button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#emailBox">Email PDF</button><?php endif; ?>
    </div>

    <div class="collapse mt-3" id="emailBox">
        <form method="POST" action="<?= BASE_URL ?>/modules/invoices/send_email.php" class="row g-2">
            <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="invoice_id" value="<?= (int)$invoice["id"] ?>">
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
