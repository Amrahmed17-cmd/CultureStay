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
require_once __DIR__ . '/../include/header.php';

// one input with label and error
function profileField($name, $label, $value, $max, $required = false)
{
    $error = getError($name);
    echo '<div class="mb-3">';
    echo '<label for="' . e($name) . '" class="form-label">' . e($label) . '</label>';
    echo '<input type="text" id="' . e($name) . '" name="' . e($name) . '" class="form-control' . ($error ? ' is-invalid' : '') . '" value="' . e(old($name, $value)) . '" maxlength="' . (int)$max . '"' . ($required ? ' required' : '') . '>';
    echo '<div class="invalid-feedback">' . e($error) . '</div>';
    echo '</div>';
}
?>

<div class="cs-page-head">
    <h1 class="h2 mb-0">My profile</h1>
    <a class="btn btn-outline-primary btn-sm" href="<?= e(url('views/profile_public.php?id=' . currentUserId())) ?>">View public profile</a>
</div>

<div class="row g-4">
    <!-- Account -->
    <div class="<?= currentRole() == 'traveler' ? 'col-lg-5' : 'col-lg-7' ?>">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Account</h2>
                <div class="d-flex align-items-center mb-4">
                    <img src="<?= e(avatarImage($user['profile_image'] ?? '')) ?>" alt="Profile photo" class="cs-avatar cs-avatar-lg me-3">
                    <div>
                        <strong><?= e($user['full_name'] ?? '') ?></strong>
                        <div class="small text-muted"><?= e(ucfirst(currentRole())) ?> · <?= e($user['email'] ?? '') ?></div>
                    </div>
                </div>

                <form action="<?= e(url('controllers/ProfileController.php')) ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_account">
                    <?php profileField('full_name', 'Full name', $user['full_name'] ?? '', 100, true); ?>
                    <?php profileField('phone', 'Phone', $user['phone'] ?? '', 30); ?>
                    <div class="mb-4">
                        <label for="profile_image" class="form-label">Profile photo</label>
                        <input type="file" id="profile_image" name="profile_image" class="form-control <?= getError('profile_image') ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp">
                        <div class="invalid-feedback"><?= e(getError('profile_image')) ?></div>
                        <div class="form-text">JPG, PNG or WEBP, up to 2 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save account</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Traveler details or link to host profile -->
    <div class="<?= currentRole() == 'traveler' ? 'col-lg-7' : 'col-lg-5' ?>">
        <?php if (currentRole() == 'traveler'): ?>
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">About me as a traveler</h2>
                    <form action="<?= e(url('controllers/ProfileController.php')) ?>" method="post">
                        <input type="hidden" name="action" value="save_traveler_profile">
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea id="bio" name="bio" class="form-control" rows="3"><?= e(old('bio', $travelerProfile['bio'] ?? '')) ?></textarea>
                        </div>
                        <?php profileField('skills', 'Skills I can share', $travelerProfile['skills'] ?? '', 255, true); ?>
                        <?php profileField('interests', 'Interests', $travelerProfile['interests'] ?? '', 255); ?>
                        <div class="row">
                            <div class="col-md-6"><?php profileField('languages', 'Languages', $travelerProfile['languages'] ?? '', 255); ?></div>
                            <div class="col-md-6"><?php profileField('country', 'Country', $travelerProfile['country'] ?? '', 100); ?></div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save traveler profile</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5">Host details</h2>
                    <p class="text-muted">Your bio, languages and city are on your host profile.</p>
                    <a class="btn btn-outline-primary" href="<?= e(url('views/host_profile_form.php')) ?>">Edit host profile</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
clearFormState();
require_once __DIR__ . '/../include/footer.php';
?>
