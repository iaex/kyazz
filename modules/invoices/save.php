<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/invoices/create.php");
}

$customerId = (int)($_POST["customer_id"] ?? 0);
$invoiceDate = $_POST["invoice_date"] ?? date("Y-m-d");
$descriptions = $_POST["description"] ?? [];
$qtys = $_POST["qty"] ?? [];
$prices = $_POST["price"] ?? [];
$user = currentUser();

if ($customerId <= 0 || empty($descriptions)) {
    redirect("/modules/invoices/create.php");
}

$invoiceNumber = generateDocumentNumber($pdo, (int)$user["id"], "invoice");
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
    redirect("/modules/invoices/create.php");
}

$pdo->beginTransaction();
try {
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
    $itemStmt = $pdo->prepare(
        "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total)
         VALUES (:invoice_id, :description, :quantity, :unit_price, :line_total)"
    );
    foreach ($items as $item) {
        $itemStmt->execute([
            ":invoice_id" => $invoiceId,
            ":description" => $item["description"],
            ":quantity" => $item["quantity"],
            ":unit_price" => $item["unit_price"],
            ":line_total" => $item["line_total"],
        ]);
    }

    $html = "<h2>Invoice {$invoiceNumber}</h2><p>Date: {$invoiceDate}</p><table border='1' width='100%' cellspacing='0' cellpadding='6'><tr><th>Description</th><th>Qty</th><th>Price</th><th>Total</th></tr>";
    foreach ($items as $item) {
        $html .= "<tr><td>" . e($item["description"]) . "</td><td>{$item["quantity"]}</td><td>" . number_format((float)$item["unit_price"], 2) . "</td><td>" . number_format((float)$item["line_total"], 2) . "</td></tr>";
    }
    $html .= "</table><h3 style='text-align:right'>Grand Total: $" . number_format($totalAmount, 2) . "</h3>";

    $pdfPath = renderPdf($html, $invoiceNumber . ".pdf", "invoices");
    $pdfStmt = $pdo->prepare("UPDATE invoices SET pdf_path = :pdf_path WHERE id = :id");
    $pdfStmt->execute([":pdf_path" => $pdfPath, ":id" => $invoiceId]);

    $pdo->commit();
    redirect("/modules/invoices/list.php");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
