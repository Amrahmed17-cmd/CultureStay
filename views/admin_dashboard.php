<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/StayRequest.php';
require_once __DIR__ . '/../models/Complaint.php';
requireRole('admin');

$pageTitle = 'Admin dashboard';
$userCounts = (new User())->countByRole();
$stayModel = new Stay();
$pendingStays = $stayModel->getPending();
$stayCounts = $stayModel->countByStatus();
$requestCounts = (new StayRequest())->countByStatus();
$openComplaints = (new Complaint())->countOpen();

function dashboardCount($counts, $key) {
    return isset($counts[$key]) ? (int)$counts[$key] : 0;
}

// one stat tile
function statTile($number, $label, $link = '', $linkText = '') {
    echo '<div class="col-6 col-lg-3"><div class="cs-stat h-100">';
    echo '<div class="cs-stat-number">' . (int)$number . '</div>';
    echo '<div class="cs-stat-label">' . e($label) . '</div>';
    if ($link) echo '<a class="small" href="' . e(url($link)) . '">' . e($linkText) . ' &rarr;</a>';
    echo '</div></div>';
}

require_once __DIR__ . '/../include/header.php';
?>

<div class="cs-page-head">
    <h1 class="h2 mb-0">Admin dashboard</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-primary btn-sm" href="<?= e(url('views/admin_users.php')) ?>">Manage users</a>
        <a class="btn btn-outline-primary btn-sm" href="<?= e(url('views/admin_complaints.php')) ?>">Complaints</a>
    </div>
</div>

<h2 class="h6 text-muted text-uppercase mb-2">Needs attention</h2>
<div class="row g-3 mb-4">
    <?php statTile(dashboardCount($stayCounts, 'pending'), 'Listings to review', 'views/admin_stays.php', 'Review'); ?>
    <?php statTile($openComplaints, 'Open complaints', 'views/admin_complaints.php', 'Open'); ?>
    <?php statTile(dashboardCount($requestCounts, 'pending'), 'Requests waiting for hosts'); ?>
    <?php statTile(dashboardCount($stayCounts, 'approved'), 'Live listings'); ?>
</div>

<h2 class="h6 text-muted text-uppercase mb-2">Community</h2>
<div class="row g-3 mb-4">
    <?php statTile($userCounts['traveler'], 'Travelers', 'views/admin_users.php?role=traveler', 'View'); ?>
    <?php statTile($userCounts['host'], 'Hosts', 'views/admin_users.php?role=host', 'View'); ?>
    <?php statTile(dashboardCount($requestCounts, 'accepted'), 'Accepted stays'); ?>
    <?php statTile(dashboardCount($requestCounts, 'completed'), 'Completed stays'); ?>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong>Waiting for review</strong>
        <a class="small" href="<?= e(url('views/admin_stays.php')) ?>">See all</a>
    </div>
    <?php if (empty($pendingStays)): ?>
        <div class="card-body text-muted">No pending listings right now.</div>
    <?php else: ?>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Stay</th><th>Host</th><th>Submitted</th><th></th></tr></thead>
            <tbody>
            <?php foreach (array_slice($pendingStays, 0, 5) as $stay): ?>
                <tr>
                    <td><?= e($stay['title']) ?></td>
                    <td><?= e($stay['host_name']) ?></td>
                    <td><?= e(formatDate($stay['created_at'])) ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('views/admin_stays.php')) ?>">Review</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
