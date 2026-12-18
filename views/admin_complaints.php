<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Complaint.php';
requireRole('admin');

$pageTitle = 'Complaints';
$status = isset($_GET['status']) ? trim($_GET['status']) : 'open';
if (!in_array($status, Complaint::STATUSES)) $status = 'open';
$complaintModel = new Complaint();
$complaints = $complaintModel->getAll($status);

require_once __DIR__ . '/../include/header.php';
?>

<div class="cs-page-head">
    <h1 class="h2 mb-0">Complaints</h1>
</div>

<ul class="nav nav-pills cs-tabs mb-4">
    <?php foreach (Complaint::STATUSES as $item): ?>
        <li class="nav-item"><a class="nav-link <?= $status == $item ? 'active' : '' ?>" href="<?= e(url('views/admin_complaints.php?status=' . $item)) ?>"><?= e(ucfirst($item)) ?></a></li>
    <?php endforeach; ?>
</ul>

<?php if (empty($complaints)): ?>
    <div class="cs-empty">No <?= e($status) ?> complaints.</div>
<?php endif; ?>

<?php foreach ($complaints as $complaint): ?>
    <div class="card mb-3"><div class="card-body">
        <div class="row g-3">
            <div class="col-md-7">
                <div class="mb-1"><?= statusBadge($complaint['status']) ?> <span class="small text-muted ms-1"><?= e(formatDate($complaint['created_at'])) ?></span></div>
                <h2 class="h5 mb-1"><?= e($complaint['subject']) ?></h2>
                <p class="small text-muted mb-2">
                    From <?= e($complaint['reporter_name'] ?? 'Unknown') ?> about
                    <?php if (!empty($complaint['reported_user_id'])): ?><a href="<?= e(url('views/profile_public.php?id=' . (int)$complaint['reported_user_id'])) ?>"><?= e($complaint['reported_user_name'] ?? 'a member') ?></a><?php endif; ?>
                    <?php if (!empty($complaint['stay_id'])): ?><a href="<?= e(url('views/stay_details.php?id=' . (int)$complaint['stay_id'])) ?>"><?= e($complaint['stay_title'] ?? 'a stay') ?></a><?php endif; ?>
                </p>
                <p class="mb-0 cs-quote"><?= nl2br(e($complaint['details'])) ?></p>
            </div>
            <div class="col-md-5">
                <?php if ($complaint['status'] == 'open'): ?>
                    <form method="post" action="<?= e(url('controllers/ComplaintController.php')) ?>">
                        <input type="hidden" name="complaint_id" value="<?= (int)$complaint['id'] ?>">
                        <label class="form-label small" for="note<?= (int)$complaint['id'] ?>">Admin note (optional)</label>
                        <textarea id="note<?= (int)$complaint['id'] ?>" name="admin_note" class="form-control form-control-sm mb-2" rows="2"></textarea>
                        <button class="btn btn-sm btn-success" name="action" value="resolve">Resolve</button>
                        <button class="btn btn-sm btn-outline-secondary" name="action" value="dismiss">Dismiss</button>
                    </form>
                <?php else: ?>
                    <div class="small text-muted">Admin note</div>
                    <div class="small"><?= e($complaint['admin_note'] ?: 'No note.') ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div></div>
<?php endforeach; ?>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
