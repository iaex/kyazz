<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/users/signin.php");
}

try {
    verifyCsrfToken(requestString("_csrf", "", 64));
} catch (Throwable $e) {
    redirect("/modules/users/signin.php?error=csrf");
}

$email = normalizeEmail(requestString("email", "", 120));
$password = (string)requestValue("password");

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    redirect("/modules/users/signin.php?error=1");
}

$select = [
    "id",
    "full_name",
    "employee_code",
    "email",
    "password_hash"
];

if (dbHasColumn($pdo, "users", "initials")) {
    $select[] = "initials";
}
if (dbHasColumn($pdo, "users", "role")) {
    $select[] = "role";
}
if (dbHasColumn($pdo, "users", "is_active")) {
    $select[] = "is_active";
}

$sql = "SELECT " . implode(", ", $select) . " FROM users WHERE email = :email LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([":email" => $email]);
$user = $stmt->fetch();

if (!$user) {
    redirect("/modules/users/signin.php?error=1");
}

$stored = (string)($user["password_hash"] ?? "");
$looksHashed = str_starts_with($stored, "$2y$") || str_starts_with($stored, "$argon2");
$ok = $looksHashed ? password_verify($password, $stored) : hash_equals($stored, $password);

if (!$ok) {
    redirect("/modules/users/signin.php?error=1");
}

$isActive = array_key_exists("is_active", $user) ? (int)$user["is_active"] : 1;
if ($isActive !== 1) {
    redirect("/modules/users/signin.php?error=inactive");
}

if (empty($user["initials"])) {
    $user["initials"] = initialsFromName((string)($user["full_name"] ?? ""));
}

if (!isset($user["role"]) || trim((string)$user["role"]) === "") {
    $user["role"] = "user";
}

if (!$looksHashed) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $up = $pdo->prepare("UPDATE users SET password_hash = :hash WHERE id = :id");
    $up->execute([
        ":hash" => $newHash,
        ":id" => (int)$user["id"],
    ]);
}

session_regenerate_id(true);

unset($user["password_hash"]);
$_SESSION["user"] = $user;

$intended = (string)($_SESSION["intended_url"] ?? "");
unset($_SESSION["intended_url"]);

if ($intended !== "") {
    header("Location: " . $intended);
    exit;
}

redirect("/dashboard.php");