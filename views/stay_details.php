<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/Review.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$stay=(new Stay())->findById($id);
if (!$stay) { http_response_code(404); $pageTitle='Stay not found'; require_once __DIR__ . '/../include/header.php'; echo '<div class="cs-empty"><p class="mb-2">This stay does not exist or was removed.</p><a class="btn btn-outline-primary btn-sm" href="' . e(url('views/stay_list.php')) . '">Browse stays</a></div>'; require_once __DIR__ . '/../include/footer.php'; exit; }
$isOwner=isLoggedIn() && currentRole()=='host' && currentHostProfileId()==$stay['host_profile_id'];
if ($stay['status']!='approved' && !$isOwner && currentRole()!='admin') { $pageTitle='Stay unavailable'; require_once __DIR__ . '/../include/header.php'; echo '<div class="cs-empty"><p class="mb-2">This stay is not available right now.</p><a class="btn btn-outline-primary btn-sm" href="' . e(url('views/stay_list.php')) . '">Browse stays</a></div>'; require_once __DIR__ . '/../include/footer.php'; exit; }
$reviewModel = new Review();
$reviews=$reviewModel->getForStay($id);
$avgRating=$reviewModel->averageFor($stay['host_user_id']);
$hostReviewCount=$reviewModel->countFor($stay['host_user_id']);
$pageTitle=$stay['title']; require_once __DIR__ . '/../include/header.php';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo e(url('views/stay_list.php')); ?>">Stays</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo e($stay['title']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <!-- Left: the stay -->
    <div class="col-lg-8">
        <img class="cs-detail-img rounded-3 mb-4" src="<?php echo e(stayImage($stay)); ?>" alt="<?php echo e($stay['title']); ?>">

        <h1 class="h2 mb-1"><?php echo e($stay['title']); ?></h1>
        <p class="text-muted mb-2"><?php echo e($stay['city'] . ', ' . $stay['country']); ?></p>
        <div class="mb-4">
            <span class="badge bg-info"><?php echo e($stay['language']); ?></span>
            <span class="badge bg-light text-dark border">Up to <?php echo e($stay['max_guests']); ?> guest<?php echo $stay['max_guests'] > 1 ? 's' : ''; ?></span>
            <?php if ($stay['status'] != 'approved') echo statusBadge($stay['status']); ?>
        </div>

        <h2 class="h5">About this stay</h2>
        <p class="mb-4"><?php echo nl2br(e($stay['description'])); ?></p>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <h3 class="h6">House conditions</h3>
                    <p class="mb-0 small"><?php echo nl2br(e($stay['conditions'])); ?></p>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card h-100"><div class="card-body">
                    <h3 class="h6">The exchange</h3>
                    <p class="mb-0 small"><?php echo nl2br(e($stay['tasks_required'])); ?></p>
                </div></div>
            </div>
        </div>

        <h2 class="h5">Reviews <span class="text-muted fw-normal">(<?php echo count($reviews); ?>)</span></h2>
        <?php foreach($reviews as $review){ ?>
            <div class="border rounded p-3 mb-2 bg-white">
                <div class="d-flex justify-content-between">
                    <strong><?php echo e($review['reviewer_name'] ?? 'Guest'); ?></strong>
                    <span class="text-warning"><?php echo e(starRating($review['rating'] ?? 0)); ?></span>
                </div>
                <p class="mb-0 small text-muted"><?php echo e($review['comment'] ?? ''); ?></p>
            </div>
        <?php } ?>
        <?php if (empty($reviews)) { ?><p class="text-muted">No reviews yet.</p><?php } ?>
    </div>

    <!-- Right: host + request -->
    <div class="col-lg-4">
        <div class="cs-sticky">
            <div class="card"><div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <img src="<?php echo e(avatarImage($stay['host_avatar'])); ?>" class="cs-avatar me-3" alt="">
                    <div>
                        <div class="small text-muted">Hosted by</div>
                        <strong><?php echo e($stay['host_name']); ?></strong>
                    </div>
                </div>
                <p class="small mb-1"><span class="text-muted">Speaks:</span> <?php echo e($stay['host_languages']); ?></p>
                <p class="small mb-3"><span class="text-warning"><?php echo e(starRating($avgRating)); ?></span> <span class="text-muted">(<?php echo e($hostReviewCount); ?> review<?php echo $hostReviewCount == 1 ? '' : 's'; ?>)</span></p>
                <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('views/profile_public.php?id='.$stay['host_user_id'])); ?>">View profile</a>
            </div></div>

            <?php if (currentRole()=='traveler' && isLoggedIn()) { include __DIR__.'/partial_request_form.php'; }
            elseif(!isLoggedIn()){ ?>
                <a class="btn btn-primary w-100 mt-3" href="<?php echo e(url('views/auth_login.php?return_to='.rawurlencode('views/stay_details.php?id='.$id))); ?>">Log in to request</a>
            <?php } elseif($isOwner){ ?>
                <a class="btn btn-primary w-100 mt-3" href="<?php echo e(url('views/host_stay_form.php?id='.$id)); ?>">Edit listing</a>
            <?php } ?>
            <?php if (isLoggedIn() && !$isOwner && currentRole() != 'admin') { ?>
                <p class="text-center small mt-3 mb-0"><a class="text-muted" href="<?php echo e(url('views/complaint_form.php?stay_id='.$id)); ?>">Report this listing</a></p>
            <?php } ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
