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

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Invoices</h4>
    <a href="<?= BASE_URL ?>/modules/invoices/create.php" class="btn btn-primary">Create Invoice</a>
</div>

<form class="mb-3">
    <div class="input-group">
        <input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search invoice number or customer">
        <button class="btn btn-outline-secondary">Search</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead><tr><th>Number</th><th>Customer</th><th>Date</th><th>Total</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($invoices as $row): ?>
                <tr>
                    <td><?= e($row["invoice_number"]) ?></td>
                    <td><?= e($row["customer_name"]) ?></td>
                    <td><?= e($row["invoice_date"]) ?></td>
                    <td>$<?= number_format((float)$row["total_amount"], 2) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$row["id"] ?>" class="btn btn-sm btn-outline-primary">View</a>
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
