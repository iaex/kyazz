<?php
declare(strict_types=1);
require_once __DIR__ . "/includes/auth.php";
requireAuth();

$customers = $pdo->query("SELECT id, name FROM customers ORDER BY name ASC")->fetchAll();
$products = [];
try {
    $products = $pdo->query("SELECT id, sku, name, stock_qty FROM products ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $products = [];
}

$productOptionsHtml = '<option value="">Select product (optional)</option>';
foreach ($products as $p) {
    $productOptionsHtml .= '<option value="' . (int)$p["id"] . '">' . e($p["sku"] . ' - ' . $p["name"] . ' (Stock: ' . $p["stock_qty"] . ')') . '</option>';
}
?>
<?php include "include/head.php" ?>
<?php 
$nextInvoiceNumber = function_exists('kyazzDocNumber')
    ? kyazzDocNumber($pdo, currentUser(), 'invoice')
    : '';
?>
<?php include "include/header.php" ?>
<?php include "include/sidebar.php" ?>
<section role="main" class="content-body">
    <header class="page-header">
        <h2>Invoice</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>
                <li><span>Documents</span></li>
                <li><span>Invoice</span></li>
            </ol>
            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12 mb-3">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-0">Create Invoice</h4>
                            <p class="text-muted">Create professional proforma invoices with complete bank and customer details.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/modules/invoices/list.php" class="btn btn-outline-info">View All Invoices</a>
                            <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </div>

                    <form method="POST" action="<?= BASE_URL ?>/modules/invoices/store.php" id="invoiceForm">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

                        <div class="row gy-4">
                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Invoice Header</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Invoice No</label>
                                                <input
                                                    type="text"
                                                    name="invoice_number"
                                                    class="form-control"
                                                    value="<?= e($nextInvoiceNumber) ?>"
                                                    readonly
                                                >
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="invoice_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Shipping Terms</label>
                                                <input type="text" name="shipping_terms" class="form-control" placeholder="e.g. EXW HongKong">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Payment Term</label>
                                                <input type="text" name="payment_term" class="form-control" placeholder="e.g. 100% TT ADV">
                                            </div>
                                            <!-- <div class="col-md-3">
                                                <label class="form-label">Delivery Term</label>
                                                <input type="text" name="delivery_term" class="form-control" placeholder="e.g. GIF">
                                            </div> -->
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Billed To</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Customer</label>
                                            <input type="text" name="customer_id" class="form-control" placeholder="Enter Customer ID">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Attn</label>
                                            <input type="text" name="customer_attn" class="form-control" placeholder="e.g. Mr Alex">
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Tel</label>
                                                <input type="text" name="customer_tel" class="form-control" placeholder="Customer telephone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="customer_email" class="form-control" placeholder="Customer email">
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">From</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Company</label>
                                            <input type="text" name="company_name" class="form-control" value="Kyazz Electronics Network B.V." readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Sales</label>
                                            <input type="text" name="sales_person" class="form-control" placeholder="e.g. Musaddiq Ibrahim">
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Phone</label>
                                                <input type="text" name="sales_phone" class="form-control" placeholder="e.g. +31208004850 EXT: 105">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="sales_email" class="form-control" placeholder="e.g. musaddiq@kyazz.com">
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4 class="card-title mb-0">Invoice Items</h4>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="addRow('invoiceItemsTable')">Add Item</button>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="invoiceItemsTable" data-total-id="invoiceTotal">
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
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><input name="item_no[]" type="number" min="1" value="1" class="form-control" readonly></td>
                                                        <td><input name="part_no[]" class="form-control" placeholder="Part number"></td>
                                                        <td><input name="brand[]" class="form-control" placeholder="Brand"></td>
                                                        <td><input name="price[]" type="number" step="0.01" min="0" value="0.00" class="form-control item-price" required></td>
                                                        <td><input name="qty[]" type="number" min="1" value="1" class="form-control item-qty" required></td>
                                                        <td><input class="form-control item-total" readonly value="$0.00"></td>
                                                        <td><input name="dc[]" class="form-control" placeholder="DC"></td>
                                                        <td><input name="lt[]" class="form-control" placeholder="LT"></td>
                                                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">X</button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex justify-content-end align-items-center mt-4">
                                            <div class="text-end">
                                                <div class="text-muted small">Grand Total</div>
                                                <div class="fs-4 fw-bold" id="invoiceTotal">$0.00</div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Bank Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Beneficiary Name</label>
                                                <input type="text" name="bank_beneficiary" class="form-control" value="Kyazz Electronics Network B. V." readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Bank</label>
                                                <input type="text" name="bank_name" class="form-control" value="ING Bank" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Bank Address</label>
                                                <input type="text" name="bank_address" class="form-control" value="Houtplein 9, 2012 DD Haarlem, Netherlands" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Account No</label>
                                                <input type="text" name="account_no" class="form-control" value="NL88 INGB 0116 8810 11" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Swift Code/BIC</label>
                                                <input type="text" name="swift_code" class="form-control" value="INGBNL2A" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Remarks & Terms</h4>
                                    </div>
                                    <div class="card-body">
                                        <textarea name="remarks_terms" class="form-control" rows="6" placeholder="Enter remarks and terms..."></textarea>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Contact Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Tel</label>
                                                <input type="text" name="contact_tel" class="form-control" value="+31208004850" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="contact_email" class="form-control" value="office@kyazz.com" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Web</label>
                                                <input type="text" name="contact_web" class="form-control" value="www.kyazz.nl" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                            <div class="col-lg-12">
                                <div class="d-flex flex-wrap gap-3 justify-content-end mt-3">
                                    <button type="submit" class="btn btn-success btn-lg">Submit Invoice</button>
                                    <button type="button" class="btn btn-secondary btn-lg" onclick="submitPrintDraft('invoice')">Print Draft</button>
                                </div>
                                <p class="text-muted small mt-2">Save the invoice first, or use Print Draft to preview and print the invoice in the correct layout.</p>
                            </div>
                        </div>
                    </form>
                    <form id="printDraftForm" method="POST" action="<?= BASE_URL ?>/print-document.php" target="_blank" style="display:none;">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="document_type" value="invoice">
                    </form>
                </div>
            </section>
        </div>
        
    </div>

    <?php include "include/sidebar-right.php" ?>
</section>

<script>
function formatCurrency(value) {
    return '$' + Number(value || 0).toFixed(2);
}

function updateTableTotals(table) {
    const totalId = table.dataset.totalId;
    let total = 0;
    table.querySelectorAll('tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.item-qty')?.value || 0) || 0;
        const price = parseFloat(row.querySelector('.item-price')?.value || 0) || 0;
        const lineTotal = qty * price;
        const totalField = row.querySelector('.item-total');
        if (totalField) {
            totalField.value = formatCurrency(lineTotal);
        }
        total += lineTotal;
    });
    const totalNode = document.getElementById(totalId);
    if (totalNode) {
        totalNode.textContent = formatCurrency(total);
    }
}

function updateItemNumbers(table) {
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach((row, index) => {
        const itemNoInput = row.querySelector('input[name="item_no[]"]');
        if (itemNoInput) {
            itemNoInput.value = index + 1;
        }
    });
}

function addRow(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const tbody = table.querySelector('tbody');
    const rows = tbody.querySelectorAll('tr');
    const itemNo = rows.length + 1;
    const row = document.createElement('tr');
    row.innerHTML = `
        <td><input name="item_no[]" type="number" min="1" value="${itemNo}" class="form-control" readonly></td>
        <td><input name="part_no[]" class="form-control" placeholder="Part number"></td>
        <td><input name="brand[]" class="form-control" placeholder="Brand"></td>
        <td><input name="price[]" type="number" step="0.01" min="0" value="0.00" class="form-control item-price" required></td>
        <td><input name="qty[]" type="number" min="1" value="1" class="form-control item-qty" required></td>
        <td><input class="form-control item-total" readonly value="$0.00"></td>
        <td><input name="dc[]" class="form-control" placeholder="DC"></td>
        <td><input name="lt[]" class="form-control" placeholder="LT"></td>
        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">X</button></td>
    `;
    tbody.appendChild(row);
    updateTableTotals(table);
    updateItemNumbers(table);
}

function removeRow(button) {
    const row = button.closest('tr');
    if (!row) return;
    const table = row.closest('table');
    row.remove();
    if (table) {
        updateTableTotals(table);
        updateItemNumbers(table);
    }
}

function submitPrintDraft(documentType) {
    const formId = documentType === 'invoice' ? 'invoiceForm' : 'purchaseOrderForm';
    const form = document.getElementById(formId);
    if (!form) {
        return;
    }
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const printForm = document.getElementById('printDraftForm');
    if (!printForm) {
        return;
    }

    const keepNames = new Set(['_csrf', 'document_type']);
    printForm.querySelectorAll('input').forEach(input => {
        if (!keepNames.has(input.name)) {
            input.remove();
        }
    });

    Array.from(form.elements).forEach(element => {
        if (!element.name || element.disabled) {
            return;
        }
        const type = element.type;
        if (type === 'button' || type === 'submit' || type === 'file') {
            return;
        }
        if ((type === 'checkbox' || type === 'radio') && !element.checked) {
            return;
        }

        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = element.name;
        input.value = element.value;
        printForm.appendChild(input);
    });

    printForm.submit();
}

document.addEventListener('input', event => {
    if (event.target.matches('.item-qty, .item-price')) {
        const table = event.target.closest('table');
        if (table) {
            updateTableTotals(table);
        }
    }
});

window.addEventListener('load', () => {
    const table = document.getElementById('invoiceItemsTable');
    if (table) updateTableTotals(table);
});
</script>
<?php include "include/footer.php" ?>
