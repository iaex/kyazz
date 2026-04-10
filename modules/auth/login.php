<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/functions.php";

if (currentUser()) {
    redirect("/dashboard.php");
}

$error = "";
if (isset($_GET["error"]) && $_GET["error"] === "1") {
    $error = "Invalid credentials.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Sign In</h4>
                        <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/modules/auth/register.php">Register</a>
                    </div>

                    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

                    <form method="POST" action="<?= BASE_URL ?>/modules/auth/login_process.php" autocomplete="off">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

