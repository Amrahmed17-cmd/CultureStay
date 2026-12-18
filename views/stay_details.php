<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/Review.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$stay=(new Stay())->findById($id);
if (!$stay) { http_response_code(404); $pageTitle='Stay not found'; require_once __DIR__ . '/../include/header.php'; echo '<h1>Stay not found.</h1>'; require_once __DIR__ . '/../include/footer.php'; exit; }
$isOwner=isLoggedIn() && currentRole()=='host' && currentHostProfileId()==$stay['host_profile_id'];
if ($stay['status']!='approved' && !$isOwner && currentRole()!='admin') { $pageTitle='Stay unavailable'; require_once __DIR__ . '/../include/header.php'; echo '<p>This stay is not available.</p>'; require_once __DIR__ . '/../include/footer.php'; exit; }
$reviewModel = new Review();
$reviews=$reviewModel->getForStay($id);
$avgRating=$reviewModel->averageFor($stay['host_user_id']);
$pageTitle=$stay['title']; require_once __DIR__ . '/../include/header.php';
?>
<div class="row"><div class="col-lg-8"><img class="img-fluid rounded mb-3 w-100" src="<?php echo e(url($stay['main_image']?:'assets/images/stay-placeholder.jpg')); ?>" alt="Stay photo"><h1><?php echo e($stay['title']); ?></h1><p><?php echo e($stay['city'].' · '.$stay['country']); ?> · <span class="badge bg-info"><?php echo e($stay['language']); ?></span></p><p>Maximum guests: <?php echo e($stay['max_guests']); ?></p><p><?php echo nl2br(e($stay['description'])); ?></p><div class="card p-3 mb-3"><h4>Conditions</h4><p><?php echo nl2br(e($stay['conditions'])); ?></p><h4>Tasks required (the exchange)</h4><p><?php echo nl2br(e($stay['tasks_required'])); ?></p></div><h3>Reviews</h3><p><?php echo e(starRating($avgRating)); ?></p><?php foreach($reviews as $review){ ?><div class="border rounded p-3 mb-2"><strong><?php echo e($review['reviewer_name'] ?? 'Guest'); ?></strong><p><?php echo e($review['comment'] ?? ''); ?></p></div><?php } ?></div>
<div class="col-lg-4"><div class="card p-3 sticky-top"><h4>Host</h4><p><?php echo e($stay['host_name']); ?></p><p><?php echo e($stay['host_languages']); ?></p><p>Rating: <?php echo e(starRating($avgRating)); ?></p><a href="<?php echo e(url('views/profile_public.php?id='.$stay['host_user_id'])); ?>">View profile</a>
<?php if (currentRole()=='traveler' && isLoggedIn()) { if(file_exists(__DIR__.'/partial_request_form.php')) include __DIR__.'/partial_request_form.php'; else echo '<p class="mt-3">Request form will be available from Member 3.</p>'; } elseif(!isLoggedIn()){ ?><a class="btn btn-primary mt-3" href="<?php echo e(url('views/auth_login.php?return_to='.rawurlencode('views/stay_details.php?id='.$id))); ?>">Log in to request</a><?php } elseif($isOwner){ ?><a class="btn btn-primary mt-3" href="<?php echo e(url('views/host_stay_form.php?id='.$id)); ?>">Edit listing</a><?php } ?></div></div></div>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
