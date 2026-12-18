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
<div class="cs-narrow">
    <div class="cs-page-head">
        <div>
            <h1 class="h2 mb-1">Write a review</h1>
            <p class="text-muted mb-0">How was your stay with <?php echo e($otherName); ?>?</p>
        </div>
    </div>

    <div class="card"><div class="card-body p-4">
        <div class="alert alert-light border small mb-4">
            <strong><?php echo e($request['stay_title']); ?></strong> · <?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?>
        </div>
        <form action="<?php echo e(url('controllers/ReviewController.php')); ?>" method="post">
            <input type="hidden" name="action" value="create"><input type="hidden" name="request_id" value="<?php echo (int)$requestId; ?>">

            <label class="form-label d-block">Rating</label>
            <div class="d-flex flex-wrap gap-2 mb-1">
                <?php for ($i = 1; $i <= 5; $i++) { ?>
                    <input class="btn-check" type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo old('rating') == $i ? 'checked' : ''; ?>>
                    <label class="btn btn-outline-warning text-dark" for="rating<?php echo $i; ?>"><?php echo $i; ?> &#9733;</label>
                <?php } ?>
            </div>
            <div class="text-danger small mb-3"><?php echo e(getError('rating')); ?></div>

            <div class="mb-4">
                <label for="comment" class="form-label">Comment <span class="text-muted">(optional)</span></label>
                <textarea id="comment" name="comment" maxlength="1000" rows="4" class="form-control <?php echo getError('comment') ? 'is-invalid' : ''; ?>"><?php echo e(old('comment')); ?></textarea>
                <div class="invalid-feedback"><?php echo e(getError('comment')); ?></div>
            </div>
            <button class="btn btn-primary" type="submit">Publish review</button>
        </form>
    </div></div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
