<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Complaint.php';
requireRole('admin');

$pageTitle = 'Complaints';
$status = isset($_GET['status']) ? trim($_GET['status']) : 'open';
if (!in_array($status, Complaint::STATUSES)) $status = 'open';
$complaintModel = new Complaint();
$complaints = $complaintModel->getAll($status);

if (file_exists(__DIR__ . '/../include/header.php')) require_once __DIR__ . '/../include/header.php';
else {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>' . e($pageTitle) . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
}
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Complaints</h1>
        <a class="btn btn-outline-secondary" href="<?= e(url('views/admin_dashboard.php')) ?>">Dashboard</a>
    </div>
    <?php showFlash(); ?>
    <ul class="nav nav-tabs mb-4">
        <?php foreach (Complaint::STATUSES as $item): ?>
        <li class="nav-item"><a class="nav-link <?= $status == $item ? 'active' : '' ?>" href="<?= e(url('views/admin_complaints.php?status=' . $item)) ?>"><?= e(ucfirst($item)) ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php if (empty($complaints)): ?>
        <div class="alert alert-light">No <?= e($status) ?> complaints.</div>
    <?php else: ?>
        <div class="table-responsive"><table class="table table-striped align-middle">
                <thead><tr><th>Date</th><th>Reporter</th><th>About</th><th>Subject / Details</th><th>Status</th><th>Admin action</th></tr></thead>
                <tbody>
                <?php foreach ($complaints as $complaint): ?>
                    <tr>
                        <td><?= e(formatDate($complaint['created_at'])) ?></td>
                        <td><?= e($complaint['reporter_name'] ?? 'Unknown') ?></td>
                        <td>
                            <?php if (!empty($complaint['reported_user_id'])): ?><a href="<?= e(url('views/profile_public.php?id=' . (int)$complaint['reported_user_id'])) ?>">User: <?= e($complaint['reported_user_name'] ?? 'View profile') ?></a><br><?php endif; ?>
                            <?php if (!empty($complaint['stay_id'])): ?><a href="<?= e(url('views/stay_details.php?id=' . (int)$complaint['stay_id'])) ?>">Stay: <?= e($complaint['stay_title'] ?? 'View stay') ?></a><?php endif; ?>
                        </td>
                        <td><strong><?= e($complaint['subject']) ?></strong><br><?= nl2br(e($complaint['details'])) ?></td>
                        <td><?= statusBadge($complaint['status']) ?></td>
                        <td>
                            <?php if ($complaint['status'] == 'open'): ?>
                                <form method="post" action="<?= e(url('controllers/ComplaintController.php')) ?>">
                                    <input type="hidden" name="complaint_id" value="<?= (int)$complaint['id'] ?>">
                                    <textarea name="admin_note" class="form-control form-control-sm mb-2" rows="2" placeholder="Admin note (optional)"></textarea>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-success" name="action" value="resolve">Resolve</button>
                                        <button class="btn btn-sm btn-outline-danger" name="action" value="dismiss">Dismiss</button>
                                    </div>
                                </form>
                            <?php else: ?><?= e($complaint['admin_note'] ?? '') ?><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
    <?php endif; ?>
</div>
<?php
if (file_exists(__DIR__ . '/../include/footer.php')) require_once __DIR__ . '/../include/footer.php';
else echo '</body></html>';
?>