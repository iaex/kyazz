<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireAuth();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/invoices/index.php");
}

verifyCsrfToken(requestString("_csrf", "", 64));
$invoiceId = requestInt("invoice_id", 0, 1);
$toEmail = requestString("to_email", "", 120);
$toName = requestString("to_name", "", 120);

$stmt = $pdo->prepare("SELECT invoice_number, pdf_path FROM invoices WHERE id = :id");
$stmt->execute([":id" => $invoiceId]);
$inv = $stmt->fetch();
if (!$inv || empty($inv["pdf_path"])) {
    redirect("/modules/invoices/view.php?id=" . $invoiceId);
}

$pdfRel = (string)$inv["pdf_path"];
$pdfAbs = __DIR__ . "/../.." . $pdfRel;
$subject = "Invoice " . (string)$inv["invoice_number"];
$body = "<p>Please find attached invoice <strong>" . e((string)$inv["invoice_number"]) . "</strong>.</p>";

sendPdfEmail($toEmail, $toName, $subject, $body, $pdfAbs, (string)$inv["invoice_number"] . ".pdf");

redirect("/modules/invoices/view.php?id=" . $invoiceId);

