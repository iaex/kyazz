<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/auth.php";
requireRole("admin");

$hasRole = dbHasColumn($pdo, "users", "role");
$hasActive = dbHasColumn($pdo, "users", "is_active");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrfToken(requestString("_csrf", "", 64));

    $targetId = requestInt("user_id", 0, 1);
    $role = requestString("role", "user", 20);
    $isActive = requestInt("is_active", 1, 0, 1);

    if ($targetId > 0) {
        $fields = [];
        $params = [":id" => $targetId];

        if ($hasRole) {
            $fields[] = "role = :role";
            $params[":role"] = in_array($role, ["admin", "user"], true) ? $role : "user";
        }

        if ($hasActive) {
            $fields[] = "is_active = :is_active";
            $params[":is_active"] = $isActive;
        }

        if ($fields) {
            $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
        }
    }

    redirect("/modules/users/list.php");
}

$q = trim((string)($_GET["q"] ?? ""));
$params = [];
$sql = "SELECT * FROM users";

if ($q !== "") {
    $sql .= " WHERE full_name LIKE :q OR email LIKE :q OR employee_code LIKE :q";
    $params[":q"] = "%" . $q . "%";
}

$sql .= " ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>
<?php include "../../include/head.php"; ?>
<?php include "../../include/header.php"; ?>
<?php include "../../include/sidebar.php"; ?>

<section role="main" class="content-body">
    <header class="page-header">
        <h2>Users</h2>
        <div class="right-wrapper text-end">
            <ol class="breadcrumbs">
                <li><a href="<?= BASE_URL ?>/index.php"><i class="bx bx-home-alt"></i></a></li>
                <li><span>Admin</span></li>
                <li><span>Users</span></li>
            </ol>
        </div>
    </header>

    <div class="row">
        <div class="col-lg-12">
            <section class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0">User Management</h4>
                        <a href="<?= BASE_URL ?>/modules/users/signup.php" class="btn btn-primary">Create User</a>
                    </div>

                    <form class="mb-3">
                        <div class="input-group">
                            <input name="q" class="form-control" value="<?= e($q) ?>" placeholder="Search by name, email, employee code">
                            <button class="btn btn-outline-primary">Search</button>
                            <?php if ($q !== ""): ?><a href="<?= BASE_URL ?>/modules/users/list.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Initials</th>
                                    <th>Email</th>
                                    <?php if ($hasRole): ?><th>Role</th><?php endif; ?>
                                    <?php if ($hasActive): ?><th>Status</th><?php endif; ?>
                                    <th style="width:220px;">Save</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($users as $row): ?>
                                <tr>
                                    <td><?= e((string)$row["full_name"]) ?></td>
                                    <td><?= e((string)$row["employee_code"]) ?></td>
                                    <td><?= e((string)($row["initials"] ?? "")) ?></td>
                                    <td><?= e((string)$row["email"]) ?></td>

                                    <form method="POST">
                                        <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="user_id" value="<?= (int)$row["id"] ?>">

                                        <?php if ($hasRole): ?>
                                            <td>
                                                <select name="role" class="form-select form-select-sm">
                                                    <option value="user" <?= (($row["role"] ?? "user") === "user") ? "selected" : "" ?>>user</option>
                                                    <option value="admin" <?= (($row["role"] ?? "") === "admin") ? "selected" : "" ?>>admin</option>
                                                </select>
                                            </td>
                                        <?php endif; ?>

                                        <?php if ($hasActive): ?>
                                            <td>
                                                <select name="is_active" class="form-select form-select-sm">
                                                    <option value="1" <?= ((int)($row["is_active"] ?? 1) === 1) ? "selected" : "" ?>>Active</option>
                                                    <option value="0" <?= ((int)($row["is_active"] ?? 1) === 0) ? "selected" : "" ?>>Inactive</option>
                                                </select>
                                            </td>
                                        <?php endif; ?>

                                        <td>
                                            <button class="btn btn-sm btn-success">Update</button>
                                            <a href="<?= BASE_URL ?>/modules/users/user-profile.php" class="btn btn-sm btn-outline-secondary">Profile</a>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (!$users): ?>
                                <tr><td colspan="7" class="text-center text-muted">No users found.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php if (file_exists(__DIR__ . "/../../include/sidebar-right.php")) include __DIR__ . "/../../include/sidebar-right.php"; ?>
</section>

<?php if (file_exists(__DIR__ . "/../../include/footer.php")) include __DIR__ . "/../../include/footer.php"; ?>