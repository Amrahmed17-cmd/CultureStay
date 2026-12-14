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

if (file_exists(__DIR__ . '/../include/header.php')) {
    require_once __DIR__ . '/../include/header.php';
} else {
    echo '<!doctype html><html><head><meta charset="utf-8"><title>' . e($pageTitle) . '</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>';
}
?>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Users</h1>
            <a class="btn btn-outline-secondary" href="<?= e(url('views/admin_dashboard.php')) ?>">Dashboard</a>
        </div>
        <?php showFlash(); ?>
        <form method="get" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All roles</option>
                    <option value="traveler" <?= $role == 'traveler' ? 'selected' : '' ?>>Traveler</option>
                    <option value="host" <?= $role == 'host' ? 'selected' : '' ?>>Host</option>
                    <option value="admin" <?= $role == 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-6"><input name="q" class="form-control" value="<?= e($search) ?>" placeholder="Search name or email"></div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary">Search</button>
                <a class="btn btn-outline-secondary" href="<?= e(url('views/admin_users.php')) ?>">Reset</a>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" class="text-center">No users found.</td></tr>
                <?php else: foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['full_name']) ?></td>
                        <td><?= e($user['email']) ?></td>
                        <td><?= statusBadge($user['role']) ?></td>
                        <td><?= $user['is_active'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Disabled</span>' ?></td>
                        <td><?= e(formatDate($user['created_at'])) ?></td>
                        <td>
                            <?php if ($user['role'] != 'admin'): ?>
                                <form method="post" action="<?= e(url('controllers/AdminController.php')) ?>">
                                    <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                                    <?php if ($user['is_active'] == 1): ?>
                                        <input type="hidden" name="action" value="deactivate">
                                        <button class="btn btn-sm btn-outline-danger">Deactivate</button>
                                    <?php else: ?>
                                        <input type="hidden" name="action" value="activate">
                                        <button class="btn btn-sm btn-outline-success">Activate</button>
                                    <?php endif; ?>
                                </form>
                            <?php else: ?><span class="text-muted">Protected</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
if (file_exists(__DIR__ . '/../include/footer.php')) require_once __DIR__ . '/../include/footer.php';
else echo '</body></html>';
?>