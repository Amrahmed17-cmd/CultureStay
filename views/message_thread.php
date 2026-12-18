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
<div class="cs-narrow cs-narrow-wide">
    <a class="small text-decoration-none" href="<?php echo e(url('views/message_inbox.php')); ?>">&larr; All messages</a>

    <div class="card mt-2">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="h5 mb-1"><?php echo e($otherName); ?></h1>
                    <div class="small text-muted"><?php echo e($request['stay_title']); ?> · <?php echo e(formatDate($request['start_date'])); ?> - <?php echo e(formatDate($request['end_date'])); ?></div>
                </div>
                <?php echo statusBadge($request['status']); ?>
            </div>
        </div>

        <div id="thread" class="card-body">
            <?php foreach ($messages as $message) { $own = (int)$message['sender_id'] == (int)currentUserId(); ?>
                <div class="mb-3 <?php echo $own ? 'text-end' : 'text-start'; ?>">
                    <div class="d-inline-block rounded-3 px-3 py-2 text-start <?php echo $own ? 'bg-primary text-white msg-own' : 'bg-light msg-other'; ?>" style="max-width:80%;">
                        <div class="small fw-semibold"><?php echo e($message['sender_name']); ?></div>
                        <div style="white-space:pre-wrap"><?php echo e($message['message_text']); ?></div>
                        <small class="opacity-75"><?php echo e(date('d M, H:i', strtotime($message['created_at']))); ?></small>
                    </div>
                </div>
            <?php } ?>
            <?php if (empty($messages)) { ?><p class="text-muted text-center small my-4">No messages yet. Say hello!</p><?php } ?>
        </div>

        <div class="card-footer bg-white py-3">
            <?php if ($request['status'] == 'refused') { ?>
                <div class="text-muted small text-center">This conversation is closed.</div>
            <?php } else { ?>
                <form id="message-form" action="<?php echo e(url('controllers/MessageController.php')); ?>" method="post">
                    <input type="hidden" name="action" value="send"><input type="hidden" name="request_id" value="<?php echo (int)$requestId; ?>">
                    <div class="input-group">
                        <textarea name="message_text" class="form-control" rows="1" maxlength="2000" placeholder="Write a message... (Enter to send)" aria-label="Message" required></textarea>
                        <button class="btn btn-primary" type="submit">Send</button>
                    </div>
                </form>
            <?php } ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
