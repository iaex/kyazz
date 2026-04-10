<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$id = requestInt("id", 0, 1);
if ($id <= 0) redirect("/modules/invoices/list.php");

// Verify CSRF
$method = $_SERVER["REQUEST_METHOD"];
if ($method === "POST") {
    $csrf = requestString("_csrf", "", 64);
    verifyCsrfToken($csrf);
    
    $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = :id")->execute([":id" => $id]);
    $pdo->prepare("DELETE FROM invoices WHERE id = :id")->execute([":id" => $id]);
    
    redirect("/modules/invoices/list.php");
}

// GET - show confirmation
require_once __DIR__ . "/../../includes/header.php";
?>
<div class="card">
    <div class="card-body">
        <h5>Delete Invoice?</h5>
        <p>Are you sure? This action cannot be undone.</p>
        <form method="POST" class="d-inline">
            <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int)$id ?>">
            <button class="btn btn-danger">Yes, Delete</button>
            <a href="<?= BASE_URL ?>/modules/invoices/view.php?id=<?= (int)$id ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
