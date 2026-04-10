<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/functions.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("/modules/auth/login.php");
}

verifyCsrfToken(requestString("_csrf", "", 64));

$email = normalizeEmail(requestString("email", "", 120));
$password = (string)requestValue("password");

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    redirect("/modules/auth/login.php?error=1");
}

$stmt = $pdo->prepare("SELECT id, full_name, employee_code, email, password_hash FROM users WHERE email = :email LIMIT 1");
$stmt->execute([":email" => $email]);
$user = $stmt->fetch();

$stored = (string)($user["password_hash"] ?? "");

if (!$user) {
    redirect("/modules/auth/login.php?error=1");
}

// Backward-compatible: if DB has a plaintext password in `password_hash`, allow once and upgrade.
$looksHashed = str_starts_with($stored, "$2y$") || str_starts_with($stored, "$argon2");
$ok = $looksHashed ? password_verify($password, $stored) : hash_equals($stored, $password);

if (!$ok) {
    redirect("/modules/auth/login.php?error=1");
}

// Ensure session always has the required prefix fields.
$user["employee_code"] = strtoupper((string)($user["employee_code"] ?? ""));
if (!array_key_exists("initials", $user) || trim((string)$user["initials"]) === "") {
    $user["initials"] = initialsFromName((string)($user["full_name"] ?? ""));
}

if (!$looksHashed) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $up = $pdo->prepare("UPDATE users SET password_hash = :hash WHERE id = :id");
    $up->execute([":hash" => $newHash, ":id" => (int)$user["id"]]);
}

// Prevent session fixation
session_regenerate_id(true);

unset($user["password_hash"]);
$_SESSION["user"] = $user;

redirect("/dashboard.php");

