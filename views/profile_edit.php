<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/TravelerProfile.php';

requireLogin();

$userModel = new User();
$user = $userModel->findById(currentUserId());
$travelerProfile = null;

if (currentRole() == 'traveler') {
    $profileModel = new TravelerProfile();
    $travelerProfile = $profileModel->findByUser(currentUserId());
}

$pageTitle = 'My profile';
$hasHeader = file_exists(__DIR__ . '/../include/header.php');
$hasFooter = file_exists(__DIR__ . '/../include/footer.php');

if ($hasHeader) {
    require_once __DIR__ . '/../include/header.php';
} else {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($pageTitle) . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '</head><body><main class="container py-5">';
}
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="mb-4">My profile</h1>
        <?php showFlash(); ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header"><h2 class="h5 mb-0">Account</h2></div>
            <div class="card-body">
                <?php if (!empty($user['profile_image'])): ?>
                    <img src="<?= e(url($user['profile_image'])) ?>" alt="Profile image" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover;">
                <?php else: ?>
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" style="width:100px;height:100px;">No image</div>
                <?php endif; ?>

                <form action="<?= e(url('controllers/ProfileController.php')) ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_account">
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="full_name" class="form-control <?= getError('full_name') ? 'is-invalid' : '' ?>" value="<?= e(old('full_name', $user['full_name'] ?? '')) ?>" maxlength="100" required>
                        <div class="invalid-feedback"><?= e(getError('full_name')) ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= e($user['email'] ?? '') ?>" readonly>
                        <div class="form-text">Email cannot be changed here.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control <?= getError('phone') ? 'is-invalid' : '' ?>" value="<?= e(old('phone', $user['phone'] ?? '')) ?>" maxlength="30">
                        <div class="invalid-feedback"><?= e(getError('phone')) ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Profile image</label>
                        <input type="file" name="profile_image" class="form-control <?= getError('profile_image') ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp">
                        <div class="invalid-feedback"><?= e(getError('profile_image')) ?></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save account</button>
                </form>
            </div>
        </div>

<?php if (currentRole() == 'traveler'): ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Traveler profile</h2></div>
        <div class="card-body">
            <form action="<?= e(url('controllers/ProfileController.php')) ?>" method="post">
                <input type="hidden" name="action" value="save_traveler_profile">
                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?= e(old('bio', $travelerProfile['bio'] ?? '')) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Skills</label>
                    <input type="text" name="skills" class="form-control <?= getError('skills') ? 'is-invalid' : '' ?>" value="<?= e(old('skills', $travelerProfile['skills'] ?? '')) ?>" maxlength="255" required>
                    <div class="invalid-feedback"><?= e(getError('skills')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Interests</label>
                    <input type="text" name="interests" class="form-control <?= getError('interests') ? 'is-invalid' : '' ?>" value="<?= e(old('interests', $travelerProfile['interests'] ?? '')) ?>" maxlength="255">
                    <div class="invalid-feedback"><?= e(getError('interests')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Languages</label>
                    <input type="text" name="languages" class="form-control <?= getError('languages') ? 'is-invalid' : '' ?>" value="<?= e(old('languages', $travelerProfile['languages'] ?? '')) ?>" maxlength="255">
                    <div class="invalid-feedback"><?= e(getError('languages')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control <?= getError('country') ? 'is-invalid' : '' ?>" value="<?= e(old('country', $travelerProfile['country'] ?? '')) ?>" maxlength="100">
                    <div class="invalid-feedback"><?= e(getError('country')) ?></div>
                </div>
                <button type="submit" class="btn btn-primary">Save traveler profile</button>
            </form>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">To edit your host information, open <a href="<?= e(url('views/host_profile_form.php')) ?>">Edit host profile</a>.</div>
<?php endif; ?>
    </div>
</div>

<?php
clearFormState();
if ($hasFooter) {
    require_once __DIR__ . '/../include/footer.php';
} else {
    echo '</main></body></html>';
}
?>