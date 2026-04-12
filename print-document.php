<?php
declare(strict_types=1);
require_once __DIR__ . "/includes/auth.php";
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

function val(string $key, $default = '') {
    return htmlspecialchars($_POST[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}

function arr(string $key): array {
    return is_array($_POST[$key] ?? null) ? $_POST[$key] : [];
}

$invoiceNumber   = val('invoice_number');
$invoiceDate     = val('invoice_date');
$shippingTerms   = val('shipping_terms');
$paymentTerm     = val('payment_term');
$deliveryTerm    = val('delivery_term');

$customerAttn    = val('customer_attn');
$customerTel     = val('customer_tel');
$customerEmail   = val('customer_email');

$companyName     = val('company_name');
$salesPerson     = val('sales_person');
$salesPhone      = val('sales_phone');
$salesEmail      = val('sales_email');

$bankBeneficiary = val('bank_beneficiary');
$bankName        = val('bank_name');
$bankAddress     = val('bank_address');
$accountNo       = val('account_no');
$swiftCode       = val('swift_code');

$contactTel      = val('contact_tel');
$contactEmail    = val('contact_email');
$contactWeb      = val('contact_web');

$itemNos = arr('item_no');
$partNos = arr('part_no');
$brands  = arr('brand');
$prices  = arr('price');
$qtys    = arr('qty');
$dcs     = arr('dc');
$lts     = arr('lt');

$grandTotal = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice Print</title>
<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 13px;
        color: #000;
        margin: 0;
        padding: 0;
        background: #fff;
    }

    .page {
        width: 210mm;
        min-height: 297mm;
        margin: 0 auto;
        padding: 12mm;
        box-sizing: border-box;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .title {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .section {
        margin-bottom: 16px;
    }

    .row {
        display: flex;
        gap: 20px;
    }

    .col-6 {
        width: 50%;
    }

    .box {
        border: 1px solid #000;
        padding: 10px;
        min-height: 110px;
    }

    .label {
        font-weight: bold;
        margin-bottom: 6px;
        display: block;
    }

    .meta p,
    .box p {
        margin: 4px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        border: 1px solid #000;
        padding: 7px;
        text-align: left;
        vertical-align: top;
    }

    th {
        background: #f2f2f2;
    }

    .text-end {
        text-align: right;
    }

    .total-box {
        margin-top: 12px;
        width: 260px;
        margin-left: auto;
    }

    .total-box td {
        font-weight: bold;
    }

    .print-hide {
        margin: 15px 0;
    }

    @page {
        size: A4;
        margin: 10mm;
    }

    @media print {
        .print-hide {
            display: none;
        }

        body {
            margin: 0;
        }

        .page {
            width: auto;
            min-height: auto;
            margin: 0;
            padding: 0;
        }
    }
</style>
</head>
<body>

<div class="page">
    <div class="print-hide">
        <button onclick="window.print()">Print</button>
    </div>

    <div class="header">
        <div>
            <div class="title">INVOICE</div>
            <p><strong>Kyazz Electronics Network B.V.</strong></p>
            <p>Tel: <?= $contactTel ?></p>
            <p>Email: <?= $contactEmail ?></p>
            <p>Web: <?= $contactWeb ?></p>
        </div>

        <div class="meta text-end">
            <p><strong>Invoice No:</strong> <?= $invoiceNumber ?></p>
            <p><strong>Date:</strong> <?= $invoiceDate ?></p>
            <p><strong>Shipping Terms:</strong> <?= $shippingTerms ?></p>
            <p><strong>Payment Term:</strong> <?= $paymentTerm ?></p>
            <p><strong>Delivery Term:</strong> <?= $deliveryTerm ?></p>
        </div>
    </div>

    <div class="section row">
        <div class="col-6">
            <div class="box">
                <span class="label">Billed To</span>
                <p><strong>Attn:</strong> <?= $customerAttn ?></p>
                <p><strong>Tel:</strong> <?= $customerTel ?></p>
                <p><strong>Email:</strong> <?= $customerEmail ?></p>
            </div>
        </div>
        <div class="col-6">
            <div class="box">
                <span class="label">From</span>
                <p><strong>Company:</strong> <?= $companyName ?></p>
                <p><strong>Sales:</strong> <?= $salesPerson ?></p>
                <p><strong>Phone:</strong> <?= $salesPhone ?></p>
                <p><strong>Email:</strong> <?= $salesEmail ?></p>
            </div>
        </div>
    </div>

    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>PART NO</th>
                    <th>BRAND</th>
                    <th>Unit Price $</th>
                    <th>QTY</th>
                    <th>Total Cost</th>
                    <th>DC</th>
                    <th>LT</th>
                </tr>
            </thead>
            <tbody>
                <?php for ($i = 0; $i < count($partNos); $i++): 
                    $price = (float)($prices[$i] ?? 0);
                    $qty   = (float)($qtys[$i] ?? 0);
                    $lineTotal = $price * $qty;
                    $grandTotal += $lineTotal;
                ?>
                <tr>
                    <td><?= htmlspecialchars((string)($itemNos[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)($partNos[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)($brands[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-end"><?= number_format($price, 2) ?></td>
                    <td class="text-end"><?= number_format($qty, 0) ?></td>
                    <td class="text-end"><?= number_format($lineTotal, 2) ?></td>
                    <td><?= htmlspecialchars((string)($dcs[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string)($lts[$i] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <table class="total-box">
            <tr>
                <td>Grand Total</td>
                <td class="text-end">$<?= number_format($grandTotal, 2) ?></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="box">
            <span class="label">Bank Information</span>
            <p><strong>Beneficiary Name:</strong> <?= $bankBeneficiary ?></p>
            <p><strong>Bank:</strong> <?= $bankName ?></p>
            <p><strong>Bank Address:</strong> <?= $bankAddress ?></p>
            <p><strong>Account No:</strong> <?= $accountNo ?></p>
            <p><strong>Swift Code / BIC:</strong> <?= $swiftCode ?></p>
        </div>
    </div>
</div>

<script>
window.onload = function () {
    window.print();
};
</script>

</body>
</html>