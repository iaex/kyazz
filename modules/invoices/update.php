<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/invoices/list.php");
}

$csrf = requestString("_csrf", "", 64);
verifyCsrfToken($csrf);

$id = requestInt("id", 0, 1);
if ($id <= 0) redirect("/modules/invoices/list.php");

$invoiceDate = requestDate("invoice_date", date("Y-m-d")) ?? date("Y-m-d");
$shippingTerms = requestString("shipping_terms", "", 100);
$paymentTerm = requestString("payment_term", "", 100);
$customerAttn = requestString("customer_attn", "", 100);
$customerEmail = requestString("customer_email", "", 100);
$customerTel = requestString("customer_tel", "", 50);

$partNos = requestArray("part_no");
$brands = requestArray("brand");
$qtys = requestArray("qty");
$prices = requestArray("price");

$items = [];
$totalAmount = 0.0;
for ($i = 0; $i < count($brands); $i++) {
    $qty = is_numeric($qtys[$i] ?? null) ? (float)$qtys[$i] : 0.0;
    $price = is_numeric($prices[$i] ?? null) ? (float)$prices[$i] : 0.0;
    if ($qty <= 0 || $price < 0) continue;
    
    $lineTotal = $qty * $price;
    $totalAmount += $lineTotal;
    $items[] = [
        "part_no" => clampText((string)($partNos[$i] ?? ""), 100),
        "brand" => clampText((string)($brands[$i] ?? ""), 100),
        "quantity" => $qty,
        "unit_price" => $price,
        "line_total" => $lineTotal,
    ];
}

if (!$items) redirect("/modules/invoices/edit.php?id=$id");

$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE invoices SET invoice_date = :date, shipping_terms = :st, payment_term = :pt, customer_attn = :attn, customer_email = :email, customer_tel = :tel, total_amount = :total WHERE id = :id")
        ->execute([":date" => $invoiceDate, ":st" => $shippingTerms, ":pt" => $paymentTerm, ":attn" => $customerAttn, ":email" => $customerEmail, ":tel" => $customerTel, ":total" => $totalAmount, ":id" => $id]);
    
    $pdo->prepare("DELETE FROM invoice_items WHERE invoice_id = :id")->execute([":id" => $id]);
    
    $itemStmt = $pdo->prepare("INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, line_total, part_no, brand) VALUES (:inv_id, :desc, :qty, :price, :total, :part_no, :brand)");
    foreach ($items as $item) {
        $itemStmt->execute([
            ":inv_id" => $id,
            ":desc" => $item["brand"] . ' ' . $item["part_no"],
            ":qty" => $item["quantity"],
            ":price" => $item["unit_price"],
            ":total" => $item["line_total"],
            ":part_no" => $item["part_no"],
            ":brand" => $item["brand"],
        ]);
    }
    
    $pdo->commit();
    redirect("/modules/invoices/view.php?id=$id");
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}
