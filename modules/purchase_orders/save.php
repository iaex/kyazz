<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/purchase_orders/create.php");
}

$vendorId = (int)($_POST["vendor_id"] ?? 0);
$poDate = $_POST["po_date"] ?? date("Y-m-d");
$descriptions = $_POST["description"] ?? [];
$qtys = $_POST["qty"] ?? [];
$prices = $_POST["price"] ?? [];
$user = currentUser();

if ($vendorId <= 0 || empty($descriptions)) {
    redirect("/modules/purchase_orders/create.php");
}

$poNumber = generateDocumentNumber($pdo, (int)$user["id"], "purchase_order");
$totalAmount = 0.0;
$items = [];
for ($i = 0; $i < count($descriptions); $i++) {
    $desc = trim((string)$descriptions[$i]);
    $qty = (float)($qtys[$i] ?? 0);
    $price = (float)($prices[$i] ?? 0);
    if ($desc === "" || $qty <= 0 || $price < 0) {
        continue;
    }
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = ["description" => $desc, "quantity" => $qty, "unit_price" => $price, "line_total" => $lineTotal];
}

if (empty($items)) {
    redirect("/modules/purchase_orders/create.php");
}

$pdo->beginTransaction();
try {
    $poStmt = $pdo->prepare(
        "INSERT INTO purchase_orders (po_number, vendor_id, user_id, po_date, total_amount, pdf_path)
         VALUES (:po_number, :vendor_id, :user_id, :po_date, :total_amount, '')"
    );
    $poStmt->execute([
        ":po_number" => $poNumber,
        ":vendor_id" => $vendorId,
        ":user_id" => (int)$user["id"],
        ":po_date" => $poDate,
        ":total_amount" => $totalAmount,
    ]);

    $poId = (int)$pdo->lastInsertId();
    $itemStmt = $pdo->prepare(
        "INSERT INTO purchase_order_items (purchase_order_id, description, quantity, unit_price, line_total)
         VALUES (:purchase_order_id, :description, :quantity, :unit_price, :line_total)"
    );
    foreach ($items as $item) {
        $itemStmt->execute([
            ":purchase_order_id" => $poId,
            ":description" => $item["description"],
            ":quantity" => $item["quantity"],
            ":unit_price" => $item["unit_price"],
            ":line_total" => $item["line_total"],
        ]);
    }

    $html = "<h2>Purchase Order {$poNumber}</h2><p>Date: {$poDate}</p><table border='1' width='100%' cellspacing='0' cellpadding='6'><tr><th>Description</th><th>Qty</th><th>Price</th><th>Total</th></tr>";
    foreach ($items as $item) {
        $html .= "<tr><td>" . e($item["description"]) . "</td><td>{$item["quantity"]}</td><td>" . number_format((float)$item["unit_price"], 2) . "</td><td>" . number_format((float)$item["line_total"], 2) . "</td></tr>";
    }
    $html .= "</table><h3 style='text-align:right'>Grand Total: $" . number_format($totalAmount, 2) . "</h3>";

    $pdfPath = renderPdf($html, $poNumber . ".pdf", "purchase_orders");
    $pdfStmt = $pdo->prepare("UPDATE purchase_orders SET pdf_path = :pdf_path WHERE id = :id");
    $pdfStmt->execute([":pdf_path" => $pdfPath, ":id" => $poId]);

    $pdo->commit();
    redirect("/modules/purchase_orders/list.php");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
