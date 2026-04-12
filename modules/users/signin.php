<?php
declare(strict_types=1);

require_once __DIR__ . "/../../includes/functions.php";

if (currentUser()) {
    redirect("/dashboard.php");
}

$errorCode = (string)($_GET["error"] ?? "");
$error = "";

switch ($errorCode) {
    case "1":
        $error = "Invalid email or password.";
        break;
    case "inactive":
        $error = "Your account is inactive. Please contact an administrator.";
        break;
    case "csrf":
        $error = "Your session expired. Please try signing in again.";
        break;
    default:
        $error = "";
}
?>
<!doctype html>
<html class="fixed">
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="KYAZZ || iaevan" />
    <meta name="description" content="Kyazz Admin - Sign In">
    <meta name="author" content="iaevan.com">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="../../vendor/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="../../vendor/animate/animate.compat.css">
    <link rel="stylesheet" href="../../vendor/font-awesome/css/all.min.css" />
    <link rel="stylesheet" href="../../vendor/boxicons/css/boxicons.min.css" />
    <link rel="stylesheet" href="../../vendor/magnific-popup/magnific-popup.css" />
    <link rel="stylesheet" href="../../vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
    <link rel="stylesheet" href="../../css/theme.css" />
    <link rel="stylesheet" href="../../css/skins/default.css" />
    <link rel="stylesheet" href="../../css/custom.css">
    <script src="../../vendor/modernizr/modernizr.js"></script>
</head>
<body>
<section class="body-sign">
    <div class="center-sign">
        <a href="<?= BASE_URL ?>/index.php" class="logo float-start">
            <img src="../../img/logo-kyazz.jpg" height="70" alt="Kyazz Admin" />
        </a>

        <div class="panel card-sign">
            <div class="card-title-sign mt-3 text-end">
                <h2 class="title text-uppercase font-weight-bold m-0">
                    <i class="bx bx-user-circle me-1 text-6 position-relative top-5"></i>
                    Sign In
                </h2>
            </div>

            <div class="card-body">
                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/modules/auth/login_process.php" method="post" autocomplete="off">
                    <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

                    <div class="form-group mb-3">
                        <label>Email</label>
                        <div class="input-group">
                            <input name="email" type="email" class="form-control form-control-lg" required />
                            <span class="input-group-text">
                                <i class="bx bx-envelope text-4"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <div class="clearfix">
                            <label class="float-start">Password</label>
                        </div>
                        <div class="input-group">
                            <input name="password" type="password" class="form-control form-control-lg" required />
                            <span class="input-group-text">
                                <i class="bx bx-lock text-4"></i>
                            </span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-8">
                            <div class="checkbox-custom checkbox-default">
                                <input id="RememberMe" name="rememberme" type="checkbox"/>
                                <label for="RememberMe">Remember Me</label>
                            </div>
                        </div>
                        <div class="col-sm-4 text-end">
                            <button type="submit" class="btn btn-primary mt-2">Sign In</button>
                        </div>
                    </div>

                    <span class="mt-3 mb-3 line-thru text-center text-uppercase">
                        <span>or</span>
                    </span>

                    <p class="text-center">
                        Don&apos;t have an account yet?
                        <a href="<?= BASE_URL ?>/modules/users/signup.php">Sign Up!</a>
                    </p>
                </form>
            </div>
        </div>

        <p class="text-center text-muted mt-3 mb-3">&copy; Copyright 2026. All Rights Reserved.</p>
    </div>
</section>

<script src="../../vendor/jquery/jquery.js"></script>
<script src="../../vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
<script src="../../vendor/popper/umd/popper.min.js"></script>
<script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
<script src="../../vendor/common/common.js"></script>
<script src="../../vendor/nanoscroller/nanoscroller.js"></script>
<script src="../../vendor/magnific-popup/jquery.magnific-popup.js"></script>
<script src="../../vendor/jquery-placeholder/jquery.placeholder.js"></script>
<script src="../../js/theme.js"></script>
<script src="../../js/custom.js"></script>
<script src="../../js/theme.init.js"></script>
</body>
</html>