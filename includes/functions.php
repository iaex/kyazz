<?php
declare(strict_types=1);

require_once __DIR__ . "/bootstrap.php";

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function redirect(string $path): void
{
    header("Location: " . BASE_URL . $path);
    exit;
}

function currentUser(): ?array
{
    return $_SESSION["user"] ?? null;
}

function requestValue(string $key): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? null;
}

function requestString(string $key, string $default = "", int $maxLen = 255): string
{
    $val = requestValue($key);
    if ($val === null) {
        return $default;
    }
    $str = is_string($val) ? $val : (string)$val;
    $str = trim($str);
    if ($maxLen > 0 && mb_strlen($str) > $maxLen) {
        $str = mb_substr($str, 0, $maxLen);
    }
    return $str;
}

function requestInt(string $key, int $default = 0, ?int $min = null, ?int $max = null): int
{
    $val = requestValue($key);
    if ($val === null || $val === "") {
        return $default;
    }
    $intVal = filter_var($val, FILTER_VALIDATE_INT);
    if ($intVal === false) {
        return $default;
    }
    if ($min !== null && $intVal < $min) {
        return $default;
    }
    if ($max !== null && $intVal > $max) {
        return $default;
    }
    return (int)$intVal;
}

function requestFloat(string $key, float $default = 0.0, ?float $min = null, ?float $max = null): float
{
    $val = requestValue($key);
    if ($val === null || $val === "") {
        return $default;
    }
    if (!is_numeric($val)) {
        return $default;
    }
    $floatVal = (float)$val;
    if ($min !== null && $floatVal < $min) {
        return $default;
    }
    if ($max !== null && $floatVal > $max) {
        return $default;
    }
    return $floatVal;
}

function requestDate(string $key, ?string $default = null): ?string
{
    $val = requestValue($key);
    if ($val === null || $val === "") {
        return $default;
    }
    $str = is_string($val) ? trim($val) : (string)$val;
    $dt = DateTime::createFromFormat("Y-m-d", $str);
    if (!$dt || $dt->format("Y-m-d") !== $str) {
        return $default;
    }
    return $str;
}

function requestArray(string $key): array
{
    $val = requestValue($key);
    if (!is_array($val)) {
        return [];
    }
    return $val;
}

function arrayCountsMatch(array ...$arrays): bool
{
    if (!$arrays) {
        return true;
    }
    $first = count($arrays[0]);
    foreach ($arrays as $arr) {
        if (count($arr) !== $first) {
            return false;
        }
    }
    return true;
}

function clampText(string $text, int $maxLen): string
{
    $t = trim($text);
    if ($maxLen > 0 && mb_strlen($t) > $maxLen) {
        $t = mb_substr($t, 0, $maxLen);
    }
    return $t;
}

function dbHasColumn(PDO $pdo, string $table, string $column): bool
{
    static $cache = [];
    $key = strtolower($table . "." . $column);
    if (array_key_exists($key, $cache)) {
        return (bool)$cache[$key];
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c"
    );
    $stmt->execute([":t" => $table, ":c" => $column]);
    $cache[$key] = ((int)$stmt->fetchColumn() > 0);
    return (bool)$cache[$key];
}

function csrfToken(): string
{
    if (empty($_SESSION["_csrf"])) {
        $_SESSION["_csrf"] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION["_csrf"];
}

function verifyCsrfToken(?string $token): void
{
    $sessionToken = $_SESSION["_csrf"] ?? "";
    if (!$token || !$sessionToken || !hash_equals((string)$sessionToken, (string)$token)) {
        throw new RuntimeException("Invalid CSRF token.", 419);
    }
}

function normalizeEmail(string $email): string
{
    return strtolower(trim($email));
}

function initialsFromName(string $name): string
{
    $parts = preg_split("/\s+/", trim($name));
    $initials = "";
    foreach ($parts as $part) {
        if ($part !== "") {
            $initials .= strtoupper($part[0]);
        }
    }
    return $initials ?: "NA";
}

function generateDocumentNumber(PDO $pdo, int $employeeId, string $type): string
{
    // Normalize document type for counter table lookup
    $counterType = $type === "purchase_order" ? "purchase_order" : "invoice";
    
    // Get next unique number using atomic counter increment
    $pdo->beginTransaction();
    try {
        // Lock and increment counter (FOR UPDATE ensures atomicity)
        $counterStmt = $pdo->prepare(
            "SELECT next_number FROM document_counters 
             WHERE document_type = :type FOR UPDATE"
        );
        $counterStmt->execute([":type" => $counterType]);
        $counterRow = $counterStmt->fetch();
        
        if (!$counterRow) {
            // Initialize counter if doesn't exist
            $initStmt = $pdo->prepare(
                "INSERT INTO document_counters (document_type, next_number) VALUES (:type, 2)"
            );
            $initStmt->execute([":type" => $counterType]);
            $nextNumber = 1;
        } else {
            $nextNumber = (int)$counterRow["next_number"];
            // Increment for next call
            $updateStmt = $pdo->prepare(
                "UPDATE document_counters SET next_number = next_number + 1 
                 WHERE document_type = :type"
            );
            $updateStmt->execute([":type" => $counterType]);
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
    
    // Get employee initials for prefix
    $user = currentUser();
    $initials = "";
    
    if ($user && isset($user["id"]) && (int)$user["id"] === $employeeId) {
        $initials = strtoupper(trim((string)($user["initials"] ?? "")));
        if ($initials === "") {
            $initials = initialsFromName((string)($user["full_name"] ?? ""));
        }
    }
    
    if ($initials === "") {
        $select = dbHasColumn($pdo, "users", "initials")
            ? "SELECT initials, full_name FROM users WHERE id = :id"
            : "SELECT full_name FROM users WHERE id = :id";
        $employeeStmt = $pdo->prepare($select);
        $employeeStmt->execute([":id" => $employeeId]);
        $employee = $employeeStmt->fetch();
        
        if (!$employee) {
            throw new RuntimeException("Employee not found.");
        }
        
        $initials = strtoupper(trim((string)($employee["initials"] ?? "")));
        if ($initials === "") {
            $initials = initialsFromName((string)($employee["full_name"] ?? ""));
        }
    }
    
    // Format: POs use IA-PO-00001, Invoices use IA000001
    if ($type === "purchase_order") {
        $employeeStmt = $pdo->prepare("SELECT employee_code FROM users WHERE id = :id");
        $employeeStmt->execute([":id" => $employeeId]);
        $empRow = $employeeStmt->fetch();
        $employeeCode = strtoupper(trim((string)($empRow["employee_code"] ?? "")));
        return $employeeCode . $initials . "-PO-" . str_pad((string)$nextNumber, 5, "0", STR_PAD_LEFT);
    }
    
    return $initials . str_pad((string)$nextNumber, 6, "0", STR_PAD_LEFT);
}

function ensurePdfDirectories(): void
{
    $dirs = [
        PDF_DIR,
        PDF_DIR . "/invoices",
        PDF_DIR . "/purchase_orders",
    ];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }
}

function renderPdf(string $html, string $filename, string $typeFolder): string
{
    ensurePdfDirectories();

    $autoloadPath = __DIR__ . "/../vendor/autoload.php";
    if (!file_exists($autoloadPath)) {
        throw new RuntimeException("Composer autoload not found. Install dompdf via composer.");
    }
    require_once $autoloadPath;

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();

    $fullPath = PDF_DIR . "/" . $typeFolder . "/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return "/storage/pdfs/" . $typeFolder . "/" . $filename;
}

function ensureStorageInvoicesDir(): void
{
    $dir = STORAGE_DIR . "/invoices";
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function renderInvoicePdf(string $html, string $filename): string
{
    ensureStorageInvoicesDir();

    $autoloadPath = __DIR__ . "/../vendor/autoload.php";
    if (!file_exists($autoloadPath)) {
        throw new RuntimeException("Composer autoload not found. Install dompdf via composer.");
    }
    require_once $autoloadPath;

    $dompdf = new Dompdf\Dompdf([
        "isRemoteEnabled" => false,
    ]);
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();

    $fullPath = STORAGE_DIR . "/invoices/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return "/storage/invoices/" . $filename;
}

function ensureStoragePurchaseOrdersDir(): void
{
    $dir = STORAGE_DIR . "/purchase_orders";
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

function renderPurchaseOrderPdf(string $html, string $filename): string
{
    ensureStoragePurchaseOrdersDir();

    $autoloadPath = __DIR__ . "/../vendor/autoload.php";
    if (!file_exists($autoloadPath)) {
        throw new RuntimeException("Composer autoload not found. Install dompdf via composer.");
    }
    require_once $autoloadPath;

    $dompdf = new Dompdf\Dompdf([
        "isRemoteEnabled" => false,
    ]);
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();

    $fullPath = STORAGE_DIR . "/purchase_orders/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return "/storage/purchase_orders/" . $filename;
}

function sendPdfEmail(string $toEmail, string $toName, string $subject, string $bodyHtml, string $attachmentAbsolutePath, string $attachmentName): void
{
    $toEmail = normalizeEmail($toEmail);
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException("Invalid recipient email.");
    }
    if (!file_exists($attachmentAbsolutePath)) {
        throw new RuntimeException("Attachment not found.");
    }

    $autoloadPath = __DIR__ . "/../vendor/autoload.php";
    if (!file_exists($autoloadPath)) {
        throw new RuntimeException("Composer autoload not found. Run composer install.");
    }
    require_once $autoloadPath;

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->Port = MAIL_PORT;
    $mail->SMTPAuth = true;
    $mail->Username = MAIL_USERNAME;
    $mail->Password = MAIL_PASSWORD;
    if (MAIL_ENCRYPTION === "ssl") {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
    } else {
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    }

    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->addAddress($toEmail, $toName);
    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body = $bodyHtml;
    $mail->AltBody = strip_tags($bodyHtml);
    $mail->addAttachment($attachmentAbsolutePath, $attachmentName);

    $mail->send();
}
