<?php
require_once __DIR__ . "/../include/auth.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/TravelerProfile.php";

requireLogin();

if (!isPost()){
    redirect("views/profile_edit.php");
}

$action = postValue('action');
$userId = currentUserID();
$userModel = new User();

if($action == "update_account"){
    $full_name = postValue('full_name');
    $phone = postValue('phone');
    $errors = array();

    if ($full_name == '') {
        $errors['full_name'] = 'Name is required.';
    } elseif (strlen($full_name) > 100) {
        $errors['full_name'] = 'Name must not exceed 100 characters.';
    }

    if (strlen($phone) > 30) {
        $errors['phone'] = 'Phone must not exceed 30 characters.';
    }

    $data = array('full_name' => $full_name, 'phone' => $phone);

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] != 4) {
        $imagePath = uploadImage($_FILES['profile_image'], __DIR__ . '/../uploads/profiles');
        if ($imagePath == null) {
            $errors['profile_image'] = 'Please choose a valid image (maximum 2 MB).';
        } else {
            $data['profile_image'] = $imagePath;
        }
    }

    if (!empty($errors)) {
        setErrors($errors);
        setOld($data);
        redirect('views/profile_edit.php');
    }

    if ($userModel->updateProfile($userId, $data)) {
        $_SESSION['full_name'] = $full_name;
        setFlash('success', 'Profile updated.');
    } else {
        setFlash('danger', 'Could not update your profile.');
    }

    redirect('views/profile_edit.php');
}

if ($action == "save_traveler_profile") {
    requireRole('traveler');

    $profileModel = new TravelerProfile();
    $data = array(
        'bio' => postValue('bio'),
        'skills' => postValue('skills'),
        'interests' => postValue('interests'),
        'languages' => postValue('languages'),
        'country' => postValue('country')
    );

    $errors = $profileModel->validate($data);
    if(!empty($errors)) {
        setErrors($errors);
        setOld($data);
        redirect('views/profile_edit.php');
    }

    if ($profileModel->save($userId, $data)) {
        setFlash('success', 'Profile updated.');
    } else {
        setFlash('danger', 'Could not update your profile.');
    }

    redirect('views/profile_edit.php');
}
?>