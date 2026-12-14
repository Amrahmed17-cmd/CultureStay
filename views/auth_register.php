<?php
require_once __DIR__ . "/../include/auth.php";

if (isLoggedIn()) {
    redirect(roleHome(currentRole()));
}

$pageTitle = "Create account";
$selectedRole = isset($_GET['role']) ? $_GET['role'] : "traveler";
if ($selectedRole != 'host' && $selectedRole != 'traveler'){
    $selectedRole = "traveler";
}
$headerFile = __DIR__ . "/../include/header.php";
$footerFile = __DIR__ . "/../include/footer.php";

if (file_exists($headerFile)) {
    require_once $headerFile;
} else {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>' . e($pageTitle) . '</title>';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body>';
}
?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-center mb-4">Create account</h2>
                    <?php showFlash(); ?>
                    <form action="<?php echo e(url('controllers/RegisterController.php')); ?>" method="post">
                        <div class="form-group mb-3">
                            <label>Full name</label>
                            <input type="text" name="full_name" class="form-control <?php echo getError('full_name') != '' ? 'is-invalid' : ''; ?>" value="<?php echo e(old('full_name')); ?>">
                            <div class="invalid-feedback"><?php echo e(getError('full_name')); ?></div>
                        </div>

                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control <?php echo getError('email') != '' ? 'is-invalid' : ''; ?>" value="<?php echo e(old('email')); ?>">
                            <div class="invalid-feedback"><?php echo e(getError('email')); ?></div>
                        </div>

                        <div class="form-group mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control <?php echo getError('phone') != '' ? 'is-invalid' : ''; ?>" value="<?php echo e(old('phone')); ?>">
                            <div class="invalid-feedback"><?php echo e(getError('phone')); ?></div>
                        </div>

                        <div class="form-group mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control <?php echo getError('password') != '' ? 'is-invalid' : ''; ?>">
                            <div class="invalid-feedback"><?php echo e(getError('password')); ?></div>
                        </div>

                        <div class="form-group mb-3">
                            <label>Confirm password</label>
                            <input type="password" name="password_confirm" class="form-control <?php echo getError('password_confirm') != '' ? 'is-invalid' : ''; ?>">
                            <div class="invalid-feedback"><?php echo e(getError('password_confirm')); ?></div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="d-block">Account type</label>
                            <div class="form-check">
                                <input type="radio" name="role" value="traveler" class="form-check-input" <?php echo old('role', $selectedRole) == 'traveler' ? 'checked' : ''; ?>>
                                <label class="form-check-label">Traveler</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="role" value="host" class="form-check-input" <?php echo old('role', $selectedRole) == 'host' ? 'checked' : ''; ?>>
                                <label class="form-check-label">Host</label>
                            </div>
                            <div class="text-danger"><?php echo e(getError('role')); ?></div>
                        </div>

                        <input type="submit" value="Create account" class="btn btn-primary w-100">
                    </form>
                    <p class="text-center mt-3">Already have an account? <a href="<?php echo e(url('views/auth_login.php')); ?>">Log in</a></p>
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