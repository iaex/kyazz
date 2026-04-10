<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

// Ensure document_counters table exists (for unique document numbering)
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS document_counters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            document_type VARCHAR(50) NOT NULL UNIQUE,
            next_number INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    );
    
    // Initialize counters if they don't exist
    $pdo->exec(
        "INSERT INTO document_counters (document_type, next_number) VALUES 
         ('invoice', 1),
         ('purchase_order', 1)
         ON DUPLICATE KEY UPDATE document_type=document_type"
    );
} catch (Exception $e) {
    // Table likely already exists, continue
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/purchase_orders/create.php");
}

$csrf = requestString("_csrf", "", 64);
verifyCsrfToken($csrf);

$user = currentUser();
$poNumber = requestString("po_number", "", 60);
$orderDate = requestDate("order_date", date("Y-m-d")) ?? date("Y-m-d");
$paymentTerms = requestString("payment_terms", "", 100);
$currency = requestString("currency", "USD", 10);
$incoterms = requestString("incoterms", "", 50);
$validityPeriod = requestString("validity_period", "", 50);
$buyerName = requestString("buyer_name", "", 100);
$buyerEmail = requestString("buyer_email", "", 100);
$buyerPhone = requestString("buyer_phone", "", 50);
$supplierCompany = requestString("supplier_company", "", 100);
$supplierAddress = requestString("supplier_address", "", 1000);
$supplierTel = requestString("supplier_tel", "", 50);
$supplierFax = requestString("supplier_fax", "", 50);
$supplierEmail = requestString("supplier_email", "", 100);
$supplierAttn = requestString("supplier_attn", "", 100);
$shipToCompany = requestString("ship_to_company", "", 100);
$shipToContact = requestString("ship_to_contact", "", 100);
$shipToAddress = requestString("ship_to_address", "", 1000);
$shipToTel = requestString("ship_to_tel", "", 50);
$remarksTerms = requestString("remarks_terms", "", 2000);

$itemNos = requestArray("item_no");
$partNos = requestArray("part_no");
$descriptions = requestArray("description");
$qtys = requestArray("qty");
$units = requestArray("unit");
$dcs = requestArray("dc");
$prices = requestArray("price");
$deliveryDates = requestArray("delivery_date");

if (empty($supplierCompany)) {
    redirect("/invoice.php");
}

$items = [];
$totalAmount = 0.0;
if (!arrayCountsMatch($itemNos, $partNos, $descriptions, $qtys, $units, $dcs, $prices, $deliveryDates)) {
    throw new RuntimeException("Invalid item rows.");
}
for ($i = 0; $i < count($descriptions); $i++) {
    $itemNo = is_numeric($itemNos[$i] ?? null) ? (int)$itemNos[$i] : 0;
    $partNo = clampText((string)($partNos[$i] ?? ""), 100);
    $desc = clampText((string)($descriptions[$i] ?? ""), 255);
    $qty = is_numeric($qtys[$i] ?? null) ? (float)$qtys[$i] : 0.0;
    $unit = clampText((string)($units[$i] ?? "PCS"), 20);
    $dc = clampText((string)($dcs[$i] ?? ""), 50);
    $price = is_numeric($prices[$i] ?? null) ? (float)$prices[$i] : 0.0;
    $deliveryDate = requestDate($deliveryDates[$i] ?? "", null);
    if ($desc === "" || $qty <= 0 || $price < 0) {
        continue;
    }
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = [
        "item_no" => $itemNo,
        "part_no" => $partNo,
        "description" => $desc,
        "quantity" => $qty,
        "unit" => $unit,
        "dc" => $dc,
        "unit_price" => $price,
        "line_total" => $lineTotal,
        "delivery_date" => $deliveryDate,
    ];
}

if (!$items) {
    redirect("/invoice.php");
}

// PO format: if po_number provided, use it; otherwise generate initials-year-PO-sequence
if ($poNumber !== "") {
    $existsStmt = $pdo->prepare("SELECT COUNT(*) FROM purchase_orders WHERE po_number = :po_number");
    $existsStmt->execute([":po_number" => $poNumber]);
    if ((int)$existsStmt->fetchColumn() > 0) {
        redirect("/invoice.php");
    }
} else {
    $poYear = (int)substr($orderDate, 0, 4);
    $poNumber = generateDocumentNumber($pdo, (int)$user["id"], "purchase_order", $poYear);
}

$empStmt = $pdo->prepare("SELECT full_name, employee_code FROM users WHERE id = :id");
$empStmt->execute([":id" => (int)$user["id"]]);
$employee = $empStmt->fetch() ?: ["full_name" => $user["full_name"], "employee_code" => $user["employee_code"]];

$pdo->beginTransaction();
try {
    $poStmt = $pdo->prepare(
        "INSERT INTO purchase_orders (po_number, vendor_id, user_id, po_date, total_amount, pdf_path, payment_terms, currency, incoterms, validity_period, buyer_name, buyer_email, buyer_phone, supplier_company, supplier_address, supplier_tel, supplier_fax, supplier_email, supplier_attn, ship_to_company, ship_to_contact, ship_to_address, ship_to_tel, remarks_terms)
         VALUES (:po_number, :vendor_id, :user_id, :po_date, :total_amount, '', :payment_terms, :currency, :incoterms, :validity_period, :buyer_name, :buyer_email, :buyer_phone, :supplier_company, :supplier_address, :supplier_tel, :supplier_fax, :supplier_email, :supplier_attn, :ship_to_company, :ship_to_contact, :ship_to_address, :ship_to_tel, :remarks_terms)"
    );
    $poStmt->execute([
        ":po_number" => $poNumber,
        ":vendor_id" => null,
        ":user_id" => (int)$user["id"],
        ":po_date" => $orderDate,
        ":total_amount" => $totalAmount,
        ":payment_terms" => $paymentTerms,
        ":currency" => $currency,
        ":incoterms" => $incoterms,
        ":validity_period" => $validityPeriod,
        ":buyer_name" => $buyerName,
        ":buyer_email" => $buyerEmail,
        ":buyer_phone" => $buyerPhone,
        ":supplier_company" => $supplierCompany,
        ":supplier_address" => $supplierAddress,
        ":supplier_tel" => $supplierTel,
        ":supplier_fax" => $supplierFax,
        ":supplier_email" => $supplierEmail,
        ":supplier_attn" => $supplierAttn,
        ":ship_to_company" => $shipToCompany,
        ":ship_to_contact" => $shipToContact,
        ":ship_to_address" => $shipToAddress,
        ":ship_to_tel" => $shipToTel,
        ":remarks_terms" => $remarksTerms,
    ]);
    $poId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        "INSERT INTO purchase_order_items (purchase_order_id, description, quantity, unit_price, line_total, part_no, unit, dc, delivery_date)
         VALUES (:purchase_order_id, :description, :quantity, :unit_price, :line_total, :part_no, :unit, :dc, :delivery_date)"
    );
    foreach ($items as $item) {
        $itemStmt->execute([
            ":purchase_order_id" => $poId,
            ":description" => $item["description"],
            ":quantity" => $item["quantity"],
            ":unit_price" => $item["unit_price"],
            ":line_total" => $item["line_total"],
            ":part_no" => $item["part_no"],
            ":unit" => $item["unit"],
            ":dc" => $item["dc"],
            ":delivery_date" => $item["delivery_date"],
        ]);
    }

    $companyName = "Kyazz Company Ltd";
    $companyLine = "123 Business Street, City • +1 (000) 000-0000 • procurement@kyazz.com";
    $currency = "$";

    $itemsRows = "";
    $n = 1;
    foreach ($items as $it) {
        $itemsRows .= "
            <tr>
                <td class='num'>{$n}</td>
                <td>" . e($it["part_no"]) . "</td>
                <td class='desc'>" . e($it["description"]) . "</td>
                <td class='right'>" . number_format((float)$it["quantity"], 2) . "</td>
                <td>" . e($it["unit"]) . "</td>
                <td>" . e($it["dc"]) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["unit_price"], 2) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["line_total"], 2) . "</td>
                <td>" . e($it["delivery_date"] ? $it["delivery_date"] : "") . "</td>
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
    <title>Purchase Order {$poNumber}</title>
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
            <div class='doc-title'>PURCHASE ORDER</div>
            <div class='doc-meta'>
                <div><strong>PO #:</strong> " . e($poNumber) . "</div>
                <div><strong>Date:</strong> " . e($orderDate) . "</div>
                <div><strong>Payment Terms:</strong> " . e($paymentTerms) . "</div>
                <div><strong>Currency:</strong> " . e($currency) . "</div>
                <div><strong>Incoterms:</strong> " . e($incoterms) . "</div>
                <div><strong>Validity Period:</strong> " . e($validityPeriod) . "</div>
            </div>
        </div>
        <div class='clearfix'></div>
    </div>

    <div class='row section'>
        <div style='width:50%; float:left;'>
            <div class='section-title'>Supplier</div>
            <div><strong>" . e($supplierCompany) . "</strong></div>
            <div class='small-text'>Address: " . nl2br(e($supplierAddress)) . "</div>
            <div class='small-text'>Tel: " . e($supplierTel) . "</div>
            <div class='small-text'>Fax: " . e($supplierFax) . "</div>
            <div class='small-text'>Email: " . e($supplierEmail) . "</div>
            <div class='small-text'>ATTN: " . e($supplierAttn) . "</div>
        </div>
        <div style='width:50%; float:left;'>
            <div class='section-title'>Buyer</div>
            <div><strong>" . e($buyerName) . "</strong></div>
            <div class='small-text'>Email: " . e($buyerEmail) . "</div>
            <div class='small-text'>Phone: " . e($buyerPhone) . "</div>
        </div>
        <div class='clearfix'></div>
    </div>

    <div class='row section'>
        <div style='width:50%; float:left;'>
            <div class='section-title'>Ship To</div>
            <div><strong>" . e($shipToCompany) . "</strong></div>
            <div class='small-text'>Contact: " . e($shipToContact) . "</div>
            <div class='small-text'>Address: " . nl2br(e($shipToAddress)) . "</div>
            <div class='small-text'>Tel: " . e($shipToTel) . "</div>
        </div>
        <div style='width:50%; float:left;'>
            <div class='section-title'>Prepared By</div>
            <div>" . e((string)$employee["full_name"]) . "</div>
            <div class='small-text'>Employee Code: " . e((string)$employee["employee_code"]) . "</div>
        </div>
        <div class='clearfix'></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style='width:40px;'>#</th>
                <th>Part No.</th>
                <th>Description / Brand</th>
                <th style='width:60px;'>Qty</th>
                <th style='width:50px;'>Unit</th>
                <th style='width:60px;'>DC</th>
                <th style='width:80px;' class='right'>Unit Price</th>
                <th style='width:80px;' class='right'>Amount</th>
                <th style='width:80px;'>Delivery Date</th>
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

    <div class='section'>
        <div class='section-title'>Remarks & Terms</div>
        <div class='small-text'>" . nl2br(e($remarksTerms)) . "</div>
    </div>

    <div class='footer'>
        <div class='footer-left'>
            Generated by system • This is a computer-generated purchase order.
        </div>
        <div class='footer-right'>
            Employee code: " . e((string)$employee["employee_code"]) . "
        </div>
    </div>
</body>
</html>";

    $pdfPath = renderPurchaseOrderPdf($html, $poNumber . ".pdf");
    $pdfStmt = $pdo->prepare("UPDATE purchase_orders SET pdf_path = :pdf WHERE id = :id");
    $pdfStmt->execute([":pdf" => $pdfPath, ":id" => $poId]);

    $pdo->commit();
    redirect("/modules/purchase_orders/index.php");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

