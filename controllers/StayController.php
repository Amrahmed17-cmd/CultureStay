<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/StayImage.php';

if (!isPost()) redirect('index.php');
$action = postValue('action');
$stayModel = new Stay();

if ($action == 'approve' || $action == 'reject') {

    requireRole('admin');
    $id = (int)postValue('stay_id');
    $stay = $stayModel->findById($id);

    if ($stay && $stay['status'] == 'pending') {
        $status = ($action == 'approve') ? 'approved' : 'rejected';
        if ($stayModel->setStatus($id,$status)) setFlash('success', $action == 'approve' ? 'Listing approved.' : 'Listing rejected.');
    }

    redirect('views/admin_stays.php');

}

requireRole('host');
$hostId = currentHostProfileId();

if (!$hostId) { setFlash('warning','Create your host profile first.'); redirect('views/host_profile_form.php'); }

$id = (int)postValue('stay_id');

if ($action == 'create' || $action == 'update') {

    $data=array('title'=>postValue('title'),'description'=>postValue('description'),'country'=>postValue('country'),'city'=>postValue('city'),'language'=>postValue('language'),'conditions'=>postValue('conditions'),'tasks_required'=>postValue('tasks_required'),'max_guests'=>postValue('max_guests'));
    $errors=$stayModel->validate($data);

    if ($action == 'update' && !$stayModel->isOwnedBy($id,$hostId)) $errors['stay_id']='You cannot edit this listing.';

    if (!empty($errors)) { setErrors($errors); setOld($data); redirect('views/host_stay_form.php' . ($id ? '?id='.$id : '')); }

    if ($action == 'create') $id=$stayModel->create($hostId,$data); else $stayModel->update($id,$hostId,$data);

    if ($id) {

        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] != 4) {

            $dir = defined('UPLOAD_STAYS_DIR') ? UPLOAD_STAYS_DIR : __DIR__ . '/../uploads/stays';
            $path = uploadImage($_FILES['main_image'],$dir);
            if ($path) $stayModel->setMainImage($id,'uploads/stays/'.basename($path));

        }
        setFlash('success','Listing submitted — waiting for admin approval.');
        redirect('views/host_dashboard.php');
    }
    setFlash('danger','Listing could not be saved.'); redirect('views/host_stay_form.php');

}

if ($action == 'pause' || $action == 'reopen') {

    if (!$stayModel->isOwnedBy($id,$hostId)) { setFlash('danger','You cannot change this listing.'); redirect('views/host_dashboard.php'); }
    $stay=$stayModel->findById($id);
    $allowed = ($action=='pause' && $stay['status']=='approved') || ($action=='reopen' && $stay['status']=='unavailable');

    if ($allowed) { $stayModel->setStatus($id,$action=='pause'?'unavailable':'pending'); setFlash('success','Listing status updated.'); }

    else setFlash('warning','This action is not available for the current status.');
    redirect('views/host_dashboard.php');

}

if ($action == 'delete') {

    if ($stayModel->deleteOwned($id,$hostId)) setFlash('success','Listing deleted.');
    else setFlash('warning','This listing cannot be deleted because it already has requests. Pause it instead.');
    redirect('views/host_dashboard.php');

}

if ($action == 'delete_image') {

    if (!defined('STAY_IMAGE_GALLERY_ENABLED') || !STAY_IMAGE_GALLERY_ENABLED) { setFlash('warning','Photo gallery is not enabled yet.'); redirect('views/host_dashboard.php'); }
    $imageId=(int)postValue('image_id');
    (new StayImage())->remove($imageId,$hostId);
    setFlash('success','Photo deleted.');
    redirect('views/host_stay_form.php?id='.$id);

}
redirect('views/host_dashboard.php');
