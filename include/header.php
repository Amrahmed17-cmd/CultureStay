<?php
require_once __DIR__ . '/auth.php';

if (file_exists(__DIR__ . '/../models/Message.php')) require_once __DIR__ . '/../models/Message.php';

if (file_exists(__DIR__ . '/../models/StayRequest.php')) require_once __DIR__ . '/../models/StayRequest.php';

if (!isset($pageTitle)) $pageTitle = 'CultureStay';

$unreadMessages = 0;
$pendingRequests = 0;

if (isLoggedIn() && class_exists('Message')) { $messageModel = new Message(); $unreadMessages = $messageModel->countUnread(currentUserId()); }

if (isLoggedIn() && currentRole() == 'host' && class_exists('StayRequest')) { $requestModel = new StayRequest(); $pendingRequests = $requestModel->countPendingForHost(currentHostProfileId()); }

// One navbar link. The link of the page you are on gets the "active" class.
$currentPage = basename($_SERVER['SCRIPT_NAME']);
if ($currentPage == 'host_stay_form.php' && isset($_GET['id'])) $currentPage = 'host_dashboard.php'; // editing, not adding
function navItem($path, $label, $badge = '')
{
    global $currentPage;
    $active = (basename($path) == $currentPage) ? ' active' : '';
    $aria = $active ? ' aria-current="page"' : '';
    echo '<li class="nav-item"><a class="nav-link' . $active . '"' . $aria . ' href="' . e(url($path)) . '">' . e($label) . $badge . '</a></li>';
}
function navBadge($count, $color)
{
    if ($count > 0) return ' <span class="badge bg-' . $color . '">' . e($count) . '</span>';
    return '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> · CultureStay</title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(url('assets/images/logo.svg')); ?>">
    <link rel="stylesheet" href="<?php echo e(url('assets/css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(url('assets/css/style.css')); ?>">
</head>

<body data-base-url="<?php echo e(BASE_URL); ?>">

<nav class="navbar navbar-expand-lg navbar-dark cs-navbar">
    <div class="container">
        <a class="navbar-brand cs-logo" href="<?php echo e(url('index.php')); ?>" aria-label="CultureStay home">
            <img src="<?php echo e(url('assets/images/logo.svg')); ?>" alt="" width="36" height="36">
            <span class="cs-logo-text"><span class="cs-logo-name">Culture<b>Stay</b></span><small>Live local, share culture</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <?php if (!isLoggedIn()) {
                    navItem('views/stay_list.php', 'Stays');
                    navItem('views/auth_login.php', 'Log in');
                    echo '<li class="nav-item ms-lg-2"><a class="btn btn-light btn-sm mt-1" href="' . e(url('views/auth_register.php')) . '">Register</a></li>';
                } elseif (currentRole() == 'traveler') {
                    navItem('views/stay_list.php', 'Stays');
                    navItem('views/traveler_requests.php', 'My requests');
                    navItem('views/message_inbox.php', 'Messages', navBadge($unreadMessages, 'danger'));
                    navItem('views/profile_edit.php', 'Profile');
                    navItem('controllers/LogoutController.php', 'Log out');
                } elseif (currentRole() == 'host') {
                    navItem('views/host_dashboard.php', 'Dashboard');
                    navItem('views/host_requests.php', 'Requests', navBadge($pendingRequests, 'warning'));
                    navItem('views/message_inbox.php', 'Messages', navBadge($unreadMessages, 'danger'));
                    navItem('views/host_stay_form.php', 'Add stay');
                    navItem('views/host_profile_form.php', 'Profile');
                    navItem('controllers/LogoutController.php', 'Log out');
                } elseif (currentRole() == 'admin') {
                    navItem('views/admin_dashboard.php', 'Dashboard');
                    navItem('views/admin_stays.php', 'Listings');
                    navItem('views/admin_users.php', 'Users');
                    navItem('views/admin_complaints.php', 'Complaints');
                    navItem('controllers/LogoutController.php', 'Log out');
                } ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">

<?php showFlash(); ?>
