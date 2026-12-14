<?php
require_once __DIR__ . 'helpers.php';

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

function isLoggedIn(){
    return isset($_SESSION['user_id']);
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
    if(isLoggedIn()){
        setFlash("Please sign in to access this page.");
        redirect('views/auth_login.php');
    }
}

function requireRole(...$roles){
    requireLogin();

    if(!in_array(currentRole(), $roles)){
        setFlash("You are not authorized to access this page.");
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
    $_Session['role'] = $user['role'];
    $_Session['full_name'] = $user['full_name'];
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