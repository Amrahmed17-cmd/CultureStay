<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/StayImage.php';
requireRole('host');
if (!currentHostProfileId()) { setFlash('warning','Create your host profile first.'); redirect('views/host_profile_form.php'); }
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$stay=null; $isEdit=false; $images=array();
if ($id) { $stay=(new Stay())->findById($id); if (!$stay || !(new Stay())->isOwnedBy($id,currentHostProfileId())) { setFlash('danger','You cannot edit this listing.'); redirect('views/host_dashboard.php'); } $isEdit=true;
    if (defined('STAY_IMAGE_GALLERY_ENABLED') && STAY_IMAGE_GALLERY_ENABLED) $images=(new StayImage())->getByStay($id); }
$pageTitle=$isEdit?'Edit stay':'Add a stay';
require_once __DIR__ . '/../include/header.php';
function stayValue($key,$stay) { return e(old($key,$stay[$key] ?? '')); }

// one input or textarea with label and error
function stayField($key, $label, $stay, $textarea = false, $help = '')
{
    $error = getError($key);
    $class = 'form-control' . ($error ? ' is-invalid' : '');
    echo '<div class="mb-3">';
    echo '<label for="' . e($key) . '" class="form-label">' . e($label) . '</label>';
    if ($textarea) echo '<textarea id="' . e($key) . '" name="' . e($key) . '" class="' . $class . '" rows="4">' . stayValue($key, $stay) . '</textarea>';
    else echo '<input id="' . e($key) . '" name="' . e($key) . '" class="' . $class . '" value="' . stayValue($key, $stay) . '">';
    echo '<div class="invalid-feedback">' . e($error) . '</div>';
    if ($help) echo '<div class="form-text">' . e($help) . '</div>';
    echo '</div>';
}
?>
<div class="cs-page-head">
    <div>
        <h1 class="h2 mb-1"><?php echo e($pageTitle); ?></h1>
        <p class="text-muted mb-0">Saving sends the listing to the admin for approval.</p>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?php echo e(url('views/host_dashboard.php')); ?>">Back to dashboard</a>
</div>

<form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="<?php echo $isEdit?'update':'create'; ?>">
    <input type="hidden" name="stay_id" value="<?php echo e($id); ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4"><div class="card-body p-4">
                <h2 class="h5 mb-3">The place</h2>
                <?php stayField('title', 'Title', $stay, false, 'Short and clear, for example: Quiet room near the old city'); ?>
                <?php stayField('description', 'Description', $stay, true); ?>
                <div class="row">
                    <div class="col-md-6"><?php stayField('country', 'Country', $stay); ?></div>
                    <div class="col-md-6"><?php stayField('city', 'City', $stay); ?></div>
                </div>
            </div></div>

            <div class="card"><div class="card-body p-4">
                <h2 class="h5 mb-3">The exchange</h2>
                <?php stayField('conditions', 'House conditions', $stay, true, 'Rules guests should follow.'); ?>
                <?php stayField('tasks_required', 'Tasks required', $stay, true, 'What you would like the traveler to help with or share.'); ?>
            </div></div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-body p-4">
                <h2 class="h5 mb-3">Details</h2>
                <?php stayField('language', 'Language spoken', $stay); ?>
                <div class="mb-3">
                    <label for="max_guests" class="form-label">Maximum guests</label>
                    <select id="max_guests" name="max_guests" class="form-select <?php echo getError('max_guests') ? 'is-invalid' : ''; ?>">
                        <?php for($i=1;$i<=10;$i++){ ?><option value="<?php echo $i; ?>" <?php echo old('max_guests',$stay['max_guests'] ?? 1)==$i?'selected':''; ?>><?php echo $i; ?></option><?php } ?>
                    </select>
                    <div class="invalid-feedback"><?php echo e(getError('max_guests')); ?></div>
                </div>
            </div></div>

            <div class="card mb-4"><div class="card-body p-4">
                <h2 class="h5 mb-3">Cover photo</h2>
                <?php if ($isEdit) { ?><img src="<?php echo e(stayImage($stay)); ?>" alt="Current cover" class="img-fluid rounded mb-3"><?php } ?>
                <input type="file" id="main_image" name="main_image" class="form-control" accept="image/*" aria-label="Cover photo">
                <div class="form-text">JPG, PNG or WEBP, up to 2 MB.</div>
            </div></div>

            <button class="btn btn-primary w-100">Save listing</button>
        </div>
    </div>
</form>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
