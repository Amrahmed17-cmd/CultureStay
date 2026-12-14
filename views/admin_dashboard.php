<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
requireRole('admin');

$pageTitle = 'Admin dashboard';
$userModel = new User();
$userCounts = $userModel->countByRole();

$pendingStays = array();
$stayCounts = array();
$requestCounts = array();
$openComplaints = 0;

if (file_exists(__DIR__ . '/../models/Stay.php')) {
    require_once __DIR__ . '/../models/Stay.php';
    $stayModel = new Stay();
    $pendingStays = $stayModel->getPending();
    $stayCounts = $stayModel->countByStatus();
}
if (file_exists(__DIR__ . '/../models/StayRequest.php')) {
    require_once __DIR__ . '/../models/StayRequest.php';
    $requestModel = new StayRequest();
    $requestCounts = $requestModel->countByStatus();
}
if (file_exists(__DIR__ . '/../models/Complaint.php')) {
    require_once __DIR__ . '/../models/Complaint.php';
    $complaintModel = new Complaint();
    $openComplaints = $complaintModel->countOpen();
}

function dashboardCount($counts, $key) {
    return isset($counts[$key]) ? (int)$counts[$key] : 0;
}

if (file_exists(__DIR__ . '/../include/header.php')) require_once __DIR__ . '/../include/header.php';
else {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>' . e($pageTitle) . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
}
?>

    <div class="container py-4">
        <h1 class="mb-4">Admin dashboard</h1>
        <?php showFlash(); ?>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Travelers</h6><h2><?= (int)$userCounts['traveler'] ?></h2></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Hosts</h6><h2><?= (int)$userCounts['host'] ?></h2></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Pending listings</h6><h2><?= dashboardCount($stayCounts, 'pending') ?></h2><a href="<?= e(url('views/admin_stays.php')) ?>">Review listings</a></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Requests pending</h6><h2><?= dashboardCount($requestCounts, 'pending') ?></h2></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Requests accepted</h6><h2><?= dashboardCount($requestCounts, 'accepted') ?></h2></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><h6>Requests completed</h6><h2><?= dashboardCount($requestCounts, 'completed') ?></h2></div></div></div>
            <?php if (file_exists(__DIR__ . '/../models/Complaint.php')): ?>
                <div class="col-md-4"><div class="card"><div class="card-body"><h6>Open complaints</h6><h2><?= (int)$openComplaints ?></h2><a href="<?= e(url('views/admin_complaints.php')) ?>">Open complaints</a></div></div></div>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2 mb-4">
            <a class="btn btn-primary" href="<?= e(url('views/admin_users.php')) ?>">Manage users</a>
            <?php if (file_exists(__DIR__ . '/../models/Complaint.php')): ?><a class="btn btn-outline-primary" href="<?= e(url('views/admin_complaints.php')) ?>">Complaints</a><?php endif; ?>
        </div>
        <div class="card">
            <div class="card-header">Waiting for review</div>
            <div class="card-body">
                <?php if (empty($pendingStays)): ?>
                    <p class="text-muted mb-0">No pending listings right now.</p>
                <?php else: ?>
                    <div class="table-responsive"><table class="table table-hover">
                            <thead><tr><th>Stay</th><th>Host</th><th>Created</th><th></th></tr></thead><tbody>
                            <?php foreach (array_slice($pendingStays, 0, 5) as $stay): ?>
                                <tr>
                                    <td><?= e(isset($stay['title']) ? $stay['title'] : '') ?></td>
                                    <td><?= e(isset($stay['host_name']) ? $stay['host_name'] : '') ?></td>
                                    <td><?= e(isset($stay['created_at']) ? formatDate($stay['created_at']) : '') ?></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('views/admin_stays.php')) ?>">Review</a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody></table></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php
if (file_exists(__DIR__ . '/../include/footer.php')) require_once __DIR__ . '/../include/footer.php';
else echo '</body></html>';
?>