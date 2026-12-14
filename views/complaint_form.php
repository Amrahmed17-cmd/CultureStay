<?php
// This page is proposed and depends on Member 1's ComplaintController and Complaint model.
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
<div class="container mt-4 mb-5"><div class="row"><div class="col-md-8 offset-md-2">
    <div class="card"><div class="card-body">
        <h2>Report a problem</h2>
        <p>You are reporting: <strong><?php echo e($stay ? $stay['title'] : $reportedUser['full_name']); ?></strong></p>
        <form action="<?php echo e(url('controllers/ComplaintController.php')); ?>" method="post">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="reported_user_id" value="<?php echo $reportedUser ? (int)$reportedUser['id'] : ''; ?>">
            <input type="hidden" name="stay_id" value="<?php echo $stay ? (int)$stay['id'] : ''; ?>">
            <div class="mb-3"><label class="form-label" for="subject">Subject</label><input type="text" name="subject" id="subject" class="form-control" maxlength="150" required></div>
            <div class="mb-3"><label class="form-label" for="details">Details</label><textarea name="details" id="details" class="form-control" rows="5" maxlength="2000" required></textarea></div>
            <button class="btn btn-primary" type="submit">Send report</button>
        </form>
    </div></div>
</div></div></div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
