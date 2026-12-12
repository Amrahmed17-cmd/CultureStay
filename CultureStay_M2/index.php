<?php
require_once __DIR__ . '/include/auth.php';
require_once __DIR__ . '/models/Stay.php';

$pageTitle = 'Home';
$stayModel = new Stay();
$latestStays = $stayModel->getLatest();
$countries = $stayModel->getDistinctCountries();
$languages = $stayModel->getDistinctLanguages();

if (isset($_GET['logged_out'])) setFlash('success', 'You have been logged out.');
require_once __DIR__ . '/include/header.php';

?>

<section class="cs-hero p-4 p-md-5 rounded mb-5">
    <div class="row align-items-center"><div class="col-lg-7">
        <h1>Feel at home. Discover a culture.</h1>
        <p>Find a local host, share everyday life and experience a new place.</p>
        <form action="<?php echo e(url('views/stay_list.php')); ?>" method="get" class="row g-2">
            <div class="col-md-5"><select name="country" class="form-select"><option value="">Any country</option><?php foreach ($countries as $country) { ?><option value="<?php echo e($country['country']); ?>"><?php echo e($country['country']); ?></option><?php } ?></select></div>
            <div class="col-md-5"><select name="language" class="form-select"><option value="">Any language</option><?php foreach ($languages as $language) { ?><option value="<?php echo e($language['language']); ?>"><?php echo e($language['language']); ?></option><?php } ?></select></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
        </form>
    </div></div>
</section>

<div class="d-flex justify-content-between align-items-center mb-3"><h2>Latest stays</h2><a href="<?php echo e(url('views/stay_list.php')); ?>">View all</a></div>
<div class="row">

<?php foreach ($latestStays as $stay) { ?>
    <div class="col-12 col-sm-6 col-lg-4 mb-4"><div class="card h-100 cs-card">
        <img class="card-img-top" src="<?php echo e(url(!empty($stay['main_image']) ? $stay['main_image'] : 'assets/images/stay-placeholder.jpg')); ?>" alt="Stay photo">
        <div class="card-body"><h5><?php echo e($stay['title']); ?></h5><p><?php echo e($stay['city'] . ' · ' . $stay['country']); ?></p><span class="badge bg-info"><?php echo e($stay['language']); ?></span><p class="mt-2"><?php echo e(excerpt($stay['description'])); ?></p><a class="btn btn-outline-primary" href="<?php echo e(url('views/stay_details.php?id=' . $stay['id'])); ?>">View</a></div>
    </div></div>

<?php } ?>

<?php if (empty($latestStays)) { ?><p>No stays available yet.</p><?php } ?>

</div>
<section class="my-5"><h2>How it works</h2><div class="row text-center"><div class="col-md-3"><h4>1. Find</h4><p>Choose a place and host.</p></div><div class="col-md-3"><h4>2. Request</h4><p>Send your stay request.</p></div><div class="col-md-3"><h4>3. Exchange</h4><p>Share skills and culture.</p></div><div class="col-md-3"><h4>4. Review</h4><p>Share your experience.</p></div></div></section>
<div class="text-center p-4 cs-callout"><h2>Have a place to share?</h2><a class="btn btn-primary" href="<?php echo e(url('views/auth_register.php?role=host')); ?>">Become a host</a></div>

<?php require_once __DIR__ . '/include/footer.php'; ?>
