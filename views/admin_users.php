<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
requireRole('admin');

$pageTitle = 'Users';
$userModel = new User();
$role = isset($_GET['role']) ? trim($_GET['role']) : '';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
if (!in_array($role, array('', 'traveler', 'host', 'admin'))) $role = '';
$users = $userModel->getAll($role, $search);

require_once __DIR__ . '/../include/header.php';
?>

<div class="cs-page-head">
    <div>
        <h1 class="h2 mb-1">Users</h1>
        <p class="text-muted mb-0"><?= count($users) ?> found</p>
    </div>
</div>

<form method="get" class="card card-body border-0 shadow-sm mb-4">
    <div class="row g-2">
        <div class="col-md-3">
            <select name="role" class="form-select" aria-label="Role">
                <option value="">All roles</option>
                <option value="traveler" <?= $role == 'traveler' ? 'selected' : '' ?>>Travelers</option>
                <option value="host" <?= $role == 'host' ? 'selected' : '' ?>>Hosts</option>
                <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admins</option>
            </select>
        </div>
        <div class="col-md-6"><input name="q" class="form-control" value="<?= e($search) ?>" placeholder="Search name or email" aria-label="Search"></div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill">Search</button>
            <a class="btn btn-outline-secondary" href="<?= e(url('views/admin_users.php')) ?>">Reset</a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
        <?php else: foreach ($users as $user): ?>
            <tr>
                <td><a class="text-decoration-none" href="<?= e(url('views/profile_public.php?id=' . (int)$user['id'])) ?>"><?= e($user['full_name']) ?></a></td>
                <td class="small"><?= e($user['email']) ?></td>
                <td><span class="badge bg-light text-dark border"><?= e(ucfirst($user['role'])) ?></span></td>
                <td><?= $user['is_active'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Disabled</span>' ?></td>
                <td class="small"><?= e(formatDate($user['created_at'])) ?></td>
                <td class="text-end">
                    <?php if ($user['role'] != 'admin'): ?>
                        <form method="post" action="<?= e(url('controllers/AdminController.php')) ?>" class="d-inline">
                            <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                            <?php if ($user['is_active'] == 1): ?>
                                <input type="hidden" name="action" value="deactivate">
                                <button class="btn btn-sm btn-outline-danger" data-confirm="Deactivate <?= e($user['full_name']) ?>?">Deactivate</button>
                            <?php else: ?>
                                <input type="hidden" name="action" value="activate">
                                <button class="btn btn-sm btn-outline-success">Activate</button>
                            <?php endif; ?>
                        </form>
                    <?php else: ?><span class="text-muted small">Protected</span><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div></div>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
