<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Complaint.php';

if (!isPost()) redirect('index.php');

$action = postValue('action');
$complaintModel = new Complaint();

if ($action == 'create') {
    requireLogin();

    $data = array(
        'subject' => postValue('subject'),
        'details' => postValue('details'),
        'reported_user_id' => postValue('reported_user_id'),
        'stay_id' => postValue('stay_id')
    );

    $errors = $complaintModel->validate($data);

    if (!empty($errors)) {
        setErrors($errors);
        setOld($data);
        setFlash('danger', 'Please correct the complaint form.');
        redirect('views/complaint_form.php');
    }

    if ($complaintModel->create(currentUserId(), $data)) {
        setFlash('success', 'Thank you — the admin will review your report.');
    } else {
        setFlash('danger', 'Could not send your report. Please try again.');
    }
    redirect('index.php');
}

if ($action == 'resolve' || $action == 'dismiss') {
    requireRole('admin');

    $complaintId = (int)postValue('complaint_id');
    $status = ($action == 'resolve') ? 'resolved' : 'dismissed';

    if ($complaintId > 0 && $complaintModel->setStatus($complaintId, $status, postValue('admin_note'))) {
        setFlash('success', 'Complaint updated.');
    } else {
        setFlash('danger', 'Could not update this complaint.');
    }
    redirect('views/admin_complaints.php');
}

setFlash('danger', 'Invalid complaint action.');
redirect('index.php');
?>