<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/purchase_orders/index.php");
}

verifyCsrfToken(requestString("_csrf", "", 64));
$poId = requestInt("purchase_order_id", 0, 1);
$toEmail = requestString("to_email", "", 120);
$toName = requestString("to_name", "", 120);

$stmt = $pdo->prepare("SELECT po_number, pdf_path FROM purchase_orders WHERE id = :id");
$stmt->execute([":id" => $poId]);
$po = $stmt->fetch();
if (!$po || empty($po["pdf_path"])) {
    redirect("/modules/purchase_orders/view.php?id=" . $poId);
}

$pdfRel = (string)$po["pdf_path"];
$pdfAbs = __DIR__ . "/../.." . $pdfRel;
$subject = "Purchase Order " . (string)$po["po_number"];
$body = "<p>Please find attached purchase order <strong>" . e((string)$po["po_number"]) . "</strong>.</p>";

sendPdfEmail($toEmail, $toName, $subject, $body, $pdfAbs, (string)$po["po_number"] . ".pdf");

redirect("/modules/purchase_orders/view.php?id=" . $poId);

