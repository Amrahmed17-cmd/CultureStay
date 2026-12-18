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
$role = old('role', $selectedRole);

// one text field with its label and error message
function registerField($name, $label, $type = 'text', $autocomplete = '')
{
    $error = getError($name);
    $value = ($type == 'password') ? '' : old($name);
    echo '<div class="mb-3">';
    echo '<label for="' . e($name) . '" class="form-label">' . e($label) . '</label>';
    echo '<input type="' . e($type) . '" id="' . e($name) . '" name="' . e($name) . '" class="form-control' . ($error != '' ? ' is-invalid' : '') . '" value="' . e($value) . '"' . ($autocomplete ? ' autocomplete="' . e($autocomplete) . '"' : '') . '>';
    echo '<div class="invalid-feedback">' . e($error) . '</div>';
    echo '</div>';
}

require_once __DIR__ . "/../include/header.php";
?>

<div class="cs-auth cs-auth-wide">
    <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 text-center mb-1">Create your account</h1>
            <p class="text-center text-muted mb-4">Join as a traveler or welcome guests as a host</p>

            <form action="<?php echo e(url('controllers/RegisterController.php')); ?>" method="post">
                <label class="form-label">I want to</label>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role-traveler" value="traveler" <?php echo $role == 'traveler' ? 'checked' : ''; ?>>
                        <label class="btn btn-outline-primary w-100 cs-role" for="role-traveler"><strong>Travel</strong><span>Find a host</span></label>
                    </div>
                    <div class="col-6">
                        <input type="radio" class="btn-check" name="role" id="role-host" value="host" <?php echo $role == 'host' ? 'checked' : ''; ?>>
                        <label class="btn btn-outline-primary w-100 cs-role" for="role-host"><strong>Host</strong><span>Share my home</span></label>
                    </div>
                </div>
                <div class="text-danger small mb-2"><?php echo e(getError('role')); ?></div>

                <?php registerField('full_name', 'Full name', 'text', 'name'); ?>
                <?php registerField('email', 'Email', 'email', 'email'); ?>
                <?php registerField('phone', 'Phone (optional)', 'text', 'tel'); ?>
                <div class="row">
                    <div class="col-md-6"><?php registerField('password', 'Password', 'password', 'new-password'); ?></div>
                    <div class="col-md-6"><?php registerField('password_confirm', 'Confirm password', 'password', 'new-password'); ?></div>
                </div>
                <p class="form-text mt-0 mb-4">At least 8 characters.</p>

                <button type="submit" class="btn btn-primary w-100">Create account</button>
            </form>

            <p class="text-center small mt-4 mb-0">Already have an account? <a href="<?php echo e(url('views/auth_login.php')); ?>">Log in</a></p>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . "/../include/footer.php";
clearFormState();
?>
