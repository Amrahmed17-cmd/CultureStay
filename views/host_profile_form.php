<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/HostProfile.php';
requireRole('host');
$pageTitle = 'Host profile';
$profile = (new HostProfile())->findByUser(currentUserId());
require_once __DIR__ . '/../include/header.php';
?>
<h1>Host profile</h1>
<form action="<?php echo e(url('controllers/HostProfileController.php')); ?>" method="post" class="card p-4">
<input type="hidden" name="action" value="save">
<div class="mb-3"><label class="form-label">About you</label><textarea name="bio" class="form-control" rows="4"><?php echo e(old('bio', $profile['bio'] ?? '')); ?></textarea></div>
<div class="mb-3"><label class="form-label">Languages (Arabic, English)</label><input name="languages" class="form-control" value="<?php echo e(old('languages', $profile['languages'] ?? '')); ?>"><div class="text-danger"><?php echo e(getError('languages')); ?></div></div>
<div class="mb-3"><label class="form-label">Country</label><input name="country" class="form-control" value="<?php echo e(old('country', $profile['country'] ?? '')); ?>"><div class="text-danger"><?php echo e(getError('country')); ?></div></div>
<div class="mb-3"><label class="form-label">City</label><input name="city" class="form-control" value="<?php echo e(old('city', $profile['city'] ?? '')); ?>"><div class="text-danger"><?php echo e(getError('city')); ?></div></div>
<button class="btn btn-primary">Save profile</button></form>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
