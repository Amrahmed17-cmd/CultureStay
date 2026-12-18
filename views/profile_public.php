<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/HostProfile.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../models/TravelerProfile.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$user=(new User())->findById($id);
if(!$user){ http_response_code(404); $pageTitle='Profile not found'; require_once __DIR__.'/../include/header.php'; echo '<div class="cs-empty">Profile not found.</div>'; require_once __DIR__.'/../include/footer.php'; exit; }
$hostProfile=null; $travelerProfile=null; $stays=array();
if($user['role']=='host'){ $hostProfile=(new HostProfile())->findByUser($id); if($hostProfile)$stays=(new Stay())->getByHost($hostProfile['id'],true); }
if($user['role']=='traveler'){ $travelerProfile=(new TravelerProfile())->findByUser($id); }
$reviewModel=new Review(); $reviews=$reviewModel->getForUser($id); $average=$reviewModel->averageFor($id); $reviewCount=$reviewModel->countFor($id);
$pageTitle=$user['full_name']; require_once __DIR__.'/../include/header.php';
$canReport = isLoggedIn() && currentUserId() != $id && $user['role'] != 'admin';
?>
<!-- Profile header -->
<div class="card mb-4"><div class="card-body p-4">
    <div class="d-flex flex-wrap align-items-center">
        <img src="<?php echo e(avatarImage($user['profile_image'])); ?>" class="cs-avatar cs-avatar-xl me-4 mb-2" alt="<?php echo e($user['full_name']); ?>">
        <div class="flex-grow-1">
            <h1 class="h3 mb-1"><?php echo e($user['full_name']); ?></h1>
            <div class="mb-1">
                <span class="badge bg-info"><?php echo e(ucfirst($user['role'])); ?></span>
                <?php if ($hostProfile && $hostProfile['city']) { ?><span class="small text-muted ms-1"><?php echo e($hostProfile['city'] . ', ' . $hostProfile['country']); ?></span><?php } ?>
            </div>
            <div class="small"><span class="text-warning"><?php echo e(starRating($average)); ?></span> <span class="text-muted"><?php echo e($reviewCount); ?> review<?php echo $reviewCount == 1 ? '' : 's'; ?> · member since <?php echo e(formatDate($user['created_at'])); ?></span></div>
        </div>
        <?php if ($canReport) { ?><a class="btn btn-sm btn-outline-secondary" href="<?php echo e(url('views/complaint_form.php?user_id=' . $id)); ?>">Report</a><?php } ?>
    </div>
</div></div>

<div class="row g-4">
    <!-- About -->
    <div class="col-lg-4">
        <div class="card"><div class="card-body">
            <h2 class="h5">About</h2>
            <?php if ($hostProfile) { ?>
                <p class="small"><?php echo nl2br(e($hostProfile['bio'])); ?></p>
                <p class="small mb-0"><span class="text-muted">Speaks:</span> <?php echo e($hostProfile['languages']); ?></p>
            <?php } elseif ($travelerProfile) { ?>
                <p class="small"><?php echo nl2br(e($travelerProfile['bio'])); ?></p>
                <p class="small mb-1"><span class="text-muted">Skills:</span> <?php echo e($travelerProfile['skills']); ?></p>
                <p class="small mb-1"><span class="text-muted">Interests:</span> <?php echo e($travelerProfile['interests']); ?></p>
                <p class="small mb-0"><span class="text-muted">Speaks:</span> <?php echo e($travelerProfile['languages']); ?></p>
            <?php } else { ?>
                <p class="small text-muted mb-0">No details yet.</p>
            <?php } ?>
        </div></div>
    </div>

    <!-- Stays and reviews -->
    <div class="col-lg-8">
        <?php if ($hostProfile) { ?>
            <h2 class="h5">Stays by <?php echo e($user['full_name']); ?></h2>
            <div class="row">
                <?php $cardCols = 'col-12 col-md-6'; foreach($stays as $stay){ include __DIR__ . '/partial_stay_card.php'; } ?>
                <?php if (empty($stays)) { ?><div class="col-12"><p class="text-muted small">No live stays right now.</p></div><?php } ?>
            </div>
        <?php } ?>

        <h2 class="h5">Reviews</h2>
        <?php foreach($reviews as $review){ ?>
            <div class="border rounded p-3 mb-2 bg-white">
                <div class="d-flex justify-content-between">
                    <strong><?php echo e($review['reviewer_name'] ?? 'Member'); ?></strong>
                    <span class="text-warning"><?php echo e(starRating($review['rating'] ?? 0)); ?></span>
                </div>
                <div class="small text-muted mb-1"><?php echo e($review['stay_title'] ?? ''); ?></div>
                <p class="mb-0 small"><?php echo e($review['comment'] ?? ''); ?></p>
            </div>
        <?php } ?>
        <?php if(empty($reviews)){ ?><p class="text-muted small">No reviews yet.</p><?php } ?>
    </div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
