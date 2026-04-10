<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/purchase_orders/list.php");
}

$csrf = requestString("_csrf", "", 64);
verifyCsrfToken($csrf);

$id = requestInt("id", 0, 1);
if ($id <= 0) redirect("/modules/purchase_orders/list.php");

$orderDate = requestDate("order_date", date("Y-m-d")) ?? date("Y-m-d");
$paymentTerms = requestString("payment_terms", "", 100);
$supplierCompany = requestString("supplier_company", "", 100);
$supplierEmail = requestString("supplier_email", "", 100);
$supplierTel = requestString("supplier_tel", "", 50);

$partNos = requestArray("part_no");
$descriptions = requestArray("description");
$qtys = requestArray("qty");
$units = requestArray("unit");
$prices = requestArray("price");

$items = [];
$totalAmount = 0.0;
for ($i = 0; $i < count($descriptions); $i++) {
    $qty = is_numeric($qtys[$i] ?? null) ? (float)$qtys[$i] : 0.0;
    $price = is_numeric($prices[$i] ?? null) ? (float)$prices[$i] : 0.0;
    $desc = clampText((string)($descriptions[$i] ?? ""), 255);
    if ($desc === "" || $qty <= 0 || $price < 0) continue;
    
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = [
        "part_no" => clampText((string)($partNos[$i] ?? ""), 100),
        "description" => $desc,
        "quantity" => $qty,
        "unit" => clampText((string)($units[$i] ?? "PCS"), 20),
        "unit_price" => $price,
        "line_total" => $lineTotal,
    ];
}

if (!$items) redirect("/modules/purchase_orders/edit.php?id=$id");

$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE purchase_orders SET po_date = :date, payment_terms = :terms, supplier_company = :company, supplier_email = :email, supplier_tel = :tel, total_amount = :total WHERE id = :id")
        ->execute([":date" => $orderDate, ":terms" => $paymentTerms, ":company" => $supplierCompany, ":email" => $supplierEmail, ":tel" => $supplierTel, ":total" => $totalAmount, ":id" => $id]);
    
    $pdo->prepare("DELETE FROM purchase_order_items WHERE purchase_order_id = :id")->execute([":id" => $id]);
    
    $itemStmt = $pdo->prepare("INSERT INTO purchase_order_items (purchase_order_id, description, quantity, unit_price, line_total, part_no, unit) VALUES (:po_id, :desc, :qty, :price, :total, :part_no, :unit)");
    foreach ($items as $item) {
        $itemStmt->execute([
            ":po_id" => $id,
            ":desc" => $item["description"],
            ":qty" => $item["quantity"],
            ":price" => $item["unit_price"],
            ":total" => $item["line_total"],
            ":part_no" => $item["part_no"],
            ":unit" => $item["unit"],
        ]);
    }
    
    $pdo->commit();
    redirect("/modules/purchase_orders/view.php?id=$id");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
