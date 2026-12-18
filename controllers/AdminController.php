<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
requireRole('admin');

if (!isPost()) {
    redirect('views/admin_users.php');
}

$action = postValue('action');
$userId = (int) postValue('user_id');
$currentId = currentUserId();

if ($userId <= 0 || !in_array($action, array('activate', 'deactivate'))) {
    setFlash('danger', 'Invalid account action.');
    redirect('views/admin_users.php');
}

$userModel = new User();
$user = $userModel->findById($userId);

if ($user == null) {
    setFlash('danger', 'User was not found.');
    redirect('views/admin_users.php');
}

if ($user['role'] == 'admin' || ($action == 'deactivate' && $userId == $currentId)) {
    setFlash('danger', 'You cannot deactivate yourself or another admin.');
    redirect('views/admin_users.php');
}

$active = ($action == 'activate');
if ($userModel->setActive($userId, $active)) {
    setFlash('success', $active ? 'User activated.' : 'User deactivated.');
} else {
    setFlash('danger', 'Could not update this account.');
}
redirect('views/admin_users.php');
?>