<?php
require_once __DIR__ . '/../include/auth.php';
requireRole('traveler', 'host');
require_once __DIR__ . '/../models/Message.php';
$pageTitle = 'Messages';
$messageModel = new Message();
$conversations = $messageModel->getConversations(currentUserId());
require_once __DIR__ . '/../include/header.php';
?>
<div class="container mt-4 mb-5">
    <h2>Messages</h2>
    <?php if (empty($conversations)) { ?><div class="alert alert-info">No conversations yet.</div><?php } ?>
    <div class="list-group">
        <?php foreach ($conversations as $conversation) { ?>
            <a href="<?php echo e(url('views/message_thread.php?request_id=' . $conversation['request_id'])); ?>" class="list-group-item list-group-item-action">
                <div class="d-flex justify-content-between">
                    <div><strong><?php echo e($conversation['other_name']); ?></strong><div><?php echo e($conversation['stay_title']); ?></div>
                    <small class="text-muted"><?php echo e(excerpt($conversation['last_message'] ?? 'No messages yet.')); ?></small></div>
                    <div class="text-end"><small><?php echo e(formatDate($conversation['last_time'] ?? '')); ?></small>
                    <?php if ($conversation['unread_count'] > 0) { ?><span class="badge bg-primary"><?php echo (int)$conversation['unread_count']; ?></span><?php } ?></div>
                </div>
            </a>
        <?php } ?>
    </div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
