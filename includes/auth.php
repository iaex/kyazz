<?php
declare(strict_types=1);

require_once __DIR__ . "/functions.php";

function requireAuth(): void
{
    if (!currentUser()) {
        $_SESSION["intended_url"] = $_SERVER["REQUEST_URI"] ?? (BASE_URL . "/dashboard.php");
        redirect("/modules/users/signin.php");
    }
}

function requireRole(string ...$roles): void
{
    requireAuth();
    $user = currentUser();
    $role = strtolower((string)($user["role"] ?? "user"));

    $allowed = array_map(
        static fn(string $r): string => strtolower(trim($r)),
        $roles
    );

    if (!in_array($role, $allowed, true)) {
        http_response_code(403);
        exit("Forbidden");
    }
}

