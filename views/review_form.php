<?php
require_once __DIR__ . '/../include/auth.php';
requireLogin();
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/StayRequest.php';
$requestId = isset($_GET['request_id']) ? (int)$_GET['request_id'] : 0;
$reviewModel = new Review();
$requestModel = new StayRequest();
if (!$reviewModel->canReview($requestId, currentUserId())) {
    setFlash('danger', 'You cannot review this request.');
    if (currentRole() == 'host') redirect('views/host_requests.php');
    redirect('views/traveler_requests.php');
}
$request = $requestModel->findWithParties($requestId);
$otherName = currentUserId() == $request['traveler_id'] ? $request['host_name'] : $request['traveler_name'];
$pageTitle = 'Write a review';
require_once __DIR__ . '/../include/header.php';
?>
<div class="container mt-4 mb-5"><div class="row"><div class="col-md-8 offset-md-2">
    <div class="card"><div class="card-body">
        <h2>Write a review</h2>
        <p>Review <?php echo e($otherName); ?> for <?php echo e($request['stay_title']); ?>, <?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?>.</p>
        <form action="<?php echo e(url('controllers/ReviewController.php')); ?>" method="post">
            <input type="hidden" name="action" value="create"><input type="hidden" name="request_id" value="<?php echo (int)$requestId; ?>">
            <label class="form-label d-block">Rating</label>
            <?php for ($i = 1; $i <= 5; $i++) { ?>
                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo old('rating') == $i ? 'checked' : ''; ?>><label class="form-check-label" for="rating<?php echo $i; ?>"><?php echo str_repeat('★', $i); ?></label></div>
            <?php } ?>
            <div class="text-danger small mb-3"><?php echo e(getError('rating')); ?></div>
            <div class="mb-3"><label for="comment" class="form-label">Comment (optional)</label><textarea id="comment" name="comment" maxlength="1000" class="form-control"><?php echo e(old('comment')); ?></textarea><div class="text-danger small"><?php echo e(getError('comment')); ?></div></div>
            <button class="btn btn-primary" type="submit">Publish review</button>
        </form>
    </div></div>
</div></div></div>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
