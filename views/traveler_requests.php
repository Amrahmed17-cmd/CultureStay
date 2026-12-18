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
<div class="mb-4">
    <h2>My requests</h2>
    <div class="mb-3">
        <?php foreach (array('all'=>'All','pending'=>'Pending','accepted'=>'Accepted','refused'=>'Refused','completed'=>'Completed') as $key=>$label) { ?>
            <a class="btn btn-sm <?php echo $status == $key ? 'btn-primary' : 'btn-outline-primary'; ?>" href="<?php echo e(url('views/traveler_requests.php?status=' . $key)); ?>"><?php echo e($label); ?></a>
        <?php } ?>
    </div>
    <?php $shown = 0; foreach ($requests as $request) { if ($status != 'all' && $request['status'] != $status) continue; $shown++; ?>
        <div class="card mb-3 request-card"><div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <?php if (!empty($request['main_image'])) { ?><img src="<?php echo e(url($request['main_image'])); ?>" class="img-fluid rounded" alt="Stay photo"><?php } ?>
                </div>
                <div class="col-md-9">
                    <h5><a href="<?php echo e(url('views/stay_details.php?id=' . $request['stay_id'])); ?>"><?php echo e($request['stay_title']); ?></a></h5>
                    <p>Host: <?php echo e($request['host_name']); ?> · <?php echo e($request['city']); ?></p>
                    <p><?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?> · <?php echo nightsBetween($request['start_date'], $request['end_date']); ?> nights</p>
                    <p><?php echo statusBadge($request['status']); ?> <span class="text-muted">Sent <?php echo e(formatDate($request['created_at'])); ?></span></p>
                    <a class="btn btn-sm btn-outline-primary" href="<?php echo e(url('views/message_thread.php?request_id=' . $request['id'])); ?>">Messages</a>
                    <?php if ($request['status'] == 'pending') { ?>
                        <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline js-cancel-request">
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                            <button class="btn btn-sm btn-outline-danger">Cancel request</button>
                        </form>
                    <?php } ?>
                    <?php if ($request['status'] == 'completed' && !$reviewModel->hasReviewed($request['id'], currentUserId())) { ?>
                        <a class="btn btn-sm btn-success" href="<?php echo e(url('views/review_form.php?request_id=' . $request['id'])); ?>">Write review</a>
                    <?php } ?>
                </div>
            </div>
        </div></div>
    <?php } if ($shown == 0) { ?><div class="alert alert-info">You have no requests yet. <a href="<?php echo e(url('views/stay_list.php')); ?>">Browse stays</a></div><?php } ?>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
