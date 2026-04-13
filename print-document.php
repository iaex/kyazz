<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request");
}

verifyCsrfToken(requestString("_csrf", "", 64));

$documentType = strtolower(trim((string)($_POST["document_type"] ?? "invoice")));
if (!in_array($documentType, ["invoice", "purchase_order"], true)) {
    $documentType = "invoice";
}

function pv(string $key, string $default = ""): string
{
    return htmlspecialchars((string)($_POST[$key] ?? $default), ENT_QUOTES, "UTF-8");
}

function pa(string $key): array
{
    $v = $_POST[$key] ?? [];
    return is_array($v) ? $v : [];
}

$user = currentUser();
$companyTitle = "Kyazz Electronics Network";
$companyEmail = "office@kyazz.com";
$companyPhone = "+31208004850";
$companyWeb   = "www.kyazz.nl";
$companyAddress = "Siriusdreef 17–27, 2132WT, Hoofddorp, Netherlands";
$companyKvK = "KVK: 98742159";

$logoWeb = BASE_URL . "/img/logo-kyazz.jpg";
$sealText = "KYAZZ\nELECTRONICS\nK\nNETWORK B.V.\nKVK - 98742159";

if ($documentType === "invoice") {
    $docNo = pv("invoice_number");
    if ($docNo === "") {
        $docNo = nextDocumentNumberForUser($pdo, $user, "invoice");
    }

    $docDate = pv("invoice_date", date("Y-m-d"));
    $title = "Proforma Invoice";

    $leftBlockTitle = "QUOTE TO";
    $rightBlockTitle = "QUOTE FROM";

    $toCompany = "";
    $customerId = (int)($_POST["customer_id"] ?? 0);
    if ($customerId > 0) {
        try {
            $stmt = $pdo->prepare("SELECT name FROM customers WHERE id = :id LIMIT 1");
            $stmt->execute([":id" => $customerId]);
            $toCompany = (string)($stmt->fetchColumn() ?: "");
        } catch (Throwable $e) {
            $toCompany = "";
        }
    }

    $toAttn = pv("customer_attn");
    $toTel = pv("customer_tel");
    $toEmail = pv("customer_email");

    $fromCompany = pv("company_name", $companyTitle);
    $fromSales = pv("sales_person");
    $fromPhone = pv("sales_phone");
    $fromEmail = pv("sales_email");

    $shippingTerms = pv("shipping_terms");
    $paymentTerms  = pv("payment_term");
    $deliveryTerm  = pv("delivery_term");

    $bankLabel = "BANK INFORMATION";
    $bankLine1 = "Beneficiary Name:";
    $bankValue1 = pv("bank_beneficiary");
    $bankLine2 = "Bank:";
    $bankValue2 = pv("bank_name");
    $bankLine3 = "Bank A/C:";
    $bankValue3 = pv("account_no");

    $itemPart = pa("part_no");
    $itemBrand = pa("brand");
    $itemQty = pa("qty");
    $itemPrice = pa("price");
    $itemDc = pa("dc");
    $itemLt = pa("lt");

    $showPackage = true;
    $packageValue = "STD";
    $showShippingCost = false;
    $shippingCost = 0.0;

} else {
    $docNo = pv("po_number");
    if ($docNo === "") {
        $docNo = nextDocumentNumberForUser($pdo, $user, "purchase_order");
    }

    $docDate = pv("order_date", date("Y-m-d"));
    $title = "Purchase Order";

    $leftBlockTitle = "QUOTE TO";
    $rightBlockTitle = "QUOTE FROM";

    $toCompany = pv("supplier_company");
    $toAttn = pv("supplier_attn");
    $toTel = pv("supplier_tel");
    $toEmail = pv("supplier_email");

    $fromCompany = $companyTitle;
    $fromSales = pv("buyer_name");
    $fromPhone = pv("buyer_phone");
    $fromEmail = pv("buyer_email");

    $shippingTerms = pv("incoterms");
    $paymentTerms  = pv("payment_terms");
    $deliveryTerm  = pv("validity_period");

    $bankLabel = "BANK INFORMATION";
    $bankLine1 = "Supplier:";
    $bankValue1 = pv("supplier_company");
    $bankLine2 = "Ship To:";
    $bankValue2 = pv("ship_to_company");
    $bankLine3 = "Remarks:";
    $bankValue3 = pv("remarks_terms");

    $itemPart = pa("part_no");
    $itemBrand = pa("description");
    $itemQty = pa("qty");
    $itemPrice = pa("price");
    $itemDc = pa("dc");
    $itemLt = pa("delivery_date");

    $showPackage = false;
    $packageValue = "";
    $showShippingCost = false;
    $shippingCost = 0.0;
}

$barcodeDataUri = code39DataUri($docNo, 62);
$grandTotal = 0.0;

$rowsHtml = "";
$validRowCount = 0;

for ($i = 0; $i < count($itemQty); $i++) {
    $part = trim((string)($itemPart[$i] ?? ""));
    $brand = trim((string)($itemBrand[$i] ?? ""));
    $qty = is_numeric($itemQty[$i] ?? null) ? (float)$itemQty[$i] : 0.0;
    $price = is_numeric($itemPrice[$i] ?? null) ? (float)$itemPrice[$i] : 0.0;
    $dc = trim((string)($itemDc[$i] ?? ""));
    $lt = trim((string)($itemLt[$i] ?? ""));

    if ($qty <= 0) {
        continue;
    }

    $validRowCount++;
    $lineTotal = $qty * $price;
    $grandTotal += $lineTotal;

    $rowsHtml .= '
        <tr>
            <td class="center">' . $validRowCount . '</td>
            <td class="part">' . htmlspecialchars($part, ENT_QUOTES, "UTF-8") . '</td>
            <td>' . htmlspecialchars($brand, ENT_QUOTES, "UTF-8") . '</td>
            <td class="right">$ ' . number_format($price, 2) . '</td>
            <td class="center">' . rtrim(rtrim(number_format($qty, 2), '0'), '.') . '</td>
            <td class="money">$ ' . number_format($lineTotal, 2) . '</td>
            <td>' . htmlspecialchars($dc, ENT_QUOTES, "UTF-8") . '</td>
            <td>' . htmlspecialchars($lt, ENT_QUOTES, "UTF-8") . '</td>';

    if ($showPackage) {
        $rowsHtml .= '<td>' . htmlspecialchars($packageValue, ENT_QUOTES, "UTF-8") . '</td>';
    }

    if ($showShippingCost) {
        $rowsHtml .= '<td class="right">$ ' . number_format($shippingCost, 2) . '</td>';
    }

    $rowsHtml .= '</tr>';
}

if ($rowsHtml === "") {
    $rowsHtml = '<tr><td colspan="' . ($showPackage ? ($showShippingCost ? 10 : 9) : 8) . '" class="center muted">No items to preview.</td></tr>';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?></title>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        background: #ededed;
        font-family: Arial, Helvetica, sans-serif;
        color: #2d2d3a;
    }
    .page {
        width: 1100px;
        margin: 14px auto;
        background: #f7f7f7;
        border-radius: 8px;
        padding: 18px 28px 24px 28px;
        position: relative;
    }
    .top-red-line {
        height: 7px;
        background: #df0018;
        border-radius: 4px;
        margin-bottom: 22px;
    }
    .top-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        min-height: 150px;
    }
    .logo-block img {
        max-width: 220px;
        height: auto;
        display: block;
        margin-bottom: 16px;
    }
    .logo-block .addr {
        font-size: 15px;
        color: #5c5c6a;
        line-height: 1.45;
    }
    .title-block {
        text-align: right;
        color: #1e2035;
    }
    .title-block h1 {
        margin: 0 0 8px 0;
        font-size: 34px;
        font-weight: 700;
        font-family: Georgia, "Times New Roman", serif;
    }
    .title-block .contact-line {
        font-size: 14px;
        color: #5a5a67;
        line-height: 1.55;
    }
    .barcode-wrap {
        width: 430px;
        margin: 20px 0 0 auto;
        background: #f2f2f2;
        border: 1px solid #d8d8d8;
        border-radius: 6px;
        padding: 10px 14px 8px 14px;
        text-align: center;
    }
    .barcode-wrap img {
        width: 100%;
        max-height: 82px;
        object-fit: contain;
        display: block;
    }
    .barcode-caption {
        margin-top: 6px;
        color: #666;
        font-size: 12px;
        line-height: 1.2;
    }
    .meta-strip {
        margin-top: 28px;
        border-top: 2px solid #23243b;
        border-bottom: 1px solid #d6d6d6;
        padding: 14px 0;
        display: grid;
        grid-template-columns: 90px 1fr 90px 1fr;
        gap: 8px;
        align-items: center;
        font-size: 18px;
        color: #26263a;
    }
    .meta-strip .label {
        font-weight: 700;
    }
    .meta-strip .value {
        font-weight: 700;
    }
    .quote-boxes {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        margin-top: 22px;
        background: #f4ecec;
        border-left: 4px solid #df0018;
        border-radius: 10px;
        padding: 18px 22px;
    }
    .quote-card h3 {
        margin: 0 0 12px 0;
        font-size: 13px;
        letter-spacing: 2px;
        font-weight: 700;
        color: #df0018;
        border-bottom: 2px solid #df0018;
        padding-bottom: 8px;
    }
    .quote-card table {
        width: 100%;
        border-collapse: collapse;
    }
    .quote-card td {
        padding: 4px 0;
        vertical-align: top;
        font-size: 16px;
        color: #343447;
    }
    .quote-card td:first-child {
        width: 78px;
        font-weight: 700;
        color: #5b5b6d;
    }
    .lead-text {
        margin: 22px 0 16px 0;
        font-size: 18px;
        font-style: italic;
        color: #585867;
    }
    table.items {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6px;
    }
    table.items thead th {
        background: #1f1f36;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        padding: 12px 10px;
        text-transform: uppercase;
        text-align: left;
    }
    table.items td {
        padding: 14px 10px;
        border-bottom: 1px solid #d6d6d6;
        font-size: 16px;
        color: #232339;
        background: #fff;
    }
    table.items tbody tr:nth-child(even) td {
        background: #f3eded;
    }
    table.items .center { text-align: center; }
    table.items .right { text-align: right; }
    table.items .money {
        color: #df0018;
        font-weight: 700;
        text-align: right;
    }
    table.items .part {
        font-weight: 700;
        letter-spacing: 1px;
    }
    .grand-total-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }
    .grand-total-box {
        background: #df0018;
        color: #fff;
        border-radius: 10px;
        min-width: 300px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 26px;
        font-weight: 700;
    }
    .grand-total-box .label {
        font-size: 16px;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .grand-total-box .value {
        font-size: 24px;
        font-family: Georgia, "Times New Roman", serif;
    }
    .notes-area {
        margin-top: 24px;
        color: #4c4c5d;
        font-size: 16px;
        line-height: 1.7;
    }
    .terms-line {
        margin-top: 8px;
        font-size: 16px;
    }
    .terms-line strong {
        color: #232339;
    }
    .divider {
        border-top: 1px solid #d0d0d0;
        margin: 26px 0 20px 0;
    }
    .bottom-area {
        display: grid;
        grid-template-columns: 1fr 160px;
        gap: 20px;
        align-items: center;
    }
    .bank-box {
        border: 1px solid #d1d1d1;
        border-radius: 8px;
        background: #fafafa;
        padding: 18px 22px;
    }
    .bank-box h4 {
        margin: 0 0 12px 0;
        font-size: 18px;
        color: #55556a;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    .bank-row {
        font-size: 16px;
        margin: 6px 0;
    }
    .bank-row strong {
        display: inline-block;
        width: 170px;
        color: #3c3c4d;
    }
    .bank-row .accent {
        color: #df0018;
    }
    .seal {
        width: 140px;
        height: 140px;
        border: 4px solid #df0018;
        border-radius: 50%;
        color: #df0018;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 700;
        line-height: 1.35;
        font-size: 14px;
        white-space: pre-line;
        margin-left: auto;
    }
    .footer-line {
        border-top: 1px solid #d0d0d0;
        margin-top: 24px;
        padding-top: 16px;
        display: flex;
        gap: 36px;
        flex-wrap: wrap;
        font-size: 16px;
        color: #404050;
    }
    .footer-line strong {
        color: #232339;
    }
    .footer-line .accent {
        color: #df0018;
    }
    .print-controls {
        width: 1100px;
        margin: 10px auto 0;
        text-align: right;
    }
    .print-controls button {
        background: #232339;
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 6px;
        cursor: pointer;
    }
    .muted {
        color: #8a8a96;
    }
    @page {
        size: A4 portrait;
        margin: 8mm;
    }
    @media print {
        body { background: #fff; }
        .print-controls { display: none; }
        .page {
            width: auto;
            margin: 0;
            padding: 0;
            border-radius: 0;
        }
    }
</style>
</head>
<body>

<div class="print-controls">
    <button onclick="window.print()">Print</button>
</div>

<div class="page">
    <div class="top-red-line"></div>

    <div class="top-header">
        <div class="logo-block">
            <img src="<?= htmlspecialchars($logoWeb, ENT_QUOTES, 'UTF-8') ?>" alt="Kyazz">
            <div class="addr">
                <div><?= htmlspecialchars($companyAddress, ENT_QUOTES, 'UTF-8') ?></div>
                <div><?= htmlspecialchars($companyKvK, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>

        <div class="title-block">
            <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="contact-line">
                <?= htmlspecialchars($companyEmail, ENT_QUOTES, 'UTF-8') ?>
                &nbsp;|&nbsp;
                <?= htmlspecialchars($companyPhone, ENT_QUOTES, 'UTF-8') ?><br>
                <?= htmlspecialchars($companyWeb, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="barcode-wrap">
                <img src="<?= htmlspecialchars($barcodeDataUri, ENT_QUOTES, 'UTF-8') ?>" alt="Barcode">
                <div class="barcode-caption">
                    <?= htmlspecialchars($docNo, ENT_QUOTES, 'UTF-8') ?><br>
                    <?= $documentType === "invoice" ? 'INVOICE REFERENCE' : 'PURCHASE ORDER REFERENCE' ?>
                </div>
            </div>
        </div>
    </div>

    <div class="meta-strip">
        <div class="label">Date:</div>
        <div class="value"><?= htmlspecialchars($docDate, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="label"><?= $documentType === "invoice" ? 'Invoice:' : 'Order:' ?></div>
        <div class="value"><?= htmlspecialchars($docNo, ENT_QUOTES, 'UTF-8') ?></div>
    </div>

    <div class="quote-boxes">
        <div class="quote-card">
            <h3><?= htmlspecialchars($leftBlockTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <table>
                <tr><td>Company:</td><td><?= htmlspecialchars($toCompany !== "" ? $toCompany : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Attn:</td><td><?= htmlspecialchars($toAttn !== "" ? $toAttn : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Tel:</td><td><?= htmlspecialchars($toTel !== "" ? $toTel : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Email:</td><td><?= htmlspecialchars($toEmail !== "" ? $toEmail : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
            </table>
        </div>

        <div class="quote-card">
            <h3><?= htmlspecialchars($rightBlockTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            <table>
                <tr><td>Company:</td><td><?= htmlspecialchars($fromCompany !== "" ? $fromCompany : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Sales:</td><td><?= htmlspecialchars($fromSales !== "" ? $fromSales : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Phone:</td><td><?= htmlspecialchars($fromPhone !== "" ? $fromPhone : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
                <tr><td>Email:</td><td><?= htmlspecialchars($fromEmail !== "" ? $fromEmail : "N/A", ENT_QUOTES, 'UTF-8') ?></td></tr>
            </table>
        </div>
    </div>

    <div class="lead-text">
        In order to keep long term business with your great company, we are pleased to quote the part:
    </div>

    <table class="items">
        <thead>
            <tr>
                <th style="width:60px;">ITEM</th>
                <th>PART NO</th>
                <th>BRAND</th>
                <th style="width:95px;">UNIT</th>
                <th style="width:70px;">QTY</th>
                <th style="width:110px;">TOTAL</th>
                <th style="width:80px;">DC</th>
                <th style="width:170px;">LT</th>
                <?php if ($showPackage): ?><th style="width:110px;">PACKAGE</th><?php endif; ?>
                <?php if ($showShippingCost): ?><th style="width:130px;">SHIPPING COST</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?= $rowsHtml ?>
        </tbody>
    </table>

    <div class="grand-total-wrap">
        <div class="grand-total-box">
            <div class="label">GRAND TOTAL</div>
            <div class="value">$ <?= number_format($grandTotal, 2) ?></div>
        </div>
    </div>

    <div class="notes-area">
        <div>All the above listed item(s) are in original package and unused.</div>

        <div class="terms-line">
            <strong>Shipping Terms:</strong> <?= htmlspecialchars($shippingTerms !== "" ? $shippingTerms : "N/A", ENT_QUOTES, 'UTF-8') ?>
            &nbsp;&nbsp;&nbsp;
            <strong>Payment Terms:</strong> <?= htmlspecialchars($paymentTerms !== "" ? $paymentTerms : "N/A", ENT_QUOTES, 'UTF-8') ?>
            <?php if ($deliveryTerm !== ""): ?>
                &nbsp;&nbsp;&nbsp;
                <strong><?= $documentType === "invoice" ? 'Delivery Terms:' : 'Validity:' ?></strong> <?= htmlspecialchars($deliveryTerm, ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </div>

        <div style="margin-top:18px; font-style:italic;">
            Please feel free to contact us if you have any question.
        </div>
        <div style="font-style:italic;">Best Regards.</div>
    </div>

    <div class="divider"></div>

    <div class="bottom-area">
        <div class="bank-box">
            <h4><?= htmlspecialchars($bankLabel, ENT_QUOTES, 'UTF-8') ?></h4>
            <div class="bank-row"><strong><?= htmlspecialchars($bankLine1, ENT_QUOTES, 'UTF-8') ?></strong> <span class="accent"><?= htmlspecialchars($bankValue1 !== "" ? $bankValue1 : "N/A", ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="bank-row"><strong><?= htmlspecialchars($bankLine2, ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($bankValue2 !== "" ? $bankValue2 : "N/A", ENT_QUOTES, 'UTF-8') ?></div>
            <div class="bank-row"><strong><?= htmlspecialchars($bankLine3, ENT_QUOTES, 'UTF-8') ?></strong> <?= htmlspecialchars($bankValue3 !== "" ? $bankValue3 : "N/A", ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="seal"><?= htmlspecialchars($sealText, ENT_QUOTES, 'UTF-8') ?></div>
    </div>

    <div class="footer-line">
        <div><strong>Tel:</strong> <?= htmlspecialchars($companyPhone, ENT_QUOTES, 'UTF-8') ?></div>
        <div><strong>Email:</strong> <span class="accent"><?= htmlspecialchars($companyEmail, ENT_QUOTES, 'UTF-8') ?></span></div>
        <div><strong>Web:</strong> <span class="accent"><?= htmlspecialchars($companyWeb, ENT_QUOTES, 'UTF-8') ?></span></div>
    </div>
</div>
</body>
</html>