<?php
require_once __DIR__ . '/../include/auth.php';

if (isLoggedIn()) {
    redirect(roleHome(currentRole()));
}

$pageTitle = "Login";
$returnTo = isset($_GET['return_to']) ? $_GET['return_to'] : '';
$headerFile = __DIR__ . '/../include/header.php';
$footerFile = __DIR__ . '/../include/footer.php';

if (file_exists($headerFile)) {
    require_once $headerFile;
} else {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>' . e($pageTitle) . '</title>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body>';
}
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-center mb-4">Log in</h2>
                    <?php showFlash(); ?>
                    <form action="<?php echo e(url('controllers/LoginController.php')); ?>" method="post">
                        <input type="hidden" name="return_to" value="<?php echo e($returnTo); ?>">

                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <input type="submit" value="Log in" class="btn btn-primary w-100">
                    </form>
                    <p class="text-center mt-3">No account? <a href="<?php echo e(url('views/auth_register.php')); ?>">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (file_exists($footerFile)) {
    require_once $footerFile;
} else {
    echo '</body></html>';
}
clearFormState();
?>