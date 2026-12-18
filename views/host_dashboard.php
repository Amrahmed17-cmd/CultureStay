<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
requireRole('host');
$pageTitle='Host dashboard';
$hostId=currentHostProfileId();
$stays=array(); $pendingRequests=0; $approvedCount=0;
if ($hostId) $stays=(new Stay())->getByHost($hostId);
if ($hostId) { require_once __DIR__ . '/../models/StayRequest.php'; $requestModel = new StayRequest(); $pendingRequests=$requestModel->countPendingForHost($hostId); }
foreach ($stays as $item) { if ($item['status']=='approved') $approvedCount++; }
require_once __DIR__ . '/../include/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Host dashboard</h1>
    <a class="btn btn-primary" href="<?php echo e(url('views/host_stay_form.php')); ?>">Add new stay</a>
</div>

<?php if (!$hostId) { ?>
    <div class="alert alert-info">
        <p>Create your host profile before publishing a stay.</p>
        <a class="btn btn-primary" href="<?php echo e(url('views/host_profile_form.php')); ?>">Create host profile</a>
    </div>
<?php } else { ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="cs-stat"><div class="cs-stat-number"><?php echo count($stays); ?></div><div class="cs-stat-label">My listings</div></div></div>
        <div class="col-md-4"><div class="cs-stat"><div class="cs-stat-number"><?php echo e($approvedCount); ?></div><div class="cs-stat-label">Live on the site</div></div></div>
        <div class="col-md-4"><div class="cs-stat"><div class="cs-stat-number"><?php echo e($pendingRequests); ?></div><div class="cs-stat-label">Pending requests <a class="small ms-1" href="<?php echo e(url('views/host_requests.php')); ?>">View</a></div></div></div>
    </div>

    <h2 class="h5">My stays</h2>
    <div class="card"><div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Title</th><th>City</th><th>Status</th><th class="text-center">Pending</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($stays as $stay) { ?>
                <tr>
                    <td><?php echo e($stay['title']); ?></td>
                    <td><?php echo e($stay['city']); ?></td>
                    <td><?php echo statusBadge($stay['status']); ?></td>
                    <td class="text-center"><?php echo e($stay['pending_requests']); ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">View</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?php echo e(url('views/host_stay_form.php?id='.$stay['id'])); ?>"><?php echo $stay['status']=='rejected' ? 'Edit and resubmit' : 'Edit'; ?></a>
                        <?php if ($stay['status']=='approved' || $stay['status']=='unavailable') { ?>
                            <form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" class="d-inline"><input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>"><input type="hidden" name="action" value="<?php echo $stay['status']=='approved'?'pause':'reopen'; ?>"><button class="btn btn-sm btn-outline-secondary"><?php echo $stay['status']=='approved'?'Pause':'Re-open'; ?></button></form>
                        <?php } ?>
                        <form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post" class="d-inline" data-confirm="Delete this listing? This cannot be undone."><input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </td>
                </tr>
            <?php } ?>
            <?php if (empty($stays)) { ?><tr><td colspan="5" class="text-center text-muted py-4">You have not added any stays yet.</td></tr><?php } ?>
            </tbody>
        </table>
    </div></div>
<?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
