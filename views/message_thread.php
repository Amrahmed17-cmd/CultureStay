<?php
require_once __DIR__ . '/../include/auth.php';
requireRole('traveler', 'host');
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../models/StayRequest.php';
$requestId = isset($_GET['request_id']) ? (int)$_GET['request_id'] : 0;
$requestModel = new StayRequest();
$request = $requestModel->findWithParties($requestId);
if (!$request || !$requestModel->isParticipant($requestId, currentUserId())) {
    setFlash('danger', 'You cannot open this conversation.');
    redirect('views/message_inbox.php');
}
$pageTitle = 'Conversation';
$messageModel = new Message();
$messageModel->markRead($requestId, currentUserId());
$messages = $messageModel->getThread($requestId);
$otherName = currentUserId() == $request['traveler_id'] ? $request['host_name'] : $request['traveler_name'];
require_once __DIR__ . '/../include/header.php';
?>
<div class="container mt-4 mb-5">
    <h2><?php echo e($request['stay_title']); ?></h2>
    <p>Conversation with <?php echo e($otherName); ?> · <?php echo statusBadge($request['status']); ?></p>
    <p><?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?></p>
    <div id="thread" class="border rounded p-3 mb-3" style="min-height:250px;">
        <?php foreach ($messages as $message) { $own = (int)$message['sender_id'] == (int)currentUserId(); ?>
            <div class="mb-3 <?php echo $own ? 'text-end' : 'text-start'; ?>">
                <div class="d-inline-block rounded p-2 <?php echo $own ? 'bg-primary text-white msg-own' : 'bg-light msg-other'; ?>" style="max-width:80%;">
                    <strong><?php echo e($message['sender_name']); ?></strong><br><?php echo nl2br(e($message['message_text'])); ?>
                    <div><small><?php echo e(date('d M, H:i', strtotime($message['created_at']))); ?></small></div>
                </div>
            </div>
        <?php } ?>
    </div>
    <?php if ($request['status'] == 'refused') { ?><div class="alert alert-secondary">This conversation is closed.</div>
    <?php } else { ?>
        <form id="message-form" action="<?php echo e(url('controllers/MessageController.php')); ?>" method="post">
            <input type="hidden" name="action" value="send"><input type="hidden" name="request_id" value="<?php echo (int)$requestId; ?>">
            <div class="input-group"><textarea name="message_text" class="form-control" maxlength="2000" placeholder="Write a message..." required></textarea><button class="btn btn-primary" type="submit">Send</button></div>
        </form>
    <?php } ?>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
