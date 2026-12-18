<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
requireRole('admin');
$pageTitle='Listings to review'; $stays=(new Stay())->getPending();
require_once __DIR__ . '/../include/header.php';
?>
<div class="cs-page-head">
    <div>
        <h1 class="h2 mb-1">Listings to review</h1>
        <p class="text-muted mb-0"><?php echo count($stays); ?> waiting for a decision</p>
    </div>
</div>

<?php if(empty($stays)){ ?><div class="cs-empty">No listings waiting for review.</div><?php } ?>

<?php foreach($stays as $stay){ ?>
    <div class="card mb-3"><div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <img class="cs-list-thumb rounded" src="<?php echo e(stayImage($stay)); ?>" alt="<?php echo e($stay['title']); ?>">
            </div>
            <div class="col-md-6">
                <h2 class="h5 mb-1"><?php echo e($stay['title']); ?></h2>
                <p class="text-muted small mb-2">By <?php echo e($stay['host_name']); ?> · <?php echo e($stay['city'] . ', ' . $stay['country']); ?> · submitted <?php echo e(formatDate($stay['created_at'])); ?></p>
                <span class="badge bg-info"><?php echo e($stay['language']); ?></span>
                <span class="badge bg-light text-dark border">Up to <?php echo e($stay['max_guests']); ?> guests</span>
                <p class="small mt-2 mb-0"><?php echo e(excerpt($stay['description'], 180)); ?></p>
            </div>
            <div class="col-md-3 text-md-end">
                <a class="btn btn-sm btn-outline-primary mb-2" href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">Preview</a>
                <form action="<?php echo e(url('controllers/StayController.php')); ?>" method="post">
                    <input type="hidden" name="stay_id" value="<?php echo e($stay['id']); ?>">
                    <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                    <button name="action" value="reject" class="btn btn-sm btn-outline-danger" data-confirm="Reject this listing?">Reject</button>
                </form>
            </div>
        </div>
    </div></div>
<?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
