<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/HostProfile.php';
requireRole('host');
$pageTitle = 'Host profile';
$profile = (new HostProfile())->findByUser(currentUserId());
require_once __DIR__ . '/../include/header.php';

function hostField($name, $label, $value, $help = '')
{
    $error = getError($name);
    echo '<div class="mb-3">';
    echo '<label for="' . e($name) . '" class="form-label">' . e($label) . '</label>';
    echo '<input id="' . e($name) . '" name="' . e($name) . '" class="form-control' . ($error ? ' is-invalid' : '') . '" value="' . e(old($name, $value)) . '">';
    echo '<div class="invalid-feedback">' . e($error) . '</div>';
    if ($help) echo '<div class="form-text">' . e($help) . '</div>';
    echo '</div>';
}
?>
<div class="cs-narrow">
    <div class="cs-page-head">
        <div>
            <h1 class="h2 mb-1">Host profile</h1>
            <p class="text-muted mb-0">Travelers see this on your listings and public profile.</p>
        </div>
    </div>

    <form action="<?php echo e(url('controllers/HostProfileController.php')); ?>" method="post" class="card">
        <div class="card-body p-4">
            <input type="hidden" name="action" value="save">
            <div class="mb-3">
                <label for="bio" class="form-label">About you</label>
                <textarea id="bio" name="bio" class="form-control" rows="4" placeholder="Who you are, your home, what you enjoy sharing"><?php echo e(old('bio', $profile['bio'] ?? '')); ?></textarea>
            </div>
            <?php hostField('languages', 'Languages you speak', $profile['languages'] ?? '', 'Separate with commas, for example: Arabic, English'); ?>
            <div class="row">
                <div class="col-md-6"><?php hostField('country', 'Country', $profile['country'] ?? ''); ?></div>
                <div class="col-md-6"><?php hostField('city', 'City', $profile['city'] ?? ''); ?></div>
            </div>
            <button class="btn btn-primary">Save profile</button>
        </div>
    </form>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
