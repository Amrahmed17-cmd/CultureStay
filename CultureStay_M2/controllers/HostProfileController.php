<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/HostProfile.php';

requireRole('host');
if (!isPost() || postValue('action') != 'save') redirect('views/host_profile_form.php');

$data = array('bio' => postValue('bio'), 'languages' => postValue('languages'), 'country' => postValue('country'), 'city' => postValue('city'));
$profile = new HostProfile();
$errors = $profile->validate($data);

if (!empty($errors)) { setErrors($errors); setOld($data); redirect('views/host_profile_form.php'); }

if ($profile->save(currentUserId(), $data)) {
    $_SESSION['host_profile_id'] = $profile->getIdForUser(currentUserId());
    setFlash('success', 'Host profile saved.');
    redirect('views/host_dashboard.php');
}

setFlash('danger', 'Profile could not be saved.');
redirect('views/host_profile_form.php');
