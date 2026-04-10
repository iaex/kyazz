<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/functions.php";

// Keep backward compatibility: any old links to /dashboard.php
// are redirected to the new modules/dashboard/index.php.
redirect("/modules/dashboard/index.php");
