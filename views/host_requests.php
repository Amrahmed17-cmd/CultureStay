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
<div class="cs-page-head">
    <h1 class="h2 mb-0">Stay requests</h1>
</div>

<ul class="nav nav-pills cs-tabs mb-4">
    <?php foreach (array('pending'=>'Pending','accepted'=>'Accepted','completed'=>'Completed','refused'=>'Refused','all'=>'All') as $key=>$label) { ?>
        <li class="nav-item"><a class="nav-link <?php echo $status == $key ? 'active' : ''; ?>" href="<?php echo e(url('views/host_requests.php?status=' . $key)); ?>"><?php echo e($label); ?></a></li>
    <?php } ?>
</ul>

<?php if (empty($requests)) { ?><div class="cs-empty">No <?php echo $status == 'all' ? '' : e($status) . ' '; ?>requests.</div><?php } ?>

<?php foreach ($requests as $request) { ?>
    <div class="card mb-3"><div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <div class="mb-1"><?php echo statusBadge($request['status']); ?></div>
                <h2 class="h5 mb-1"><?php echo e($request['traveler_name']); ?></h2>
                <p class="text-muted small mb-2">
                    <?php echo e($request['stay_title']); ?> ·
                    <?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?>
                    (<?php echo nightsBetween($request['start_date'], $request['end_date']); ?> nights) ·
                    sent <?php echo e(formatDate($request['created_at'])); ?>
                </p>
                <p class="mb-0 cs-quote"><?php echo e(excerpt($request['message'], 200)); ?></p>
            </div>
            <div class="col-md-4 text-md-end">
                <?php if ($request['status'] == 'pending') { ?>
                    <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline">
                        <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                        <button class="btn btn-success btn-sm mb-1" name="action" value="accept">Accept</button>
                        <button class="btn btn-outline-danger btn-sm mb-1" name="action" value="refuse" data-confirm="Are you sure you want to refuse this request?">Refuse</button>
                    </form>
                <?php } elseif ($request['status'] == 'accepted' && $request['end_date'] <= date('Y-m-d')) { ?>
                    <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post" class="d-inline">
                        <input type="hidden" name="request_id" value="<?php echo (int)$request['id']; ?>">
                        <button class="btn btn-primary btn-sm mb-1" name="action" value="complete">Mark complete</button>
                    </form>
                <?php } ?>
                <?php if ($request['status'] != 'refused') { ?>
                    <a class="btn btn-outline-primary btn-sm mb-1" href="<?php echo e(url('views/message_thread.php?request_id=' . $request['id'])); ?>">Messages</a>
                <?php } ?>
                <?php if ($request['status'] == 'completed' && !$reviewModel->hasReviewed($request['id'], currentUserId())) { ?>
                    <a class="btn btn-success btn-sm mb-1" href="<?php echo e(url('views/review_form.php?request_id=' . $request['id'])); ?>">Write review</a>
                <?php } ?>
            </div>
        </div>
    </div></div>
<?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
