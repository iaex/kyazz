<?php
declare(strict_types=1);

// Enable error details early so debugging is straightforward.
$debug = false;
if (isset($_SERVER["APP_DEBUG"]) && is_string($_SERVER["APP_DEBUG"])) {
    $debug = $_SERVER["APP_DEBUG"] === "1";
} else {
    $env = getenv("APP_DEBUG");
    $debug = is_string($env) && $env === "1";
}

define("APP_DEBUG", $debug);

error_reporting(E_ALL);
ini_set("log_errors", "1");
ini_set("display_errors", $debug ? "1" : "0");
ini_set("display_startup_errors", $debug ? "1" : "0");

// Start session with hardened cookies (best-effort; depends on server + HTTPS)
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        || (isset($_SERVER["SERVER_PORT"]) && (int)$_SERVER["SERVER_PORT"] === 443);

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => $isHttps,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}

// Load configuration constants and DB handle
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/mail.php";

// Register global error/exception handlers
require_once __DIR__ . "/errors.php";

// Load configuration constants and DB handle
require_once __DIR__ . "/../config/db.php";

