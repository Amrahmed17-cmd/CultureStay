<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
requireRole('admin');
$pageTitle='Listings to review'; $stays=(new Stay())->getPending();
require_once __DIR__ . '/../include/header.php';
?>
<h1>Listings to review</h1><div class="row">
<?php foreach($stays as $stay){ ?><div class="col-md-6 mb-4"><div class="card h-100"><img class="card-img-top" src="<?php echo e(url($stay['main_image']?:'assets/images/stay-placeholder.jpg')); ?>" alt="Stay"><div class="card-body"><h5><?php echo e($stay['title']); ?></h5><p>Host: <?php echo e($stay['host_name']); ?></p><p><?php echo e($stay['city'].' / '.$stay['country']); ?> · <?php echo e($stay['language']); ?></p><p><?php echo e(formatDate($stay['created_at'])); ?></p><a href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">Preview</a><form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" class="mt-3"><input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>"><button name="action" value="approve" class="btn btn-success">Approve</button> <button name="action" value="reject" class="btn btn-danger">Reject</button></form></div></div></div><?php } ?>
<?php if(empty($stays)){ ?><p>No listings waiting for review.</p><?php } ?></div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
