<?php
require_once __DIR__ . '/../include/auth.php';
requireLogin();
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Stay.php';

$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$stayId = isset($_GET['stay_id']) ? (int)$_GET['stay_id'] : 0;
$reportedUser = null;
$stay = null;
if ($userId > 0) {
    $userModel = new User();
    $reportedUser = $userModel->findById($userId);
}
if ($stayId > 0) {
    $stayModel = new Stay();
    $stay = $stayModel->findById($stayId);
}
if (!$reportedUser && !$stay) {
    setFlash('danger', 'The selected user or stay could not be found.');
    redirect('index.php');
}
$pageTitle = 'Report a problem';
require_once __DIR__ . '/../include/header.php';
?>
<div class="cs-narrow">
    <div class="cs-page-head">
        <div>
            <h1 class="h2 mb-1">Report a problem</h1>
            <p class="text-muted mb-0">The admin team reads every report.</p>
        </div>
    </div>

    <div class="card"><div class="card-body p-4">
        <div class="alert alert-light border mb-4">
            You are reporting <?php echo $stay ? 'the stay' : 'the member'; ?>
            <strong><?php echo e($stay ? $stay['title'] : $reportedUser['full_name']); ?></strong>
        </div>
        <form action="<?php echo e(url('controllers/ComplaintController.php')); ?>" method="post">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="reported_user_id" value="<?php echo $reportedUser ? (int)$reportedUser['id'] : ''; ?>">
            <input type="hidden" name="stay_id" value="<?php echo $stay ? (int)$stay['id'] : ''; ?>">
            <div class="mb-3">
                <label class="form-label" for="subject">Subject</label>
                <input type="text" name="subject" id="subject" class="form-control <?php echo getError('subject') ? 'is-invalid' : ''; ?>" maxlength="150" value="<?php echo e(old('subject')); ?>" required>
                <div class="invalid-feedback"><?php echo e(getError('subject')); ?></div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="details">What happened?</label>
                <textarea name="details" id="details" class="form-control <?php echo getError('details') ? 'is-invalid' : ''; ?>" rows="5" maxlength="2000" required><?php echo e(old('details')); ?></textarea>
                <div class="invalid-feedback"><?php echo e(getError('details')); ?></div>
            </div>
            <button class="btn btn-primary" type="submit">Send report</button>
            <a class="btn btn-link" href="javascript:history.back()">Cancel</a>
        </form>
    </div></div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; clearFormState(); ?>
