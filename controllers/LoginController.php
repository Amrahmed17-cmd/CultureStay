<?php

require_once __DIR__.'/../include/auth.php';
require_once __DIR__.'/../models/User.php';

$hostProfileFile = __DIR__ . '/../models/HostProfile.php';
if (file_exists($hostProfileFile)) {
    require_once $hostProfileFile;
}

if (!isPost())
    redirect('views/auth_login.php');

$email = postValue("email");
$password = $_POST["password"] ?? '';
$returnTo = postValue('returnTo');

$user = new User();

if ($user->login($email, $password)) {
    $hostProfileId = null;

    if ($user->getRole() == 'host' && class_exists('HostProfile')) {
        $hostProfile = new HostProfile();
        $hostProfileId = $hostProfile->getHostProfileId($user->getID());
    }

    loginUser($user->toSessionArray(), $hostProfileId);

    if (strpos($returnTo, 'views/') === 0 && strpos($returnTo, '..') === false) {
        redirect($returnTo);
    }

    redirect(roleHome($user->getRole()));
}

if ($user->getLastError() == 'inactive') {
    setFlash('danger', 'Your account is disabled. Please contact the admin.');
} else {
    setFlash('danger', 'Wrong email or password.');
}

setOld(array('email' => $email));
redirect('views/auth_login.php');
?>