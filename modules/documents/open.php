<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

$type = strtolower(trim((string)($_GET["type"] ?? "")));
$token = trim((string)($_GET["token"] ?? ""));

if ($token === "" || !in_array($type, ["invoice", "purchase_order"], true)) {
    http_response_code(404);
    exit("Invalid document link.");
}

if ($type === "invoice") {
    $stmt = $pdo->prepare("SELECT id, invoice_number FROM invoices WHERE doc_token = :token LIMIT 1");
    $stmt->execute([":token" => $token]);
    $doc = $stmt->fetch();

    if (!$doc) {
        http_response_code(404);
        exit("Invoice not found.");
    }

    header("Location: " . BASE_URL . "/modules/invoices/view.php?id=" . (int)$doc["id"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, po_number FROM purchase_orders WHERE doc_token = :token LIMIT 1");
$stmt->execute([":token" => $token]);
$doc = $stmt->fetch();

if (!$doc) {
    http_response_code(404);
    exit("Purchase order not found.");
}

header("Location: " . BASE_URL . "/modules/purchase_orders/view.php?id=" . (int)$doc["id"]);
exit;
