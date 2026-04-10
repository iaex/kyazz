<?php
declare(strict_types=1);

// SMTP configuration (set these for production)
define("MAIL_HOST", getenv("MAIL_HOST") ?: "smtp.example.com");
define("MAIL_PORT", (int)(getenv("MAIL_PORT") ?: 587));
define("MAIL_USERNAME", getenv("MAIL_USERNAME") ?: "user@example.com");
define("MAIL_PASSWORD", getenv("MAIL_PASSWORD") ?: "change-me");
define("MAIL_ENCRYPTION", getenv("MAIL_ENCRYPTION") ?: "tls"); // tls|ssl

define("MAIL_FROM_EMAIL", getenv("MAIL_FROM_EMAIL") ?: "no-reply@kyazz.com");
define("MAIL_FROM_NAME", getenv("MAIL_FROM_NAME") ?: APP_NAME);
