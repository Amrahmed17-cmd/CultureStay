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
?>
<h1><?php echo e($pageTitle); ?></h1><div class="alert alert-info">Saving sends the listing to the admin for approval.</div>
<form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" enctype="multipart/form-data" class="card p-4">
<input type="hidden" name="action" value="<?php echo $isEdit?'update':'create'; ?>"><input type="hidden" name="stay_id" value="<?php echo e($id); ?>">
<?php $fields=array('title'=>'Title','description'=>'Description','country'=>'Country','city'=>'City','language'=>'Language','conditions'=>'Conditions','tasks_required'=>'Tasks required'); foreach ($fields as $key=>$label) { ?><div class="mb-3"><label class="form-label"><?php echo e($label); ?></label><?php if ($key=='description'||$key=='conditions'||$key=='tasks_required') { ?><textarea name="<?php echo e($key); ?>" class="form-control" rows="3"><?php echo stayValue($key,$stay); ?></textarea><?php } else { ?><input name="<?php echo e($key); ?>" class="form-control" value="<?php echo stayValue($key,$stay); ?>"><?php } ?><div class="text-danger"><?php echo e(getError($key)); ?></div></div><?php } ?>
<div class="mb-3"><label class="form-label">Maximum guests</label><select name="max_guests" class="form-select"><?php for($i=1;$i<=10;$i++){ ?><option value="<?php echo $i; ?>" <?php echo old('max_guests',$stay['max_guests'] ?? 1)==$i?'selected':''; ?>><?php echo $i; ?></option><?php } ?></select><div class="text-danger"><?php echo e(getError('max_guests')); ?></div></div>
<div class="mb-3"><label class="form-label">Cover photo</label><input type="file" name="main_image" class="form-control" accept="image/*"></div>
<?php if ($isEdit && !empty($stay['main_image'])) { ?><img src="<?php echo e(url($stay['main_image'])); ?>" width="160" alt="Current cover" class="mb-3"><?php } ?>
<button class="btn btn-primary">Save listing</button></form>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
