<?php
require_once __DIR__ . '/../include/auth.php';
requireRole('traveler', 'host');
require_once __DIR__ . '/../models/Message.php';
$pageTitle = 'Messages';
$messageModel = new Message();
$conversations = $messageModel->getConversations(currentUserId());
require_once __DIR__ . '/../include/header.php';
?>
<div class="cs-narrow cs-narrow-wide">
    <div class="cs-page-head">
        <h1 class="h2 mb-0">Messages</h1>
    </div>

    <?php if (empty($conversations)) { ?>
        <div class="cs-empty">No conversations yet. A conversation starts when a stay request is sent.</div>
    <?php } else { ?>
        <div class="card"><div class="list-group list-group-flush">
            <?php foreach ($conversations as $conversation) { $unread = (int)$conversation['unread_count']; ?>
                <a href="<?php echo e(url('views/message_thread.php?request_id=' . $conversation['request_id'])); ?>" class="list-group-item list-group-item-action py-3 <?php echo $unread > 0 ? 'cs-unread' : ''; ?>">
                    <div class="d-flex align-items-center">
                        <img src="<?php echo e(stayImage(array('main_image' => $conversation['main_image'], 'id' => $conversation['request_id']))); ?>" class="cs-inbox-thumb rounded me-3" alt="">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between">
                                <strong><?php echo e($conversation['other_name']); ?></strong>
                                <small class="text-muted"><?php echo e(formatDate($conversation['last_time'] ?? '')); ?></small>
                            </div>
                            <div class="small text-muted"><?php echo e($conversation['stay_title']); ?></div>
                            <div class="d-flex justify-content-between">
                                <small class="text-truncate"><?php echo e(excerpt($conversation['last_message'] ?? 'No messages yet.', 80)); ?></small>
                                <?php if ($unread > 0) { ?><span class="badge rounded-pill bg-primary ms-2"><?php echo $unread; ?></span><?php } ?>
                            </div>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div></div>
    <?php } ?>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
