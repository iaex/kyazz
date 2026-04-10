<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/purchase_orders/index.php");
}

verifyCsrfToken(requestString("_csrf", "", 64));
$poId = requestInt("purchase_order_id", 0, 1);
if ($poId <= 0) {
    redirect("/modules/purchase_orders/index.php");
}

// This conversion keeps reference ID by writing into invoices.pdf_path? (No column exists yet)
// Code-only change: store reference in invoice_items descriptions and keep a visible note in PDF.

$poStmt = $pdo->prepare(
    "SELECT p.*, v.name AS vendor_name
     FROM purchase_orders p
     JOIN vendors v ON v.id = p.vendor_id
     WHERE p.id = :id"
);
$poStmt->execute([":id" => $poId]);
$po = $poStmt->fetch();
if (!$po) {
    redirect("/modules/purchase_orders/index.php");
}

$itemsStmt = $pdo->prepare("SELECT * FROM purchase_order_items WHERE purchase_order_id = :id ORDER BY id ASC");
$itemsStmt->execute([":id" => $poId]);
$items = $itemsStmt->fetchAll();
if (!$items) {
    redirect("/modules/purchase_orders/view.php?id=" . $poId);
}

// Choose a customer placeholder: require at least one customer (first one) for now.
$customerId = (int)$pdo->query("SELECT id FROM customers ORDER BY id ASC LIMIT 1")->fetchColumn();
if ($customerId <= 0) {
    throw new RuntimeException("No customers found. Create at least one customer to convert PO to invoice.");
}

$user = currentUser();
$invoiceDate = (string)($po["po_date"] ?? date("Y-m-d"));

$pdo->beginTransaction();
try {
    $invoiceNumber = generateDocumentNumber($pdo, (int)$user["id"], "invoice");

    $totalAmount = 0.0;
    foreach ($items as $it) {
        $totalAmount += (float)$it["line_total"];
    }

    $invStmt = $pdo->prepare(
        "INSERT INTO invoices (invoice_number, customer_id, user_id, invoice_date, total_amount, pdf_path)
         VALUES (:invoice_number, :customer_id, :user_id, :invoice_date, :total_amount, '')"
    );
    $invStmt->execute([
        ":invoice_number" => $invoiceNumber,
        ":customer_id" => $customerId,
        ":user_id" => (int)$user["id"],
        ":invoice_date" => $invoiceDate,
        ":total_amount" => $totalAmount,
    ]);
    $invoiceId = (int)$pdo->lastInsertId();

    $notePrefix = "Converted from PO " . (string)$po["po_number"] . " (Vendor: " . (string)$po["vendor_name"] . ")";
    $itemHasProduct = dbHasColumn($pdo, "invoice_items", "product_id") && array_key_exists("product_id", $items[0]);
    $itemStmt = $itemHasProduct
        ? $pdo->prepare(
            "INSERT INTO invoice_items (invoice_id, product_id, description, quantity, unit_price, line_total)
             VALUES (:invoice_id, :product_id, :description, :quantity, :unit_price, :line_total)"
        )
        : $pdo->prepare(
            "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total)
             VALUES (:invoice_id, :description, :quantity, :unit_price, :line_total)"
        );

    foreach ($items as $idx => $it) {
        $desc = ($idx === 0 ? $notePrefix . "\n" : "") . (string)$it["description"];
        $params = [
            ":invoice_id" => $invoiceId,
            ":description" => clampText($desc, 255),
            ":quantity" => (float)$it["quantity"],
            ":unit_price" => (float)$it["unit_price"],
            ":line_total" => (float)$it["line_total"],
        ];
        if ($itemHasProduct) {
            $params[":product_id"] = $it["product_id"] ?? null;
        }
        $itemStmt->execute($params);
    }

    // Generate invoice PDF (reuse existing logic by redirecting to view? keep simple: mark no PDF here)
    $pdo->commit();

    redirect("/modules/invoices/view.php?id=" . $invoiceId);
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

