<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/invoices/create.php");
}

$csrf = requestString("_csrf", "", 64);
verifyCsrfToken($csrf);

$user = currentUser();
$customerId = requestInt("customer_id", 0, 1);
$invoiceDate = requestDate("invoice_date", date("Y-m-d")) ?? date("Y-m-d");
$productIds = requestArray("product_id");
$descriptions = requestArray("description");
$qtys = requestArray("qty");
$prices = requestArray("price");

if ($customerId <= 0) {
    redirect("/modules/invoices/create.php");
}

// Build line items
$items = [];
$totalAmount = 0.0;
if (!arrayCountsMatch($productIds, $descriptions, $qtys, $prices)) {
    throw new RuntimeException("Invalid item rows.");
}
for ($i = 0; $i < count($descriptions); $i++) {
    $productId = is_numeric($productIds[$i] ?? null) ? (int)$productIds[$i] : 0;
    $desc = clampText((string)($descriptions[$i] ?? ""), 255);
    $qty = is_numeric($qtys[$i] ?? null) ? (float)$qtys[$i] : 0.0;
    $price = is_numeric($prices[$i] ?? null) ? (float)$prices[$i] : 0.0;
    if ($desc === "" || $qty <= 0 || $price < 0) {
        continue;
    }
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = [
        "product_id" => $productId > 0 ? $productId : null,
        "description" => $desc,
        "quantity" => $qty,
        "unit_price" => $price,
        "line_total" => $lineTotal,
    ];
}

if (!$items) {
    redirect("/modules/invoices/create.php");
}

// Invoice number format: employee_code + initials + "-" + 5 digit increment
$invoiceNumber = generateDocumentNumber($pdo, (int)$user["id"], "invoice");

// Fetch customer + employee info for PDF
$custStmt = $pdo->prepare("SELECT name, email, phone, address FROM customers WHERE id = :id");
$custStmt->execute([":id" => $customerId]);
$customer = $custStmt->fetch();
if (!$customer) {
    redirect("/modules/invoices/create.php");
}

$empStmt = $pdo->prepare("SELECT full_name, employee_code FROM users WHERE id = :id");
$empStmt->execute([":id" => (int)$user["id"]]);
$employee = $empStmt->fetch() ?: ["full_name" => $user["full_name"], "employee_code" => $user["employee_code"]];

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

    $itemHasProduct = dbHasColumn($pdo, "invoice_items", "product_id");
    $itemStmt = $itemHasProduct
        ? $pdo->prepare(
            "INSERT INTO invoice_items (invoice_id, product_id, description, quantity, unit_price, line_total)
             VALUES (:invoice_id, :product_id, :description, :quantity, :unit_price, :line_total)"
        )
        : $pdo->prepare(
            "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total)
             VALUES (:invoice_id, :description, :quantity, :unit_price, :line_total)"
        );
    foreach ($items as $item) {
        $params = [
            ":invoice_id" => $invoiceId,
            ":description" => $item["description"],
            ":quantity" => $item["quantity"],
            ":unit_price" => $item["unit_price"],
            ":line_total" => $item["line_total"],
        ];
        if ($itemHasProduct) {
            $params[":product_id"] = $item["product_id"];
        }
        $itemStmt->execute($params);
    }

    // Reduce stock for product-linked items
    if (dbHasColumn($pdo, "products", "stock_qty") && $itemHasProduct) {
        $stockStmt = $pdo->prepare("UPDATE products SET stock_qty = stock_qty - :qty WHERE id = :id");
        foreach ($items as $item) {
            if (!empty($item["product_id"])) {
                $stockStmt->execute([":qty" => $item["quantity"], ":id" => (int)$item["product_id"]]);
            }
        }
    }

    // Professional PDF layout (dompdf friendly: inline CSS, tables)
    $companyName = "Kyazz Company Ltd";
    $companyLine = "123 Business Street, City • +1 (000) 000-0000 • billing@kyazz.com";
    $currency = "$";

    $itemsRows = "";
    $n = 1;
    foreach ($items as $it) {
        $itemsRows .= "
            <tr>
                <td class='num'>{$n}</td>
                <td class='desc'>" . e($it["description"]) . "</td>
                <td class='right'>" . number_format((float)$it["quantity"], 2) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["unit_price"], 2) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["line_total"], 2) . "</td>
            </tr>
        ";
        $n++;
    }

    $html = "
<!doctype html>
<html>
<head>
    <meta charset='utf-8'>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; margin: 24px; }
        .header { border-bottom: 2px solid #0d47a1; padding-bottom: 12px; margin-bottom: 18px; }
        .branding { width: 60%; float: left; }
        .branding-logo {
            width: 46px;
            height: 46px;
            border-radius: 4px;
            background: #0d47a1;
            display: inline-block;
            margin-right: 10px;
        }
        .company-block { display: inline-block; vertical-align: top; }
        .company-name { font-size: 18px; font-weight: bold; letter-spacing: 0.5px; }
        .company-line { color: #555; font-size: 10px; margin-top: 2px; }
        .doc-info { width: 40%; float: right; text-align: right; font-size: 11px; }
        .doc-title { font-size: 14px; font-weight: bold; color: #0d47a1; letter-spacing: 1px; }
        .doc-meta { margin-top: 6px; }
        .row { width: 100%; }
        .clearfix { clear: both; }

        .section { margin-bottom: 18px; }
        .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #777; margin-bottom: 4px; }
        .small-text { font-size: 10px; color: #555; }

        table { width: 100%; border-collapse: collapse; }
        th {
            background: #f2f2f7;
            text-align: left;
            padding: 8px;
            border: 1px solid #d0d0dd;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 7px 8px;
            border: 1px solid #e0e0ec;
            vertical-align: top;
            font-size: 11px;
        }
        .right { text-align: right; }
        .num { width: 28px; text-align: right; color: #666; }
        .desc { width: 55%; }

        .totals { width: 40%; float: right; margin-top: 14px; }
        .totals td { border: none; padding: 4px 0; }
        .totals .label { color: #555; font-size: 11px; }
        .totals .value { text-align: right; font-weight: bold; font-size: 12px; }

        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #e0e0ec;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
        }
        .footer-left { }
        .footer-right { text-align: right; }
    </style>
    <title>Invoice {$invoiceNumber}</title>
</head>
<body>
    <div class='header'>
        <div class='branding'>
            <span class='branding-logo'></span>
            <div class='company-block'>
                <div class='company-name'>" . e($companyName) . "</div>
                <div class='company-line'>" . e($companyLine) . "</div>
            </div>
        </div>
        <div class='doc-info'>
            <div class='doc-title'>INVOICE</div>
            <div class='doc-meta'>
                <div><strong>Invoice #:</strong> " . e($invoiceNumber) . "</div>
                <div><strong>Date:</strong> " . e($invoiceDate) . "</div>
                <div><strong>Employee Code:</strong> " . e((string)$employee["employee_code"]) . "</div>
            </div>
        </div>
        <div class='clearfix'></div>
    </div>

    <div class='row section'>
        <div style='width:60%; float:left;'>
            <div class='section-title'>Bill To</div>
            <div>" . e((string)$customer["name"]) . "</div>
            <div class='small-text'>" . e((string)($customer["email"] ?? "")) . "</div>
            <div class='small-text'>" . e((string)($customer["phone"] ?? "")) . "</div>
            <div class='small-text'>" . nl2br(e((string)($customer["address"] ?? ""))) . "</div>
        </div>
        <div style='width:40%; float:right; text-align:right;'>
            <div class='section-title'>Prepared By</div>
            <div>" . e((string)$employee["full_name"]) . "</div>
        </div>
        <div class='clearfix'></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style='width:40px;'>#</th>
                <th>Description</th>
                <th style='width:80px;' class='right'>Qty</th>
                <th style='width:95px;' class='right'>Unit Price</th>
                <th style='width:110px;' class='right'>Line Total</th>
            </tr>
        </thead>
        <tbody>
            {$itemsRows}
        </tbody>
    </table>

    <table class='totals'>
        <tr>
            <td class='label'>Total</td>
            <td class='value'>{$currency}" . number_format((float)$totalAmount, 2) . "</td>
        </tr>
    </table>
    <div class='clearfix'></div>

    <div class='footer'>
        <div class='footer-left'>
            Generated by system • This is a computer-generated invoice.
        </div>
        <div class='footer-right'>
            Employee code: " . e((string)$employee["employee_code"]) . "
        </div>
    </div>
</body>
</html>";

    $pdfPath = renderInvoicePdf($html, $invoiceNumber . ".pdf");

    $pdfStmt = $pdo->prepare("UPDATE invoices SET pdf_path = :pdf WHERE id = :id");
    $pdfStmt->execute([":pdf" => $pdfPath, ":id" => $invoiceId]);

    $pdo->commit();
    redirect("/modules/invoices/index.php");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

