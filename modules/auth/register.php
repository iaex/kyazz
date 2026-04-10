<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/functions.php";

if (currentUser()) {
    redirect("/dashboard.php");
}

$errors = [];
$old = [
    "name" => "",
    "employee_code" => "",
    "initials" => "",
    "email" => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrfToken(requestString("_csrf", "", 64));

    $old["name"] = clampText((string)requestString("name", "", 120), 120);
    $old["employee_code"] = strtoupper(requestString("employee_code", "", 20));
    $old["initials"] = strtoupper(requestString("initials", "", 10));
    $old["email"] = normalizeEmail(requestString("email", "", 120));
    $password = (string)requestValue("password");

    if ($old["name"] === "" || mb_strlen($old["name"]) < 2) {
        $errors[] = "Name is required (min 2 chars).";
    }
    if (!preg_match("/^[A-Z0-9]{2,20}$/", $old["employee_code"])) {
        $errors[] = "Employee code must be 2-20 chars (A-Z, 0-9).";
    }
    if (!preg_match("/^[A-Z]{1,10}$/", $old["initials"])) {
        $errors[] = "Initials must be 1-10 letters (A-Z).";
    }
    if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    if (!$errors) {
        // Unique checks (email + employee code)
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email OR employee_code = :employee_code LIMIT 1");
        $check->execute([
            ":email" => $old["email"],
            ":employee_code" => $old["employee_code"],
        ]);
        if ($check->fetch()) {
            $errors[] = "Email or employee code already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Code-only refactor: keep schema as-is. If `initials` column exists, store it; otherwise omit.
            if (dbHasColumn($pdo, "users", "initials")) {
                $stmt = $pdo->prepare(
                    "INSERT INTO users (full_name, employee_code, initials, email, password_hash)
                     VALUES (:full_name, :employee_code, :initials, :email, :password_hash)"
                );
                $stmt->execute([
                    ":full_name" => $old["name"],
                    ":employee_code" => $old["employee_code"],
                    ":initials" => $old["initials"],
                    ":email" => $old["email"],
                    ":password_hash" => $hash,
                ]);
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO users (full_name, employee_code, email, password_hash)
                     VALUES (:full_name, :employee_code, :email, :password_hash)"
                );
                $stmt->execute([
                    ":full_name" => $old["name"],
                    ":employee_code" => $old["employee_code"],
                    ":email" => $old["email"],
                    ":password_hash" => $hash,
                ]);
            }

            redirect("/modules/auth/login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">Create Account</h4>
                        <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>/modules/auth/login.php">Login</a>
                    </div>

                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

                        <div class="mb-3">
                            <label class="form-label">Full name</label>
                            <input class="form-control" name="name" value="<?= e($old["name"]) ?>" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee code</label>
                                <input class="form-control" name="employee_code" value="<?= e($old["employee_code"]) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Initials</label>
                                <input class="form-control" name="initials" value="<?= e($old["initials"]) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= e($old["email"]) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" minlength="8" required>
                            <div class="form-text">Min 8 characters.</div>
                        </div>
                        <button class="btn btn-primary w-100">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

