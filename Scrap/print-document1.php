<?php
declare(strict_types=1);
require_once __DIR__ . "/includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/");
}

verifyCsrfToken(requestString("_csrf"));

define('DEFAULT_COMPANY_NAME', 'Kyazz Electronics Network B.V.');
define('DEFAULT_COMPANY_ADDRESS', 'Siriusdreef 17-27, 2132WT, Hoofddorp, Netherlands');
define('DEFAULT_COMPANY_INFO', 'KVK: 98742159');

define('DEFAULT_COMPANY_CONTACT', '+31208004850');
define('DEFAULT_COMPANY_EMAIL', 'office@kyazz.com');
define('DEFAULT_COMPANY_WEB', 'www.kyazz.nl');

$documentType = requestString('document_type', 'invoice');
if ($documentType !== 'purchase_order') {
    $documentType = 'invoice';
}

function formatMoney(float $value): string
{
    return '$' . number_format($value, 2);
}

function sanitizeText(string $value): string
{
    return e(trim($value));
}

function buildRows(array $keys, array $data): array
{
    $counts = array_map('count', $data);
    $rowCount = $counts ? min($counts) : 0;
    $rows = [];

    for ($i = 0; $i < $rowCount; $i++) {
        $row = [];
        foreach ($keys as $key) {
            $row[$key] = sanitizeText((string)($data[$key][$i] ?? ''));
        }
        $rows[] = $row;
    }

    return $rows;
}

$items = [];
$totalAmount = 0.0;

if ($documentType === 'invoice') {
    $invoiceNumber = sanitizeText(requestString('invoice_number', ''));
    $invoiceDate = requestDate('invoice_date', date('Y-m-d')) ?? date('Y-m-d');
    $shippingTerms = sanitizeText(requestString('shipping_terms', ''));
    $paymentTerm = sanitizeText(requestString('payment_term', ''));
    $deliveryTerm = sanitizeText(requestString('delivery_term', ''));
    $customerId = requestInt('customer_id', 0, 0);
    $customerAttn = sanitizeText(requestString('customer_attn', ''));
    $customerTel = sanitizeText(requestString('customer_tel', ''));
    $customerEmail = sanitizeText(requestString('customer_email', ''));
    $companyName = sanitizeText(requestString('company_name', DEFAULT_COMPANY_NAME));
    $salesPerson = sanitizeText(requestString('sales_person', ''));
    $salesPhone = sanitizeText(requestString('sales_phone', ''));
    $salesEmail = sanitizeText(requestString('sales_email', ''));
    $bankBeneficiary = sanitizeText(requestString('bank_beneficiary', 'Kyazz Electronics Network B. V.'));
    $bankName = sanitizeText(requestString('bank_name', 'ING Bank'));
    $bankAddress = sanitizeText(requestString('bank_address', 'Houtplein 9, 2012 DD Haarlem, Netherlands'));
    $accountNo = sanitizeText(requestString('account_no', 'NL88 INGB 0116 8810 11'));
    $swiftCode = sanitizeText(requestString('swift_code', 'INGBNL2A'));
    $contactTel = sanitizeText(requestString('contact_tel', DEFAULT_COMPANY_CONTACT));
    $contactEmail = sanitizeText(requestString('contact_email', DEFAULT_COMPANY_EMAIL));
    $contactWeb = sanitizeText(requestString('contact_web', DEFAULT_COMPANY_WEB));

    if ($customerId > 0) {
        $stmt = $pdo->prepare('SELECT name FROM customers WHERE id = :id');
        $stmt->execute([':id' => $customerId]);
        $customerRow = $stmt->fetch();
        if ($customerRow) {
            $customerName = sanitizeText((string)$customerRow['name']);
        } else {
            $customerName = 'Customer';
        }
    } else {
        $customerName = 'Customer';
    }

    $itemKeys = ['item_no', 'part_no', 'brand', 'price', 'qty', 'dc', 'lt'];
    $rowsData = [
        'item_no' => requestArray('item_no'),
        'part_no' => requestArray('part_no'),
        'brand' => requestArray('brand'),
        'price' => requestArray('price'),
        'qty' => requestArray('qty'),
        'dc' => requestArray('dc'),
        'lt' => requestArray('lt'),
    ];
    $items = buildRows($itemKeys, $rowsData);

    foreach ($items as &$item) {
        $qty = is_numeric($item['qty']) ? (float)$item['qty'] : 0.0;
        $price = is_numeric($item['price']) ? (float)$item['price'] : 0.0;
        $item['qty'] = $qty > 0 ? (string)number_format($qty, 0) : '0';
        $item['price'] = formatMoney($price);
        $item['line_total'] = formatMoney($qty * $price);
        $item['right_qty'] = number_format($qty, 0, '.', ',');
        $totalAmount += $qty * $price;
    }
    unset($item);
} else {
    $poNumber = sanitizeText(requestString('po_number', ''));
    $orderDate = requestDate('order_date', date('Y-m-d')) ?? date('Y-m-d');
    $paymentTerms = sanitizeText(requestString('payment_terms', ''));
    $currency = sanitizeText(requestString('currency', 'USD')) ?: 'USD';
    $incoterms = sanitizeText(requestString('incoterms', ''));
    $validityPeriod = sanitizeText(requestString('validity_period', ''));
    $buyerName = sanitizeText(requestString('buyer_name', ''));
    $buyerEmail = sanitizeText(requestString('buyer_email', ''));
    $buyerPhone = sanitizeText(requestString('buyer_phone', ''));
    $supplierCompany = sanitizeText(requestString('supplier_company', ''));
    $supplierAddress = sanitizeText(requestString('supplier_address', ''));
    $supplierTel = sanitizeText(requestString('supplier_tel', ''));
    $supplierFax = sanitizeText(requestString('supplier_fax', ''));
    $supplierEmail = sanitizeText(requestString('supplier_email', ''));
    $supplierAttn = sanitizeText(requestString('supplier_attn', ''));
    $shipToCompany = sanitizeText(requestString('ship_to_company', ''));
    $shipToContact = sanitizeText(requestString('ship_to_contact', ''));
    $shipToAddress = sanitizeText(requestString('ship_to_address', ''));
    $shipToTel = sanitizeText(requestString('ship_to_tel', ''));
    $remarksTerms = sanitizeText(requestString('remarks_terms', ''));

    $itemKeys = ['item_no', 'part_no', 'description', 'qty', 'unit', 'dc', 'price', 'delivery_date'];
    $rowsData = [
        'item_no' => requestArray('item_no'),
        'part_no' => requestArray('part_no'),
        'description' => requestArray('description'),
        'qty' => requestArray('qty'),
        'unit' => requestArray('unit'),
        'dc' => requestArray('dc'),
        'price' => requestArray('price'),
        'delivery_date' => requestArray('delivery_date'),
    ];
    $items = buildRows($itemKeys, $rowsData);

    foreach ($items as &$item) {
        $qty = is_numeric($item['qty']) ? (float)$item['qty'] : 0.0;
        $price = is_numeric($item['price']) ? (float)$item['price'] : 0.0;
        $item['qty'] = $qty > 0 ? (string)number_format($qty, 0) : '0';
        $item['price'] = $currency . ' ' . number_format($price, 2);
        $item['line_total'] = $currency . ' ' . number_format($qty * $price, 2);
        $item['right_qty'] = number_format($qty, 0, '.', ',');
        $totalAmount += $qty * $price;
    }
    unset($item);
}

if (empty($items)) {
    $items[] = array_fill_keys($documentType === 'invoice' ? ['item_no', 'part_no', 'brand', 'price', 'qty', 'dc', 'lt', 'line_total', 'right_qty'] : ['item_no', 'part_no', 'description', 'qty', 'unit', 'dc', 'price', 'delivery_date', 'line_total', 'right_qty'], '');
}

$grandTotalDisplay = $documentType === 'invoice'
    ? formatMoney($totalAmount)
    : sanitizeText($currency) . ' ' . number_format($totalAmount, 2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $documentType === 'invoice' ? 'Invoice Print' : 'Purchase Order Print' ?></title>
    <link rel="stylesheet" href="css/invoice-print.css">
</head>
<body class="print-page">
    <div class="invoice-wrapper">
        <div class="header-row">
            <div class="company-box">
                <h3><?= DEFAULT_COMPANY_NAME ?></h3>
                <ul class="company-details">
                    <li><?= DEFAULT_COMPANY_ADDRESS ?></li>
                    <li><?= DEFAULT_COMPANY_INFO ?></li>
                    <li>Tel: <?= DEFAULT_COMPANY_CONTACT ?></li>
                    <li>Email: <?= DEFAULT_COMPANY_EMAIL ?></li>
                    <li>Web: <?= DEFAULT_COMPANY_WEB ?></li>
                </ul>
            </div>
            <div class="document-meta">
                <p class="document-title"><?= $documentType === 'invoice' ? 'Invoice' : 'Purchase Order' ?></p>
                <p class="label">Document No</p>
                <p class="value"><?= $documentType === 'invoice' ? sanitizeText($invoiceNumber) : sanitizeText($poNumber) ?></p>
            </div>
        </div>

        <?php if ($documentType === 'invoice'): ?>
            <div class="bill-row">
                <div class="bill-box">
                    <p class="bill-title">Bill To</p>
                    <ul class="bill-details">
                        <li><strong><?= $customerName ?></strong></li>
                        <li>Attn: <?= $customerAttn ?: '-' ?></li>
                        <li>Tel: <?= $customerTel ?: '-' ?></li>
                        <li>Email: <?= $customerEmail ?: '-' ?></li>
                    </ul>
                </div>
                <div class="bill-box">
                    <p class="bill-title">Invoice Details</p>
                    <ul class="order-details">
                        <li><strong>Date:</strong> <?= sanitizeText($invoiceDate) ?></li>
                        <li><strong>Shipping Terms:</strong> <?= $shippingTerms ?: '-' ?></li>
                        <li><strong>Payment Term:</strong> <?= $paymentTerm ?: '-' ?></li>
                        <li><strong>Delivery Term:</strong> <?= $deliveryTerm ?: '-' ?></li>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <div class="bill-row">
                <div class="bill-box">
                    <p class="bill-title">Buyer Information</p>
                    <ul class="bill-details">
                        <li><strong><?= $buyerName ?: '-' ?></strong></li>
                        <li>Email: <?= $buyerEmail ?: '-' ?></li>
                        <li>Tel: <?= $buyerPhone ?: '-' ?></li>
                    </ul>
                </div>
                <div class="bill-box">
                    <p class="bill-title">Supplier Information</p>
                    <ul class="order-details">
                        <li><strong><?= $supplierCompany ?: '-' ?></strong></li>
                        <li>Attn: <?= $supplierAttn ?: '-' ?></li>
                        <li>Email: <?= $supplierEmail ?: '-' ?></li>
                        <li>Tel: <?= $supplierTel ?: '-' ?></li>
                    </ul>
                </div>
            </div>
            <div class="bill-row">
                <div class="bill-box">
                    <p class="bill-title">Order Info</p>
                    <ul class="order-details">
                        <li><strong>Order Date:</strong> <?= sanitizeText($orderDate) ?></li>
                        <li><strong>Payment Terms:</strong> <?= $paymentTerms ?: '-' ?></li>
                        <li><strong>Currency:</strong> <?= sanitizeText($currency) ?></li>
                    </ul>
                </div>
                <div class="bill-box">
                    <p class="bill-title">Shipping / Validity</p>
                    <ul class="order-details">
                        <li><strong>Incoterms:</strong> <?= $incoterms ?: '-' ?></li>
                        <li><strong>Validity:</strong> <?= $validityPeriod ?: '-' ?></li>
                        <li><strong>Ship To:</strong> <?= $shipToCompany ?: '-' ?></li>
                        <li><strong>Contact:</strong> <?= $shipToContact ?: '-' ?></li>
                        <li><strong>Address:</strong> <?= $shipToAddress ?: '-' ?></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Part No.</th>
                    <th><?= $documentType === 'invoice' ? 'Brand' : 'Description / Brand' ?></th>
                    <th class="text-right">Qty</th>
                    <th class="text-right"><?= $documentType === 'invoice' ? 'Unit Price' : 'Unit Price' ?></th>
                    <th class="text-right">Total</th>
                    <th>DC</th>
                    <?php if ($documentType === 'invoice'): ?>
                        <th>LT</th>
                    <?php else: ?>
                        <th>Delivery Date</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item['item_no'] ?: '-' ?></td>
                        <td><?= $item['part_no'] ?: '-' ?></td>
                        <td><?= $documentType === 'invoice' ? ($item['brand'] ?: '-') : ($item['description'] ?: '-') ?></td>
                        <td class="text-right"><?= $item['right_qty'] ?: '-' ?></td>
                        <td class="text-right"><?= $documentType === 'invoice' ? $item['price'] : ($item['price'] ?: '-') ?></td>
                        <td class="text-right"><?= $item['line_total'] ?: '-' ?></td>
                        <td><?= $item['dc'] ?: '-' ?></td>
                        <td><?= $documentType === 'invoice' ? ($item['lt'] ?: '-') : ($item['delivery_date'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="summary-row">
            <div class="summary-box">
                <table>
                    <tbody>
                        <tr>
                            <td class="label">Grand Total</td>
                            <td class="value"><?= $grandTotalDisplay ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($documentType === 'invoice'): ?>
            <div class="section-box">
                <p class="section-title">Bank Information</p>
                <div><strong>Beneficiary Name:</strong> <?= $bankBeneficiary ?: '-' ?></div>
                <div><strong>Bank:</strong> <?= $bankName ?: '-' ?></div>
                <div><strong>Bank Address:</strong> <?= $bankAddress ?: '-' ?></div>
                <div><strong>Account No:</strong> <?= $accountNo ?: '-' ?></div>
                <div><strong>Swift Code/BIC:</strong> <?= $swiftCode ?: '-' ?></div>
            </div>
        <?php else: ?>
            <div class="section-box">
                <p class="section-title">Remarks & Terms</p>
                <div><?= $remarksTerms ?: '-' ?></div>
            </div>
        <?php endif; ?>

        <div class="footer-row">
            <div class="footer-box">
                <h3>Contact</h3>
                <p>Tel: <?= DEFAULT_COMPANY_CONTACT ?></p>
                <p>Email: <?= DEFAULT_COMPANY_EMAIL ?></p>
                <p>Web: <?= DEFAULT_COMPANY_WEB ?></p>
            </div>
            <div class="footer-box">
                <h3>Status</h3>
                <p><?= $documentType === 'invoice' ? 'Invoice prepared and ready for print.' : 'Purchase Order prepared and ready for print.' ?></p>
            </div>
        </div>

        <div class="footer-bottom">Generated by Kyazz system. Please verify required documentation before sending.</div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
