<?php
declare(strict_types=1);

// Global error + exception handling for consistent UX.
$debug = defined("APP_DEBUG") ? APP_DEBUG : false;

set_error_handler(function (int $severity, string $message, string $file, int $line) use ($debug) {
    // Respect current error reporting configuration.
    $code = 500;
    http_response_code($code);

    if ($debug) {
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, "UTF-8");
        $safeFile = htmlspecialchars($file, ENT_QUOTES, "UTF-8");
        echo "<h1>Application Error</h1>";
        echo "<p><strong>Severity:</strong> {$severity}</p>";
        echo "<p><strong>Message:</strong> {$safeMessage}</p>";
        echo "<p><strong>Location:</strong> {$safeFile}:{$line}</p>";
    } else {
        echo "An unexpected error occurred.";
    }
    exit;
});

set_exception_handler(function (Throwable $e) use ($debug) {
    $status = 500;
    $code = $e->getCode();
    if (is_int($code) && $code >= 400 && $code < 600) {
        $status = $code;
    }

    http_response_code($status);

    if ($debug) {
        $safeMessage = htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8");
        $safeFile = htmlspecialchars($e->getFile(), ENT_QUOTES, "UTF-8");
        echo "<h1>Unhandled Exception</h1>";
        echo "<p><strong>Message:</strong> {$safeMessage}</p>";
        echo "<p><strong>Location:</strong> {$safeFile}:{$e->getLine()}</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString(), ENT_QUOTES, "UTF-8") . "</pre>";
    } else {
        echo "An unexpected error occurred.";
    }
    exit;
});

