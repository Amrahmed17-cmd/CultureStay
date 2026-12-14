<?php
require_once __DIR__ . '/auth.php';

if (file_exists(__DIR__ . '/../models/Message.php')) require_once __DIR__ . '/../models/Message.php';

if (file_exists(__DIR__ . '/../models/StayRequest.php')) require_once __DIR__ . '/../models/StayRequest.php';

if (!isset($pageTitle)) $pageTitle = 'CultureStay';

if (!isset($activeNav)) $activeNav = '';

$unreadMessages = 0;
$pendingRequests = 0;

if (isLoggedIn() && class_exists('Message')) { $messageModel = new Message(); $unreadMessages = $messageModel->countUnread(currentUserId()); }

if (isLoggedIn() && currentRole() == 'host' && class_exists('StayRequest')) { $requestModel = new StayRequest(); $pendingRequests = $requestModel->countPendingForHost(currentHostProfileId()); }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> · CultureStay</title>
    <link rel="stylesheet" href="<?php echo e(url('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">
</head>

<body data-base-url="<?php echo e(BASE_URL); ?>">

<nav class="navbar navbar-expand-lg navbar-dark cs-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo e(url('index.php')); ?>">CultureStay</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <?php if (!isLoggedIn()) { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/stay_list.php')); ?>">Stays</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/auth_login.php')); ?>">Log in</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/auth_register.php')); ?>">Register</a></li>
                <?php } elseif (currentRole() == 'traveler') { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/stay_list.php')); ?>">Stays</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/traveler_requests.php')); ?>">My requests</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/message_inbox.php')); ?>">Messages <?php if ($unreadMessages > 0) echo '<span class="badge bg-danger">' . e($unreadMessages) . '</span>'; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/profile_edit.php')); ?>">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('controllers/LogoutController.php')); ?>">Log out</a></li>
                <?php } elseif (currentRole() == 'host') { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/host_dashboard.php')); ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/host_requests.php')); ?>">Requests <?php if ($pendingRequests > 0) echo '<span class="badge bg-warning">' . e($pendingRequests) . '</span>'; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/message_inbox.php')); ?>">Messages <?php if ($unreadMessages > 0) echo '<span class="badge bg-danger">' . e($unreadMessages) . '</span>'; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/host_stay_form.php')); ?>">Add stay</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/host_profile_form.php')); ?>">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('controllers/LogoutController.php')); ?>">Log out</a></li>
                <?php } elseif (currentRole() == 'admin') { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/admin_dashboard.php')); ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/admin_stays.php')); ?>">Listings</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/admin_users.php')); ?>">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('views/admin_complaints.php')); ?>">Complaints</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(url('controllers/LogoutController.php')); ?>">Log out</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">

<?php showFlash(); ?>
