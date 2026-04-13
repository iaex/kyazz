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

function currentUserId(): int
{
    return (int)(currentUser()["id"] ?? 0);
}

function currentUserRole(): string
{
    return (string)(currentUser()["role"] ?? "guest");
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

    $str = trim((string)$val);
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

function parseDateValue(mixed $value, ?string $default = null): ?string
{
    if ($value === null || $value === "") {
        return $default;
    }

    $str = trim((string)$value);
    $dt = DateTime::createFromFormat("Y-m-d", $str);

    return ($dt && $dt->format("Y-m-d") === $str) ? $str : $default;
}

function requestDate(string $key, ?string $default = null): ?string
{
    return parseDateValue(requestValue($key), $default);
}

function requestArray(string $key): array
{
    $val = requestValue($key);
    return is_array($val) ? $val : [];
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
    $text = trim($text);
    if ($maxLen > 0 && mb_strlen($text) > $maxLen) {
        $text = mb_substr($text, 0, $maxLen);
    }

    return $text;
}

function normalizeEmail(string $email): string
{
    return strtolower(trim($email));
}

function initialsFromName(string $name): string
{
    $parts = preg_split("/\s+/", trim($name)) ?: [];
    $initials = "";

    foreach ($parts as $part) {
        if ($part !== "") {
            $initials .= strtoupper($part[0]);
        }
    }

    return $initials !== "" ? $initials : "NA";
}

function dbHasColumn(PDO $pdo, string $table, string $column): bool
{
    static $cache = [];
    $key = strtolower($table . "." . $column);

    if (array_key_exists($key, $cache)) {
        return (bool)$cache[$key];
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = :column"
    );
    $stmt->execute([
        ":table" => $table,
        ":column" => $column,
    ]);

    $cache[$key] = ((int)$stmt->fetchColumn() > 0);
    return (bool)$cache[$key];
}

function tableExists(PDO $pdo, string $table): bool
{
    static $cache = [];
    $key = strtolower($table);

    if (array_key_exists($key, $cache)) {
        return (bool)$cache[$key];
    }

    $stmt = $pdo->prepare(
        "SELECT COUNT(*)
         FROM INFORMATION_SCHEMA.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table"
    );
    $stmt->execute([
        ":table" => $table,
    ]);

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

function setFlash(string $type, string $message): void
{
    $_SESSION["_flash"] = [
        "type" => $type,
        "message" => $message,
    ];
}

function getFlash(): ?array
{
    $flash = $_SESSION["_flash"] ?? null;
    unset($_SESSION["_flash"]);

    return is_array($flash) ? $flash : null;
}

function rememberIntendedUrl(?string $uri = null): void
{
    $uri = $uri ?: ($_SERVER["REQUEST_URI"] ?? null);
    if (!$uri || str_contains($uri, "/modules/users/signin.php")) {
        return;
    }

    $_SESSION["intended_url"] = $uri;
}

function consumeIntendedUrl(): ?string
{
    $uri = $_SESSION["intended_url"] ?? null;
    unset($_SESSION["intended_url"]);

    return is_string($uri) ? $uri : null;
}

function absoluteBaseUrl(): string
{
    $isHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || ((int)($_SERVER["SERVER_PORT"] ?? 80) === 443);
    $scheme = $isHttps ? "https" : "http";
    $host = (string)($_SERVER["HTTP_HOST"] ?? "localhost");

    return $scheme . "://" . $host . BASE_URL;
}

function generateUuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

    $hex = bin2hex($data);

    return sprintf(
        "%s-%s-%s-%s-%s",
        substr($hex, 0, 8),
        substr($hex, 8, 4),
        substr($hex, 12, 4),
        substr($hex, 16, 4),
        substr($hex, 20, 12)
    );
}

function uuidV4(): string
{
    return generateUuid();
}

function getUserInitials(PDO $pdo, int $userId): string
{
    $user = currentUser();
    if ($user && (int)($user["id"] ?? 0) === $userId) {
        $initials = strtoupper(trim((string)($user["initials"] ?? "")));
        return $initials !== "" ? $initials : initialsFromName((string)($user["full_name"] ?? ""));
    }

    $select = dbHasColumn($pdo, "users", "initials")
        ? "SELECT initials, full_name FROM users WHERE id = :id"
        : "SELECT full_name FROM users WHERE id = :id";

    $stmt = $pdo->prepare($select);
    $stmt->execute([":id" => $userId]);
    $row = $stmt->fetch();

    if (!$row) {
        throw new RuntimeException("User not found.");
    }

    $initials = strtoupper(trim((string)($row["initials"] ?? "")));
    return $initials !== "" ? $initials : initialsFromName((string)($row["full_name"] ?? ""));
}

function ensureUserCounterRow(PDO $pdo, int $userId, string $documentType): void
{
    if (!tableExists($pdo, "user_document_counters")) {
        return;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO user_document_counters (user_id, document_type, next_number)
         VALUES (:user_id, :document_type, 1)
         ON DUPLICATE KEY UPDATE document_type = VALUES(document_type)"
    );
    $stmt->execute([
        ":user_id" => $userId,
        ":document_type" => $documentType,
    ]);
}

function peekLegacyDocumentNumber(PDO $pdo, int $userId, string $type): string
{
    $year = (int)date("Y");
    $counterType = $type === "purchase_order" ? "purchase_order" : "invoice";
    $nextNumber = 1;

    if (tableExists($pdo, "document_counters")) {
        $stmt = $pdo->prepare("SELECT next_number FROM document_counters WHERE document_type = :type LIMIT 1");
        $stmt->execute([":type" => $counterType]);
        $nextNumber = max(1, (int)($stmt->fetchColumn() ?: 1));
    }

    $initials = getUserInitials($pdo, $userId);
    $sequence = str_pad((string)$nextNumber, 6, "0", STR_PAD_LEFT);
    $prefix = $initials . "-" . $year;

    return $counterType === "purchase_order"
        ? $prefix . "-PO-" . $sequence
        : $prefix . "-" . $sequence;
}

function generateLegacyDocumentNumber(PDO $pdo, int $userId, string $type): string
{
    $year = (int)date("Y");
    $counterType = $type === "purchase_order" ? "purchase_order" : "invoice";

    if (!tableExists($pdo, "document_counters")) {
        return peekLegacyDocumentNumber($pdo, $userId, $type);
    }

    $pdo->beginTransaction();

    try {
        $counterStmt = $pdo->prepare(
            "SELECT next_number
             FROM document_counters
             WHERE document_type = :type
             FOR UPDATE"
        );
        $counterStmt->execute([":type" => $counterType]);
        $counterRow = $counterStmt->fetch();

        if (!$counterRow) {
            $initStmt = $pdo->prepare(
                "INSERT INTO document_counters (document_type, next_number)
                 VALUES (:type, 2)"
            );
            $initStmt->execute([":type" => $counterType]);
            $nextNumber = 1;
        } else {
            $nextNumber = (int)$counterRow["next_number"];
            $updateStmt = $pdo->prepare(
                "UPDATE document_counters
                 SET next_number = next_number + 1
                 WHERE document_type = :type"
            );
            $updateStmt->execute([":type" => $counterType]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    $initials = getUserInitials($pdo, $userId);
    $sequence = str_pad((string)$nextNumber, 6, "0", STR_PAD_LEFT);
    $prefix = $initials . "-" . $year;

    return $counterType === "purchase_order"
        ? $prefix . "-PO-" . $sequence
        : $prefix . "-" . $sequence;
}

function peekNextDocumentNumber(PDO $pdo, int $userId, string $type): string
{
    $documentType = $type === "purchase_order" ? "purchase_order" : "invoice";

    if (!tableExists($pdo, "user_document_counters")) {
        return peekLegacyDocumentNumber($pdo, $userId, $documentType);
    }

    ensureUserCounterRow($pdo, $userId, $documentType);

    $stmt = $pdo->prepare(
        "SELECT next_number
         FROM user_document_counters
         WHERE user_id = :user_id AND document_type = :document_type"
    );
    $stmt->execute([
        ":user_id" => $userId,
        ":document_type" => $documentType,
    ]);

    $initials = getUserInitials($pdo, $userId);
    $prefix = $documentType === "purchase_order" ? "PO" : "INV";
    $next = max(1, (int)($stmt->fetchColumn() ?: 1));

    return sprintf("%s-%s-%06d", $initials, $prefix, $next);
}

function generateDocumentNumber(PDO $pdo, int $userId, string $type): string
{
    $documentType = $type === "purchase_order" ? "purchase_order" : "invoice";

    if (!tableExists($pdo, "user_document_counters")) {
        return generateLegacyDocumentNumber($pdo, $userId, $documentType);
    }

    $pdo->beginTransaction();

    try {
        ensureUserCounterRow($pdo, $userId, $documentType);

        $stmt = $pdo->prepare(
            "SELECT next_number
             FROM user_document_counters
             WHERE user_id = :user_id AND document_type = :document_type
             FOR UPDATE"
        );
        $stmt->execute([
            ":user_id" => $userId,
            ":document_type" => $documentType,
        ]);

        $next = max(1, (int)($stmt->fetchColumn() ?: 1));

        $update = $pdo->prepare(
            "UPDATE user_document_counters
             SET next_number = next_number + 1
             WHERE user_id = :user_id AND document_type = :document_type"
        );
        $update->execute([
            ":user_id" => $userId,
            ":document_type" => $documentType,
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    $initials = getUserInitials($pdo, $userId);
    $prefix = $documentType === "purchase_order" ? "PO" : "INV";

    return sprintf("%s-%s-%06d", $initials, $prefix, $next);
}

function documentOpenPath(string $type, string $token): string
{
    return "/modules/documents/open.php?type=" . rawurlencode($type) . "&token=" . rawurlencode($token);
}

function documentOpenUrl(string $type, string $token): string
{
    return absoluteBaseUrl() . documentOpenPath($type, $token);
}

function qrImageUrl(string $data): string
{
    return "https://api.qrserver.com/v1/create-qr-code/?size=180x180&margin=0&data=" . rawurlencode($data);
}

function qrImageUrlForDocument(string $type, string $token): string
{
    return qrImageUrl(documentOpenUrl($type, $token));
}

function auditLog(
    PDO $pdo,
    string $documentType,
    int $documentId,
    string $documentNumber,
    ?string $docToken,
    string $action,
    ?array $details = null
): void {
    if (!tableExists($pdo, "document_audit_logs")) {
        return;
    }

    $user = currentUser();
    $stmt = $pdo->prepare(
        "INSERT INTO document_audit_logs (
            document_type,
            document_id,
            document_number,
            doc_token,
            action,
            actor_user_id,
            actor_role,
            actor_name,
            ip_address,
            user_agent,
            details
        ) VALUES (
            :document_type,
            :document_id,
            :document_number,
            :doc_token,
            :action,
            :actor_user_id,
            :actor_role,
            :actor_name,
            :ip_address,
            :user_agent,
            :details
        )"
    );
    $stmt->execute([
        ":document_type" => $documentType,
        ":document_id" => $documentId,
        ":document_number" => $documentNumber,
        ":doc_token" => $docToken,
        ":action" => $action,
        ":actor_user_id" => $user ? (int)($user["id"] ?? 0) : null,
        ":actor_role" => $user["role"] ?? null,
        ":actor_name" => $user["full_name"] ?? null,
        ":ip_address" => $_SERVER["REMOTE_ADDR"] ?? "",
        ":user_agent" => substr((string)($_SERVER["HTTP_USER_AGENT"] ?? ""), 0, 2000),
        ":details" => $details ? json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
    ]);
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

function ensureUploadsDirectories(): void
{
    $dirs = [
        UPLOADS_DIR,
        UPLOADS_DIR . "/invoices",
        UPLOADS_DIR . "/purchase_orders",
    ];

    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
    }
}

function renderPdf(string $html, string $filename, string $typeFolder): string
{
    ensureUploadsDirectories();

    $autoloadPath = __DIR__ . "/../vendor/autoload.php";
    if (!file_exists($autoloadPath)) {
        throw new RuntimeException("Composer autoload not found. Install dompdf via composer.");
    }

    require_once $autoloadPath;

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "portrait");
    $dompdf->render();

    $fullPath = UPLOADS_DIR . "/" . $typeFolder . "/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return UPLOADS_URL_BASE . "/" . $typeFolder . "/" . $filename;
}

function renderInvoicePdf(string $html, string $filename): string
{
    ensureUploadsDirectories();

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

    $fullPath = UPLOADS_DIR . "/invoices/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return UPLOADS_URL_BASE . "/invoices/" . $filename;
}

function renderPurchaseOrderPdf(string $html, string $filename): string
{
    ensureUploadsDirectories();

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

    $fullPath = UPLOADS_DIR . "/purchase_orders/" . $filename;
    file_put_contents($fullPath, $dompdf->output());

    return UPLOADS_URL_BASE . "/purchase_orders/" . $filename;
}

function sendPdfEmail(
    string $toEmail,
    string $toName,
    string $subject,
    string $bodyHtml,
    string $attachmentAbsolutePath,
    string $attachmentName
): void {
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
    $mail->SMTPSecure = MAIL_ENCRYPTION === "ssl"
        ? PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

    $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
    $mail->addAddress($toEmail, $toName);
    $mail->Subject = $subject;
    $mail->isHTML(true);
    $mail->Body = $bodyHtml;
    $mail->AltBody = strip_tags($bodyHtml);
    $mail->addAttachment($attachmentAbsolutePath, $attachmentName);
    $mail->send();
}

function nextDocumentNumberForUser(PDO $pdo, array $user, string $type): string
{
    $initials = strtoupper(trim((string)($user["initials"] ?? "")));
    if ($initials === "") {
        $initials = initialsFromName((string)($user["full_name"] ?? ""));
    }

    $isPo = ($type === "purchase_order");
    $table = $isPo ? "purchase_orders" : "invoices";
    $column = $isPo ? "po_number" : "invoice_number";
    $code = $isPo ? "PO" : "INV";

    $prefix = $initials . "-" . $code . "-";

    $stmt = $pdo->prepare(
        "SELECT {$column} AS doc_no
         FROM {$table}
         WHERE {$column} LIKE :prefix
         ORDER BY id DESC
         LIMIT 1"
    );
    $stmt->execute([":prefix" => $prefix . "%"]);

    $last = (string)($stmt->fetchColumn() ?: "");
    $next = 1;

    if ($last !== "" && preg_match('/^' . preg_quote($prefix, '/') . '(\d{6})$/', $last, $m)) {
        $next = ((int)$m[1]) + 1;
    }

    return sprintf("%s%06d", $prefix, $next);
}

function code39DataUri(string $text, int $barHeight = 60): string
{
    $map = [
        '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
        '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
        '8' => 'wnnwnnwnn', '9' => 'nnwwnwnnn',
        'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw', 'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw',
        'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn', 'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn',
        'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
        'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
        'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
        'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn',
        'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw', 'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw',
        'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
        '-' => 'nwnnnnwnw', '.' => 'wwnnnnwnn', ' ' => 'nwwnnnwnn', '$' => 'nwnwnwnnn',
        '/' => 'nwnwnnnwn', '+' => 'nwnnnwnwn', '%' => 'nnnwnwnwn', '*' => 'nwnnwnwnn'
    ];

    $text = strtoupper(trim($text));
    $text = preg_replace('/[^0-9A-Z\-\.\ \$\/\+\%]/', '', $text);
    $encoded = '*' . $text . '*';

    $narrow = 2;
    $wide = 5;
    $gap = 2;
    $quiet = 10;
    $x = $quiet;
    $svgParts = [];
    $width = $quiet * 2;

    for ($i = 0, $len = strlen($encoded); $i < $len; $i++) {
        $ch = $encoded[$i];
        $pattern = $map[$ch] ?? $map['*'];

        for ($j = 0; $j < 9; $j++) {
            $w = ($pattern[$j] === 'w') ? $wide : $narrow;
            $isBar = ($j % 2 === 0);

            if ($isBar) {
                $svgParts[] = '<rect x="' . $x . '" y="0" width="' . $w . '" height="' . $barHeight . '" fill="#1f1f2e"/>';
            }

            $x += $w;
            $width += $w;
        }

        if ($i < $len - 1) {
            $x += $gap;
            $width += $gap;
        }
    }

    $textY = $barHeight + 18;
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . ($barHeight + 28) . '" viewBox="0 0 ' . $width . ' ' . ($barHeight + 28) . '">'
        . '<rect width="100%" height="100%" fill="#ffffff"/>'
        . implode('', $svgParts)
        . '<text x="' . ($width / 2) . '" y="' . $textY . '" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="#666">'
        . htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
        . '</text></svg>';

    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

if (!function_exists('kyazzDocNumber')) {
    function kyazzDocNumber(PDO $pdo, array $user, string $type): string
    {
        // Example:
        // AU + KZ + INV + 0001 => aukzinv0001
        // AU + KZ + PO  + 0001 => aukzpo0001

        $initials = strtoupper(trim((string)($user["initials"] ?? "")));

        if ($initials === "") {
            $initials = initialsFromName((string)($user["full_name"] ?? ""));
        }

        $lettersOnly = preg_replace('/[^A-Z]/', '', $initials);
        $initial2 = strtolower(substr((string)$lettersOnly, 0, 2));

        if ($initial2 === "") {
            $initial2 = "xx";
        }

        $docCode = ($type === "purchase_order") ? "po" : "inv";
        $prefix = $initial2 . "kz" . $docCode;

        $table = ($type === "purchase_order") ? "purchase_orders" : "invoices";
        $column = ($type === "purchase_order") ? "po_number" : "invoice_number";

        $stmt = $pdo->prepare(
            "SELECT {$column}
             FROM {$table}
             WHERE {$column} LIKE :prefix
             ORDER BY id DESC
             LIMIT 1"
        );
        $stmt->execute([
            ":prefix" => $prefix . "%"
        ]);

        $last = (string)($stmt->fetchColumn() ?: "");
        $next = 1;

        if ($last !== "" && preg_match('/^' . preg_quote($prefix, '/') . '(\d{4})$/', $last, $m)) {
            $next = ((int)$m[1]) + 1;
        }

        return $prefix . str_pad((string)$next, 4, "0", STR_PAD_LEFT);
    }
}

if (!function_exists('code39DataUri')) {
    function code39DataUri(string $text, int $barHeight = 60): string
    {
        $map = [
            '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
            '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
            '8' => 'wnnwnnwnn', '9' => 'nnwwnwnnn',
            'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw', 'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw',
            'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn', 'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn',
            'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
            'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
            'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
            'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn',
            'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw', 'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw',
            'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
            '-' => 'nwnnnnwnw', '.' => 'wwnnnnwnn', ' ' => 'nwwnnnwnn', '$' => 'nwnwnwnnn',
            '/' => 'nwnwnnnwn', '+' => 'nwnnnwnwn', '%' => 'nnnwnwnwn', '*' => 'nwnnwnwnn'
        ];

        $text = strtoupper(trim($text));
        $text = preg_replace('/[^0-9A-Z\-\.\ \$\/\+\%]/', '', $text);
        $encoded = '*' . $text . '*';

        $narrow = 2;
        $wide = 5;
        $gap = 2;
        $quiet = 10;
        $x = $quiet;
        $svgParts = [];
        $width = $quiet * 2;

        for ($i = 0, $len = strlen($encoded); $i < $len; $i++) {
            $ch = $encoded[$i];
            $pattern = $map[$ch] ?? $map['*'];

            for ($j = 0; $j < 9; $j++) {
                $w = ($pattern[$j] === 'w') ? $wide : $narrow;
                $isBar = ($j % 2 === 0);

                if ($isBar) {
                    $svgParts[] = '<rect x="' . $x . '" y="0" width="' . $w . '" height="' . $barHeight . '" fill="#1f1f2e"/>';
                }

                $x += $w;
                $width += $w;
            }

            if ($i < $len - 1) {
                $x += $gap;
                $width += $gap;
            }
        }

        $textY = $barHeight + 18;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . ($barHeight + 28) . '" viewBox="0 0 ' . $width . ' ' . ($barHeight + 28) . '">'
            . '<rect width="100%" height="100%" fill="#ffffff"/>'
            . implode('', $svgParts)
            . '<text x="' . ($width / 2) . '" y="' . $textY . '" text-anchor="middle" font-family="Arial, sans-serif" font-size="14" fill="#666">'
            . htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
            . '</text></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}