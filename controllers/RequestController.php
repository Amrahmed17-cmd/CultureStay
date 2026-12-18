<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/StayRequest.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../include/DatabaseClass.php';

if (!isPost()) redirect('index.php');
$action = postValue('action');
$requestModel = new StayRequest();

if ($action == 'create') {
    requireRole('traveler');
    $stayId = (int)postValue('stay_id');
    $stayModel = new Stay();
    $stay = $stayModel->findById($stayId);
    if (!$stay || $stay['status'] != 'approved') {
        setFlash('danger', 'This stay is not available.');
        redirect('views/stay_list.php');
    }

    $data = array('start_date' => postValue('start_date'), 'end_date' => postValue('end_date'), 'message' => postValue('message'));
    $errors = $requestModel->validate($data);
    if (!empty($errors)) {
        setErrors($errors); setOld($data);
        redirect('views/stay_details.php?id=' . $stayId . '#request');
    }

    $db = new Database();
    $db->begin();
    if ($requestModel->hasOverlap($stayId, $data['start_date'], $data['end_date'])) {
        $db->rollback();
        setFlash('danger', 'These dates are not available.');
        redirect('views/stay_details.php?id=' . $stayId . '#request');
    }
    $newId = $requestModel->create($stayId, currentUserId(), $data['start_date'], $data['end_date'], $data['message']);
    if ($newId) {
        $db->commit();
        clearFormState();
        setFlash('success', 'Request sent. The host will reply soon.');
        redirect('views/traveler_requests.php');
    }
    $db->rollback();
    setFlash('danger', 'The request could not be sent. Please try again.');
    redirect('views/stay_details.php?id=' . $stayId . '#request');
}

if ($action == 'cancel') {
    requireRole('traveler');
    $cancelled = $requestModel->cancel((int)postValue('request_id'), currentUserId());
    if (postValue('ajax') == '1') {
        header('Content-Type: application/json');
        echo json_encode(array('success' => $cancelled, 'message' => $cancelled ? 'Request cancelled.' : 'Only your own pending requests can be cancelled.'));
        exit;
    }
    setFlash($cancelled ? 'success' : 'danger', $cancelled ? 'Request cancelled.' : 'Only your own pending requests can be cancelled.');
    redirect('views/traveler_requests.php');
}

requireRole('host');
$requestId = (int)postValue('request_id');
$hostProfileId = currentHostProfileId();
$success = false;
if ($action == 'accept') $success = $requestModel->accept($requestId, $hostProfileId);
elseif ($action == 'refuse') $success = $requestModel->refuse($requestId, $hostProfileId);
elseif ($action == 'complete') $success = $requestModel->complete($requestId, $hostProfileId);

if ($success) {
    $messages = array('accept' => 'Request accepted.', 'refuse' => 'Request refused.', 'complete' => 'Request marked as completed.');
    setFlash('success', $messages[$action]);
} else {
    $error = $requestModel->getLastError();
    $messages = array('overlap' => 'Another request already uses these dates.', 'not_owner' => 'This request is not for one of your stays.', 'wrong_status' => 'This request was already answered.', 'not_finished' => 'You can complete it only after the end date.');
    setFlash('danger', $messages[$error] ?? 'The action could not be completed.');
}
redirect('views/host_requests.php');
?>
