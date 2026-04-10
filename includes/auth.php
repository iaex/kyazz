<?php
declare(strict_types=1);

require_once __DIR__ . "/functions.php";

function requireAuth(): void
{
    if (!currentUser()) {
        redirect("/modules/auth/login.php");
    }
}
