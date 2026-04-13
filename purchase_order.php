<?php
declare(strict_types=1);
require_once __DIR__ . "/includes/auth.php";
requireAuth();

$vendors = $pdo->query("SELECT id, name FROM vendors ORDER BY name ASC")->fetchAll();
$products = [];

try {
    $products = $pdo->query("SELECT id, sku, name, stock_qty FROM products ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $products = [];
}

$productOptionsHtml = '<option value="">Select product (optional)</option>';
foreach ($products as $p) {
    $productOptionsHtml .= '<option value="' . (int)$p["id"] . '">' .
        e($p["sku"] . ' - ' . $p["name"] . ' (Stock: ' . $p["stock_qty"] . ')') .
        '</option>';
}

$user = currentUser();
$nextPoNumber = nextDocumentNumberForUser($pdo, $user, 'purchase_order');
?>
<?php include "include/head.php" ?>
<?php 
$nextPoNumber = function_exists('kyazzDocNumber')
    ? kyazzDocNumber($pdo, currentUser(), 'purchase_order')
    : '';
?>
<?php include "include/header.php" ?>
<?php include "include/sidebar.php" ?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Purchase Order</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li>
                    <a href="index.php">
                        <i class="bx bx-home-alt"></i>
                    </a>
                </li>
                <li><span>Documents</span></li>
                <li><span>Purchase Order</span></li>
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
                            <h4 class="mb-0">Create Purchase Order</h4>
                            <p class="text-muted">Fill out all required fields and add items to create a new PO.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= BASE_URL ?>/modules/purchase_orders/list.php" class="btn btn-outline-info">View All POs</a>
                            <a href="<?= BASE_URL ?>/storage.php" class="btn btn-outline-secondary">View PDF Storage</a>
                            <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </div>

                    <form method="POST" action="<?= BASE_URL ?>/modules/purchase_orders/store.php" id="purchaseOrderForm">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

                        <div class="row gy-4">
                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Purchase Order Header</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Order No (PO Number)</label>
                                                <input
                                                    type="text"
                                                    name="po_number"
                                                    class="form-control"
                                                    value="<?= e($nextPoNumber) ?>"
                                                    readonly
                                                >
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Order Date</label>
                                                <input type="date" name="order_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Payment Terms</label>
                                                <input type="text" name="payment_terms" class="form-control" placeholder="e.g. T/T in advance">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Currency</label>
                                                <input type="text" name="currency" class="form-control" value="USD" placeholder="e.g. USD">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Incoterms</label>
                                                <input type="text" name="incoterms" class="form-control" placeholder="e.g. EXW Shenzhen">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Validity Period</label>
                                                <input type="text" name="validity_period" class="form-control" placeholder="e.g. 30 days">
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Buyer Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Buyer Name</label>
                                            <input type="text" name="buyer_name" class="form-control" placeholder="e.g. SAZZAD HOSSAIN">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Buyer's Email</label>
                                            <input type="email" name="buyer_email" class="form-control" placeholder="e.g. sazzad@kyazz.com">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Buyer's Phone</label>
                                            <input type="text" name="buyer_phone" class="form-control" placeholder="e.g. +31208004850 Ext: 102">
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-6">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Supplier Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Vendor (optional)</label>
                                            <select name="vendor_id" class="form-select">
                                                <option value="">Select vendor</option>
                                                <?php foreach ($vendors as $vendor): ?>
                                                    <option value="<?= (int)$vendor["id"] ?>"><?= e($vendor["name"]) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Company</label>
                                            <input type="text" name="supplier_company" class="form-control" placeholder="e.g. KST Components" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea name="supplier_address" class="form-control" rows="2" placeholder="Supplier address"></textarea>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Tel</label>
                                                <input type="text" name="supplier_tel" class="form-control" placeholder="Supplier telephone">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Fax</label>
                                                <input type="text" name="supplier_fax" class="form-control" placeholder="Supplier fax">
                                            </div>
                                        </div>
                                        <div class="row g-3 mt-1">
                                            <div class="col-md-6">
                                                <label class="form-label">Email</label>
                                                <input type="email" name="supplier_email" class="form-control" placeholder="Supplier email">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">ATTN</label>
                                                <input type="text" name="supplier_attn" class="form-control" placeholder="Attention person">
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header">
                                        <h4 class="card-title">Ship To Information</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Company</label>
                                                <input type="text" name="ship_to_company" class="form-control" placeholder="Ship to company">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Contact Person</label>
                                                <input type="text" name="ship_to_contact" class="form-control" placeholder="Contact name">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Tel</label>
                                                <input type="text" name="ship_to_tel" class="form-control" placeholder="Ship to telephone">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Address</label>
                                                <textarea name="ship_to_address" class="form-control" rows="2" placeholder="Ship to address"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <section class="card card-modern">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h4 class="card-title mb-0">Order Items</h4>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="addRow('poItemsTable')">Add Item</button>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="poItemsTable" data-total-id="poTotal">
                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Part No.</th>
                                                        <th>Description</th>
                                                        <th>Qty</th>
                                                        <th>Unit</th>
                                                        <th>DC</th>
                                                        <th>Unit Price (USD)</th>
                                                        <th>Amount (USD)</th>
                                                        <th>Delivery Date</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><input name="item_no[]" type="number" min="1" value="1" class="form-control" readonly></td>
                                                        <td><input name="part_no[]" class="form-control" placeholder="Part number"></td>
                                                        <td><input name="description[]" class="form-control" placeholder="Description / Brand" required></td>
                                                        <td><input name="qty[]" type="number" min="1" value="1" class="form-control item-qty" required></td>
                                                        <td><input name="unit[]" class="form-control" value="PCS" placeholder="Unit"></td>
                                                        <td><input name="dc[]" class="form-control" placeholder="DC"></td>
                                                        <td><input name="price[]" type="number" step="0.01" min="0" value="0.00" class="form-control item-price" required></td>
                                                        <td><input class="form-control item-total" readonly value="$0.00"></td>
                                                        <td><input name="delivery_date[]" type="date" class="form-control"></td>
                                                        <td><button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">X</button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="d-flex justify-content-end align-items-center mt-4">
                                            <div class="text-end">
                                                <div class="text-muted small">Grand Total</div>
                                                <div class="fs-4 fw-bold" id="poTotal">$0.00</div>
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
                                        <textarea name="remarks_terms" class="form-control" rows="4" placeholder="Enter any remarks, terms or conditions..."></textarea>
                                    </div>
                                </section>
                            </div>

                            <div class="col-lg-12">
                                <div class="d-flex flex-wrap gap-3 justify-content-end mt-3">
                                    <button type="submit" class="btn btn-success btn-lg">Submit Purchase Order</button>
                                    <button type="button" class="btn btn-secondary btn-lg" onclick="submitPrintDraft('purchase_order')">Print Draft</button>
                                </div>
                                <p class="text-muted small mt-2">Save the PO first, or use Print Draft to preview and print the purchase order in the correct layout.</p>
                            </div>
                        </div>
                    </form>

                    <form id="printDraftForm" method="POST" action="<?= BASE_URL ?>/print-document.php" target="_blank" style="display:none;">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="document_type" value="purchase_order">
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
        <td><input name="description[]" class="form-control" placeholder="Description / Brand" required></td>
        <td><input name="qty[]" type="number" min="1" value="1" class="form-control item-qty" required></td>
        <td><input name="unit[]" class="form-control" value="PCS" placeholder="Unit"></td>
        <td><input name="dc[]" class="form-control" placeholder="DC"></td>
        <td><input name="price[]" type="number" step="0.01" min="0" value="0.00" class="form-control item-price" required></td>
        <td><input class="form-control item-total" readonly value="$0.00"></td>
        <td><input name="delivery_date[]" type="date" class="form-control"></td>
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

    if (!form) return;

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const printForm = document.getElementById('printDraftForm');
    if (!printForm) return;

    const keepNames = new Set(['_csrf', 'document_type']);
    printForm.querySelectorAll('input').forEach(input => {
        if (!keepNames.has(input.name)) {
            input.remove();
        }
    });

    Array.from(form.elements).forEach(element => {
        if (!element.name || element.disabled) return;

        const type = element.type;
        if (type === 'button' || type === 'submit' || type === 'file') return;
        if ((type === 'checkbox' || type === 'radio') && !element.checked) return;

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
    const table = document.getElementById('poItemsTable');
    if (table) updateTableTotals(table);
});
</script>

<?php include "include/footer.php" ?>