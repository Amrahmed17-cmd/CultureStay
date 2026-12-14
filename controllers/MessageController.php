<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/StayRequest.php';

requireLogin();
if (!isPost()) redirect('views/message_inbox.php');
$action = postValue('action');
$requestId = (int)postValue('request_id');
$requestModel = new StayRequest();
$messageModel = new Message();

if (!$requestModel->isParticipant($requestId, currentUserId())) {
    if (postValue('ajax') == '1') {
        header('Content-Type: application/json');
        echo json_encode(array('success' => false, 'message' => 'You are not part of this conversation.'));
        exit;
    }
    setFlash('danger', 'You are not part of this conversation.');
    redirect('views/message_inbox.php');
}

if ($action == 'send') {
    $text = postValue('message_text');
    $request = $requestModel->findWithParties($requestId);
    $success = $request && $messageModel->send($requestId, currentUserId(), $text);
    if (postValue('ajax') == '1') {
        header('Content-Type: application/json');
        $data = array();
        if ($success) {
            $data = array('sender_name' => currentUserName(), 'text' => $text, 'time' => date('H:i'));
        }
        echo json_encode(array('success' => (bool)$success, 'message' => $success ? 'Message sent.' : 'Message could not be sent.', 'data' => $data));
        exit;
    }
    setFlash($success ? 'success' : 'danger', $success ? 'Message sent.' : 'Message could not be sent.');
} elseif ($action == 'mark_read') {
    $updated = $messageModel->markRead($requestId, currentUserId());
    if (postValue('ajax') == '1') {
        header('Content-Type: application/json');
        echo json_encode(array('updated' => $updated));
        exit;
    }
}
redirect('views/message_thread.php?request_id=' . $requestId);
?>
