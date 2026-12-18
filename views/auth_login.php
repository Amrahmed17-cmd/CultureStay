<?php
require_once __DIR__ . '/../include/auth.php';

if (isLoggedIn()) {
    redirect(roleHome(currentRole()));
}

$pageTitle = "Login";
$returnTo = isset($_GET['return_to']) ? $_GET['return_to'] : '';
require_once __DIR__ . '/../include/header.php';
?>

<div class="cs-auth">
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 text-center mb-1">Welcome back</h1>
            <p class="text-center text-muted mb-4">Log in to your CultureStay account</p>

            <form action="<?php echo e(url('controllers/LoginController.php')); ?>" method="post">
                <input type="hidden" name="return_to" value="<?php echo e($returnTo); ?>">

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" autocomplete="email" required autofocus>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Log in</button>
            </form>

            <p class="text-center small mt-4 mb-0">No account yet? <a href="<?php echo e(url('views/auth_register.php')); ?>">Create one</a></p>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/../include/footer.php';
clearFormState();
?>
