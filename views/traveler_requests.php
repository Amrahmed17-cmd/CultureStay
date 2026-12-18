<?php
require_once __DIR__ . '/../include/auth.php';
requireRole('traveler');
require_once __DIR__ . '/../models/StayRequest.php';
require_once __DIR__ . '/../models/Review.php';
$pageTitle = 'My requests';
$status = isset($_GET['status']) ? $_GET['status'] : 'all';
$requestModel = new StayRequest();
$reviewModel = new Review();
$requests = $requestModel->getByTraveler(currentUserId());
require_once __DIR__ . '/../include/header.php';
?>
<div class="cs-page-head">
    <h1 class="h2 mb-0">My requests</h1>
    <a class="btn btn-primary btn-sm" href="<?php echo e(url('views/stay_list.php')); ?>">Find a stay</a>
</div>

<ul class="nav nav-pills cs-tabs mb-4">
    <?php foreach (array('all'=>'All','pending'=>'Pending','accepted'=>'Accepted','refused'=>'Refused','completed'=>'Completed') as $key=>$label) { ?>
        <li class="nav-item"><a class="nav-link <?php echo $status == $key ? 'active' : ''; ?>" href="<?php echo e(url('views/traveler_requests.php?status=' . $key)); ?>"><?php echo e($label); ?></a></li>
    <?php } ?>
</ul>

<?php $shown = 0; foreach ($requests as $request) { if ($status != 'all' && $request['status'] != $status) continue; $shown++; ?>
    <div class="card mb-3 request-card"><div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-md-3">
                <img src="<?php echo e(stayImage(array('main_image' => $request['main_image'], 'id' => $request['stay_id']))); ?>" class="cs-list-thumb rounded" alt="<?php echo e($request['stay_title']); ?>">
            </div>
            <div class="col-md-6">
                <div class="mb-1"><?php echo statusBadge($request['status']); ?></div>
                <h2 class="h5 mb-1"><a class="text-decoration-none" href="<?php echo e(url('views/stay_details.php?id=' . $request['stay_id'])); ?>"><?php echo e($request['stay_title']); ?></a></h2>
                <p class="text-muted small mb-1">Host: <?php echo e($request['host_name']); ?> · <?php echo e($request['city']); ?></p>
                <p class="small mb-0"><?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?> · <?php echo nightsBetween($request['start_date'], $request['end_date']); ?> nights · <span class="text-muted">sent <?php echo e(formatDate($request['created_at'])); ?></span></p>
            </div>
            <div class="col-md-3 text-md-end">
                <a class="btn btn-sm btn-outline-primary mb-1" href="<?php echo e(url('views/message_thread.php?request_id=' . $request['id'])); ?>">Messages</a>
                <?php if ($request['status'] == 'pending') { ?>
                    <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline js-cancel-request">
                        <input type="hidden" name="action" value="cancel">
                        <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                        <button class="btn btn-sm btn-outline-danger mb-1">Cancel</button>
                    </form>
                <?php } ?>
                <?php if ($request['status'] == 'completed' && !$reviewModel->hasReviewed($request['id'], currentUserId())) { ?>
                    <a class="btn btn-sm btn-success mb-1" href="<?php echo e(url('views/review_form.php?request_id=' . $request['id'])); ?>">Write review</a>
                <?php } ?>
            </div>
        </div>
    </div></div>
<?php } if ($shown == 0) { ?>
    <div class="cs-empty">
        <p class="mb-2">No <?php echo $status == 'all' ? '' : e($status) . ' '; ?>requests yet.</p>
        <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('views/stay_list.php')); ?>">Browse stays</a>
    </div>
<?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
