<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/HostProfile.php';
require_once __DIR__ . '/../models/Stay.php';
require_once __DIR__ . '/../models/Review.php';
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$user=(new User())->findById($id);
if(!$user){ $pageTitle='Profile not found'; require_once __DIR__.'/../include/header.php'; echo '<p>Profile not found.</p>'; require_once __DIR__.'/../include/footer.php'; exit; }
$hostProfile=null; $travelerProfile=null; $stays=array(); $reviews=array(); $average=0; $reviewCount=0;
if($user['role']=='host'){ $hostProfile=(new HostProfile())->findByUser($id); if($hostProfile)$stays=(new Stay())->getByHost($hostProfile['id'],true); }
if($user['role']=='traveler' && file_exists(__DIR__.'/../models/TravelerProfile.php')){ require_once __DIR__.'/../models/TravelerProfile.php'; $travelerProfile=(new TravelerProfile())->findByUser($id); }
if(class_exists('Review')){ $reviewModel=new Review(); $reviews=$reviewModel->getForUser($id); $average=$reviewModel->averageFor($id); $reviewCount=$reviewModel->countFor($id); }
$pageTitle=$user['full_name']; require_once __DIR__.'/../include/header.php';
?>
<div class="card p-4 mb-4"><div class="d-flex align-items-center"><img src="<?php echo e(url($user['profile_image']?:'assets/images/default-avatar.png')); ?>" width="90" height="90" class="rounded-circle me-3" alt="Avatar"><div><h1><?php echo e($user['full_name']); ?></h1><span class="badge bg-info"><?php echo e(ucfirst($user['role'])); ?></span><p class="mb-0">Member since <?php echo e(formatDate($user['created_at'])); ?></p><p><?php echo e(starRating($average)); ?> (<?php echo e($reviewCount); ?> reviews)</p></div></div></div>
<h2>About</h2>
<?php if($hostProfile){ ?><p><?php echo nl2br(e($hostProfile['bio'])); ?></p><p>Languages: <?php echo e($hostProfile['languages']); ?></p><p><?php echo e($hostProfile['city'].' · '.$hostProfile['country']); ?></p><h2>Stays by this host</h2><div class="row"><?php foreach($stays as $stay){ ?><div class="col-md-4 mb-3"><div class="card p-3"><h5><?php echo e($stay['title']); ?></h5><p><?php echo e($stay['city'].' · '.$stay['country']); ?></p><a href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">View</a></div></div><?php } ?></div><?php } ?>
<?php if($travelerProfile){ ?><p><?php echo nl2br(e($travelerProfile['bio'])); ?></p><p>Skills: <?php echo e($travelerProfile['skills']); ?></p><p>Interests: <?php echo e($travelerProfile['interests']); ?></p><?php } ?>
<h2>Reviews received</h2><?php foreach($reviews as $review){ ?><div class="border rounded p-3 mb-2"><strong><?php echo e($review['reviewer_name'] ?? 'Member'); ?></strong><p><?php echo e($review['comment'] ?? ''); ?></p></div><?php } ?>
<?php if(empty($reviews)){ ?><p>No reviews yet.</p><?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
