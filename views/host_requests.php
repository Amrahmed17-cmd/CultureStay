<?php
require_once __DIR__ . '/../include/auth.php';
requireRole('host');
require_once __DIR__ . '/../models/StayRequest.php';
require_once __DIR__ . '/../models/Review.php';
$pageTitle = 'Requests';
$status = isset($_GET['status']) ? $_GET['status'] : 'pending';
$requestModel = new StayRequest();
$reviewModel = new Review();
$requests = $requestModel->getForHost(currentHostProfileId(), $status);
require_once __DIR__ . '/../include/header.php';
?>
<div class="container mt-4 mb-5">
    <h2>Stay requests</h2>
    <div class="mb-3">
        <?php foreach (array('all'=>'All','pending'=>'Pending','accepted'=>'Accepted','refused'=>'Refused','completed'=>'Completed') as $key=>$label) { ?>
            <a class="btn btn-sm <?php echo $status == $key ? 'btn-primary' : 'btn-outline-primary'; ?>" href="<?php echo e(url('views/host_requests.php?status=' . $key)); ?>"><?php echo e($label); ?></a>
        <?php } ?>
    </div>
    <?php if (empty($requests)) { ?><div class="alert alert-info">No requests found.</div><?php } ?>
    <?php foreach ($requests as $request) { ?>
        <div class="card mb-3"><div class="card-body">
            <h5><?php echo e($request['stay_title']); ?></h5>
            <p>Traveler: <?php echo e($request['traveler_name']); ?></p>
            <p><?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?></p>
            <p><?php echo e(excerpt($request['message'])); ?></p>
            <p><?php echo statusBadge($request['status']); ?> · <?php echo e(formatDate($request['created_at'])); ?></p>
            <?php if ($request['status'] == 'pending') { ?>
                <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline">
                    <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                    <button class="btn btn-success btn-sm" name="action" value="accept">Accept</button>
                    <button class="btn btn-danger btn-sm" name="action" value="refuse" data-confirm="Are you sure you want to refuse this request?">Refuse</button>
                </form>
            <?php } elseif ($request['status'] == 'accepted') { ?>
                <?php if ($request['end_date'] <= date('Y-m-d')) { ?>
                    <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline">
                        <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                        <button class="btn btn-primary btn-sm" name="action" value="complete">Mark complete</button>
                    </form>
                <?php } ?>
                <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('views/message_thread.php?request_id=' . $request['id'])); ?>">Message</a>
            <?php } ?>
            <?php if ($request['status'] == 'completed' && !$reviewModel->hasReviewed($request['id'], currentUserId())) { ?>
                <a class="btn btn-success btn-sm" href="<?php echo e(url('views/review_form.php?request_id=' . $request['id'])); ?>">Write review</a>
            <?php } ?>
        </div></div>
    <?php } ?>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
