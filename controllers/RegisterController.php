<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';

if (isLoggedIn()) {
    redirect(roleHome(currentRole()));
}

if (!isPost()){
    redirect('views/auth_register.php');
}

$data = array(
    'full_name' => postValue('full_name'),
    'email' => postValue('email'),
    'phone' => postValue('phone'),
    'password' => $_POST['password'] ?? '',
    'password_confirm' => $_POST['password_confirm'] ?? '',
    'role' => postValue('role')
);

$user = new User();
$errors = $user->validate($data);

if (empty($errors) && $user->emailExists($data['email'])) {
    $errors['email'] = 'This email is already registered.';
}

if (!empty($errors)) {
    setErrors($errors);
    setOld($data);
    redirect('views/auth_register.php');
}

$userID = $user->register($data);

if ($userID != false) {
    $user->login($data['email'], $data['password']);
    loginUser($user->toSessionArray(), null);

    if ($data['role'] == 'host') {
        setFlash('success', 'Complete your host profile to publish stays.');
        redirect('views/host_profile_form.php');
    } else {
        setFlash('success', 'Welcome to CultureStay!');
        redirect('views/stay_list.php');
    }
}

setFlash('danger', 'Registration could not be completed. Please try again.');
setOld($data);
redirect('views/auth_register.php');
?>