<?php
require_once __DIR__ . '/helpers.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

function isLoggedIn(){
    return isset($_SESSION['user_id']);
}

// If an admin disabled this account, end the session on the next page load
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/DatabaseClass.php';
    $activeRow = (new Database())->fetchOne('SELECT is_active FROM users WHERE id = ?', 'i', array($_SESSION['user_id']));
    if (!$activeRow || (int)$activeRow['is_active'] != 1) {
        $_SESSION = array();
        session_regenerate_id(true);
        setFlash('danger', 'Your account is disabled. Please contact the admin.');
        redirect('views/auth_login.php');
    }
}

function currentUserId(){
    if(isset($_SESSION['user_id'])) return $_SESSION['user_id'];
    return null;
}

function currentRole(){
    if(isset($_SESSION['role'])) return $_SESSION['role'];
    return null;
}

function currentUserName(){
    if(isset($_SESSION['full_name'])) return $_SESSION['full_name'];
    return '';
}

function currentHostProfileId(){
    if(isset($_SESSION['host_profile_id'])) return $_SESSION['host_profile_id'];
    return null;
}

function requireLogin(){
    if(!isLoggedIn()){
        setFlash("warning", "Please log in first.");
        redirect('views/auth_login.php');
    }
}

function requireRole(...$roles){
    requireLogin();

    if(!in_array(currentRole(), $roles)){
        setFlash("danger", "You are not allowed to open that page.");
        redirect('index.php');
    }
}

function roleHome($role){
    if($role == 'admin') return 'views/admin_dashboard.php';
    if($role == 'host') return 'views/host_dashboard.php';

    return 'views/stay_list.php';
}

function loginUser($user, $hostProfileId = null){
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['host_profile_id'] = $hostProfileId;
}

function logoutUser(){
    $_SESSION = array();

    if(isset($_COOKIE[session_name()])){
        setcookie(session_name(), '', time() - 54000, '/');
    }
    session_destroy();
}
?>