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

function val(string $key, string $default = ""): string
{
    return htmlspecialchars((string)($_POST[$key] ?? $default), ENT_QUOTES, "UTF-8");
}

function arrVal(string $key): array
{
    $v = $_POST[$key] ?? [];
    return is_array($v) ? $v : [];
}

$docToken = uuidV4();
$qrUrl = qrImageUrlForDocument($documentType, $docToken);

if ($documentType === "invoice") {
    $docNo = val("invoice_number", "AUTO-GENERATED");
    $docDate = val("invoice_date", date("Y-m-d"));
    $leftTitle = "Bill To";
    $partyName = val("customer_attn");
    $partyEmail = val("customer_email");
    $partyTel = val("customer_tel");

    $rowsPartNo = arrVal("part_no");
    $rowsBrand = arrVal("brand");
    $rowsQty = arrVal("qty");
    $rowsPrice = arrVal("price");
    $rowsDc = arrVal("dc");
    $rowsLt = arrVal("lt");

    $title = "INVOICE";
} else {
    $docNo = val("po_number", "AUTO-GENERATED");
    $docDate = val("order_date", date("Y-m-d"));
    $leftTitle = "Supplier";
    $partyName = val("supplier_company");
    $partyEmail = val("supplier_email");
    $partyTel = val("supplier_tel");

    $rowsPartNo = arrVal("part_no");
    $rowsBrand = arrVal("description");
    $rowsQty = arrVal("qty");
    $rowsPrice = arrVal("price");
    $rowsDc = arrVal("dc");
    $rowsLt = arrVal("delivery_date");

    $title = "PURCHASE ORDER";
}

$grandTotal = 0.0;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $title ?></title>
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #000;
        margin: 0;
        background: #fff;
    }
    .page {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto;
        padding: 10mm;
        box-sizing: border-box;
    }
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 14px;
    }
    .brand h1 {
        margin: 0 0 4px 0;
        font-size: 28px;
        letter-spacing: 1px;
    }
    .brand p, .meta p, .box p {
        margin: 3px 0;
    }
    .meta {
        text-align: right;
        min-width: 260px;
    }
    .qr-box {
        text-align: right;
        margin-top: 8px;
    }
    .qr-box img {
        width: 110px;
        height: 110px;
        border: 1px solid #ddd;
        padding: 4px;
        background: #fff;
    }
    .row {
        display: flex;
        gap: 14px;
        margin-bottom: 14px;
    }
    .col {
        flex: 1;
    }
    .box {
        border: 1px solid #000;
        padding: 10px;
        min-height: 90px;
    }
    .box h4 {
        margin: 0 0 8px 0;
        font-size: 14px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #000;
        padding: 7px;
        vertical-align: top;
    }
    th {
        background: #f2f2f2;
        text-align: left;
    }
    .text-end {
        text-align: right;
    }
    .totals {
        width: 260px;
        margin-left: auto;
        margin-top: 10px;
    }
    .print-hide {
        margin: 10px 0;
    }
    @page {
        size: A4;
        margin: 10mm;
    }
    @media print {
        .print-hide { display: none; }
        .page { margin: 0; padding: 0; width: auto; min-height: auto; }
    }
</style>
</head>
<body>
<div class="page">
    <div class="print-hide">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="topbar">
        <div class="brand">
            <h1><?= $title ?></h1>
            <p><strong>Kyazz Electronics Network B.V.</strong></p>
            <p>Tel: +31208004850</p>
            <p>Email: office@kyazz.com</p>
            <p>Web: www.kyazz.nl</p>
        </div>

        <div class="meta">
            <p><strong>No:</strong> <?= $docNo ?></p>
            <p><strong>Date:</strong> <?= $docDate ?></p>
            <p><strong>Token:</strong> <?= e($docToken) ?></p>

            <div class="qr-box">
                <img src="<?= e($qrUrl) ?>" alt="QR Code">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="box">
                <h4><?= $leftTitle ?></h4>
                <p><strong>Name:</strong> <?= $partyName !== "" ? $partyName : "N/A" ?></p>
                <p><strong>Email:</strong> <?= $partyEmail !== "" ? $partyEmail : "N/A" ?></p>
                <p><strong>Tel:</strong> <?= $partyTel !== "" ? $partyTel : "N/A" ?></p>
            </div>
        </div>

        <div class="col">
            <div class="box">
                <h4>Document Access</h4>
                <p>Scan the QR code to open this exact <?= $documentType === "invoice" ? "invoice" : "purchase order" ?> in the dashboard.</p>
                <p><strong>Type:</strong> <?= e($documentType) ?></p>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:50px;">#</th>
                <th>Part No</th>
                <th>Description / Brand</th>
                <th style="width:80px;">Qty</th>
                <th style="width:110px;">Unit Price</th>
                <th style="width:110px;">Line Total</th>
                <th style="width:90px;">DC</th>
                <th style="width:110px;"><?= $documentType === "invoice" ? "LT" : "Delivery" ?></th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < count($rowsQty); $i++): ?>
                <?php
                    $qty = (float)($rowsQty[$i] ?? 0);
                    $price = (float)($rowsPrice[$i] ?? 0);
                    $line = $qty * $price;
                    if ($qty <= 0) {
                        continue;
                    }
                    $grandTotal += $line;
                ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e((string)($rowsPartNo[$i] ?? "")) ?></td>
                    <td><?= e((string)($rowsBrand[$i] ?? "")) ?></td>
                    <td class="text-end"><?= number_format($qty, 2) ?></td>
                    <td class="text-end">$<?= number_format($price, 2) ?></td>
                    <td class="text-end">$<?= number_format($line, 2) ?></td>
                    <td><?= e((string)($rowsDc[$i] ?? "")) ?></td>
                    <td><?= e((string)($rowsLt[$i] ?? "")) ?></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td><strong>Grand Total</strong></td>
            <td class="text-end"><strong>$<?= number_format($grandTotal, 2) ?></strong></td>
        </tr>
    </table>
</div>

<script>
window.onload = function () {
    // Keep open for preview first. Uncomment next line if you want auto-print.
    // window.print();
};
</script>
</body>
</html>
