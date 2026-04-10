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
    redirect("/purchase_order.php");
}

$csrf = requestString("_csrf", "", 64);
verifyCsrfToken($csrf);

$user = currentUser();
$invoiceNumberInput = requestString("invoice_number", "", 64);
$invoiceDate = requestDate("invoice_date", date("Y-m-d")) ?? date("Y-m-d");
$shippingTerms = requestString("shipping_terms", "", 100);
$paymentTerm = requestString("payment_term", "", 100);
$deliveryTerm = requestString("delivery_term", "", 50);
$customerId = requestInt("customer_id", 0, 1);
$customerAttn = requestString("customer_attn", "", 100);
$customerTel = requestString("customer_tel", "", 50);
$customerEmail = requestString("customer_email", "", 100);
$companyName = requestString("company_name", "Kyazz Electronics Network B.V.", 100);
$salesPerson = requestString("sales_person", "", 100);
$salesPhone = requestString("sales_phone", "", 50);
$salesEmail = requestString("sales_email", "", 100);
$bankBeneficiary = requestString("bank_beneficiary", "Kyazz Electronics Network B. V.", 100);
$bankName = requestString("bank_name", "ING Bank", 100);
$bankAddress = requestString("bank_address", "Houtplein 9, 2012 DD Haarlem, Netherlands", 200);
$accountNo = requestString("account_no", "NL88 INGB 0116 8810 11", 50);
$swiftCode = requestString("swift_code", "INGBNL2A", 20);
$contactTel = requestString("contact_tel", "+31208004850", 50);
$contactEmail = requestString("contact_email", "office@kyazz.com", 100);
$contactWeb = requestString("contact_web", "www.kyazz.nl", 100);

$itemNos = requestArray("item_no");
$partNos = requestArray("part_no");
$brands = requestArray("brand");
$qtys = requestArray("qty");
$prices = requestArray("price");
$dcs = requestArray("dc");
$lts = requestArray("lt");

if ($customerId <= 0) {
    redirect("/purchase_order.php");
}

// Build line items
$items = [];
$totalAmount = 0.0;
if (!arrayCountsMatch($itemNos, $partNos, $brands, $qtys, $prices, $dcs, $lts)) {
    throw new RuntimeException("Invalid item rows.");
}
for ($i = 0; $i < count($qtys); $i++) {
    $itemNo = is_numeric($itemNos[$i] ?? null) ? (int)$itemNos[$i] : 0;
    $partNo = clampText((string)($partNos[$i] ?? ""), 100);
    $brand = clampText((string)($brands[$i] ?? ""), 100);
    $qty = is_numeric($qtys[$i] ?? null) ? (float)$qtys[$i] : 0.0;
    $price = is_numeric($prices[$i] ?? null) ? (float)$prices[$i] : 0.0;
    $dc = clampText((string)($dcs[$i] ?? ""), 50);
    $lt = clampText((string)($lts[$i] ?? ""), 50);
    if ($qty <= 0 || $price < 0) {
        continue;
    }
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = [
        "item_no" => $itemNo,
        "part_no" => $partNo,
        "brand" => $brand,
        "quantity" => $qty,
        "unit_price" => $price,
        "line_total" => $lineTotal,
        "dc" => $dc,
        "lt" => $lt,
    ];
}

if (!$items) {
    redirect("/purchase_order.php");
}

// Invoice number format: initials-year-sequence (e.g. IA-2026-000123)
$invoiceNumber = "";
if ($invoiceNumberInput !== "") {
    $invoiceNumber = $invoiceNumberInput;
    $existsStmt = $pdo->prepare("SELECT COUNT(*) FROM invoices WHERE invoice_number = :invoice_number");
    $existsStmt->execute([":invoice_number" => $invoiceNumber]);
    if ((int)$existsStmt->fetchColumn() > 0) {
        redirect("/purchase_order.php");
    }
} else {
    $invoiceYear = (int)substr($invoiceDate, 0, 4);
    $invoiceNumber = generateDocumentNumber($pdo, (int)$user["id"], "invoice", $invoiceYear);
}

// Fetch customer + employee info for PDF
$custStmt = $pdo->prepare("SELECT name, email, phone, address FROM customers WHERE id = :id");
$custStmt->execute([":id" => $customerId]);
$customer = $custStmt->fetch();
if (!$customer) {
    redirect("/purchase_order.php");
}

$empStmt = $pdo->prepare("SELECT full_name, employee_code FROM users WHERE id = :id");
$empStmt->execute([":id" => (int)$user["id"]]);
$employee = $empStmt->fetch() ?: ["full_name" => $user["full_name"], "employee_code" => $user["employee_code"]];

$shippingHtml = $shippingAddress !== "" ? "<div class='section-title'>Ship To</div>" . nl2br(e($shippingAddress)) : "";
$notesHtml = $notes !== "" ? "<div class='section'><div class='section-title'>Notes</div><div class='small-text'>" . nl2br(e($notes)) . "</div></div>" : "";

$pdo->beginTransaction();
try {
    $invStmt = $pdo->prepare(
        "INSERT INTO invoices (invoice_number, customer_id, user_id, invoice_date, total_amount, pdf_path, shipping_terms, payment_term, delivery_term, customer_attn, customer_tel, customer_email, company_name, sales_person, sales_phone, sales_email, bank_beneficiary, bank_name, bank_address, account_no, swift_code, contact_tel, contact_email, contact_web)
         VALUES (:invoice_number, :customer_id, :user_id, :invoice_date, :total_amount, '', :shipping_terms, :payment_term, :delivery_term, :customer_attn, :customer_tel, :customer_email, :company_name, :sales_person, :sales_phone, :sales_email, :bank_beneficiary, :bank_name, :bank_address, :account_no, :swift_code, :contact_tel, :contact_email, :contact_web)"
    );
    $invStmt->execute([
        ":invoice_number" => $invoiceNumber,
        ":customer_id" => $customerId,
        ":user_id" => (int)$user["id"],
        ":invoice_date" => $invoiceDate,
        ":total_amount" => $totalAmount,
        ":shipping_terms" => $shippingTerms,
        ":payment_term" => $paymentTerm,
        ":delivery_term" => $deliveryTerm,
        ":customer_attn" => $customerAttn,
        ":customer_tel" => $customerTel,
        ":customer_email" => $customerEmail,
        ":company_name" => $companyName,
        ":sales_person" => $salesPerson,
        ":sales_phone" => $salesPhone,
        ":sales_email" => $salesEmail,
        ":bank_beneficiary" => $bankBeneficiary,
        ":bank_name" => $bankName,
        ":bank_address" => $bankAddress,
        ":account_no" => $accountNo,
        ":swift_code" => $swiftCode,
        ":contact_tel" => $contactTel,
        ":contact_email" => $contactEmail,
        ":contact_web" => $contactWeb,
    ]);
    $invoiceId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare(
        "INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total, part_no, brand, dc, lt)
         VALUES (:invoice_id, :description, :quantity, :unit_price, :line_total, :part_no, :brand, :dc, :lt)"
    );
    foreach ($items as $item) {
        $itemStmt->execute([
            ":invoice_id" => $invoiceId,
            ":description" => $item["brand"] . ' ' . $item["part_no"],
            ":quantity" => $item["quantity"],
            ":unit_price" => $item["unit_price"],
            ":line_total" => $item["line_total"],
            ":part_no" => $item["part_no"],
            ":brand" => $item["brand"],
            ":dc" => $item["dc"],
            ":lt" => $item["lt"],
        ]);
    }

    $companyName = $companyName ?: "Kyazz Electronics Network B.V.";
    $currency = "$";

    $itemsRows = "";
    $n = 1;
    foreach ($items as $it) {
        $itemsRows .= "
            <tr>
                <td class='num'>{$n}</td>
                <td>" . e($it["part_no"]) . "</td>
                <td>" . e($it["brand"]) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["unit_price"], 2) . "</td>
                <td class='right'>" . number_format((float)$it["quantity"], 2) . "</td>
                <td class='right'>{$currency}" . number_format((float)$it["line_total"], 2) . "</td>
                <td>" . e($it["dc"]) . "</td>
                <td>" . e($it["lt"]) . "</td>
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
        .header { text-align: center; margin-bottom: 18px; }
        .title { font-size: 16px; font-weight: bold; }
        .company-info { text-align: center; margin-bottom: 10px; }
        .doc-info { margin-bottom: 18px; }
        .doc-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .section { margin-bottom: 18px; }
        .section-title { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #777; margin-bottom: 4px; }
        .small-text { font-size: 10px; color: #555; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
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
        .center { text-align: center; }

        .totals { text-align: right; margin-top: 14px; }
        .totals .label { color: #555; font-size: 11px; }
        .totals .value { font-weight: bold; font-size: 12px; }

        .footer {
            margin-top: 30px;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #e0e0ec;
            padding-top: 8px;
        }
    </style>
    <title>Proforma Invoice {$invoiceNumber}</title>
</head>
<body>
    <div class='header'>
        <div class='title'>Proforma Invoice</div>
        <div class='company-info'>
            <div>" . e($companyName) . "</div>
            <div>Siriusdreef 17-27, 2132WT, Hoofddorp, Netherlands</div>
            <div>KVK: 98742159</div>
        </div>
    </div>

    <div class='doc-info'>
        <div class='doc-row'>
            <div><strong>Date:</strong> " . e($invoiceDate) . "</div>
            <div><strong>Invoice No:</strong> " . e($invoiceNumber) . "</div>
        </div>
    </div>

    <div class='section'>
        <div class='section-title'>Quote To:</div>
        <div>" . e((string)$customer["name"]) . "</div>
        <div><strong>Attn:</strong> " . e($customerAttn) . "</div>
        <div><strong>Tel:</strong> " . e($customerTel) . "</div>
        <div><strong>Email:</strong> " . e($customerEmail) . "</div>
    </div>

    <div class='section'>
        <div class='section-title'>Quote From:</div>
        <div>" . e($companyName) . "</div>
        <div><strong>Sales:</strong> " . e($salesPerson) . "</div>
        <div><strong>Phone:</strong> " . e($salesPhone) . "</div>
        <div><strong>Email:</strong> " . e($salesEmail) . "</div>
    </div>

    <div class='section'>
        <div>In order to keep long term business with your great company, we are pleased to quote the part as follows;</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style='width:40px;'>Item</th>
                <th>PART NO</th>
                <th>BRAND</th>
                <th class='right'>Unit Price $</th>
                <th class='right'>QTY</th>
                <th class='right'>Total Cost</th>
                <th>DC</th>
                <th>LT</th>
            </tr>
        </thead>
        <tbody>
            {$itemsRows}
        </tbody>
    </table>

    <div class='totals'>
        <div class='label'>Grand Total:</div>
        <div class='value'>{$currency}" . number_format((float)$totalAmount, 2) . "</div>
    </div>

    <div class='section'>
        <div>All the above listed item(s) are in original package and unused.</div>
    </div>

    <div class='section'>
        <div><strong>Shipping Terms:</strong> " . e($shippingTerms) . "</div>
        <div><strong>Payment Term:</strong> " . e($paymentTerm) . "</div>
        <div><strong>Delivery Term:</strong> " . e($deliveryTerm) . "</div>
    </div>

    <div class='section'>
        <div>Please feel free to contact us if you have any question.</div>
        <div>Best Regards.</div>
    </div>

    <div class='section'>
        <div class='section-title'>Bank Information:</div>
        <div><strong>Beneficiary Name:</strong> " . e($bankBeneficiary) . "</div>
        <div><strong>Bank:</strong> " . e($bankName) . "</div>
        <div><strong>Bank Address:</strong> " . e($bankAddress) . "</div>
        <div><strong>Account No:</strong> " . e($accountNo) . "</div>
        <div><strong>Swift Code/BIC:</strong> " . e($swiftCode) . "</div>
    </div>

    <div class='footer'>
        <div><strong>Tel:</strong> " . e($contactTel) . "</div>
        <div><strong>Email:</strong> " . e($contactEmail) . "</div>
        <div><strong>Web:</strong> " . e($contactWeb) . "</div>
    </div>
</body>
</html>";

    $pdfPath = renderInvoicePdf($html, $invoiceNumber . ".pdf");

    $pdfStmt = $pdo->prepare("UPDATE invoices SET pdf_path = :pdf WHERE id = :id");
    $pdfStmt->execute([":pdf" => $pdfPath, ":id" => $invoiceId]);

    $pdo->commit();
    redirect("/purchase_order.php");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

