<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
requireRole('host');
$pageTitle='Host dashboard';
$hostId=currentHostProfileId();
$stays=array(); $pendingRequests=0;
if ($hostId) $stays=(new Stay())->getByHost($hostId);
if ($hostId) { require_once __DIR__ . '/../models/StayRequest.php'; $requestModel = new StayRequest(); $pendingRequests=$requestModel->countPendingForHost($hostId); }
require_once __DIR__ . '/../include/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><h1>Host dashboard</h1><a class="btn btn-primary" href="<?php echo e(url('views/host_stay_form.php')); ?>">Add new stay</a></div>
<?php if (!$hostId) { ?><div class="alert alert-info"><p>Create your host profile before publishing a stay.</p><a class="btn btn-primary" href="<?php echo e(url('views/host_profile_form.php')); ?>">Create host profile</a></div><?php } else { ?>
<div class="row mb-4"><div class="col-md-3"><div class="card p-3"><h5>My listings</h5><strong><?php echo count($stays); ?></strong></div></div><div class="col-md-3"><div class="card p-3"><h5>Pending requests</h5><strong><?php echo e($pendingRequests); ?></strong><a href="<?php echo e(url('views/host_requests.php')); ?>">View requests</a></div></div></div>
<h2>My stays</h2><div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>City</th><th>Status</th><th>Pending requests</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($stays as $stay) { ?><tr><td><?php echo e($stay['title']); ?></td><td><?php echo e($stay['city']); ?></td><td><?php echo statusBadge($stay['status']); ?></td><td><?php echo e($stay['pending_requests']); ?></td><td><a href="<?php echo e(url('views/host_stay_form.php?id='.$stay['id'])); ?>">Edit</a> · <a href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">View</a>
<?php if ($stay['status']=='rejected') echo '<span>Edit and resubmit</span>'; ?>
<form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" class="d-inline" data-confirm="Delete this listing? This cannot be undone."><input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
<?php if ($stay['status']=='approved' || $stay['status']=='unavailable') { ?><form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" class="d-inline"><input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>"><input type="hidden" name="action" value="<?php echo $stay['status']=='approved'?'pause':'reopen'; ?>"><button class="btn btn-sm btn-outline-secondary"><?php echo $stay['status']=='approved'?'Pause':'Re-open'; ?></button></form><?php } ?></td></tr><?php } ?>
<?php if (empty($stays)) { ?><tr><td colspan="5">You have not added any stays yet.</td></tr><?php } ?>
</tbody></table></div><?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
