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

<!-- Hero: headline + search -->
<section class="cs-hero rounded-3 mb-5">
    <div class="row align-items-center g-0">
        <div class="col-lg-7 p-4 p-md-5">
            <h1 class="display-6 fw-bold">Feel at home. Discover a culture.</h1>
            <p class="lead text-muted mb-4">Stay with a local host and share skills, stories and everyday life in return.</p>
            <form action="<?php echo e(url('views/stay_list.php')); ?>" method="get" class="card card-body border-0 shadow-sm">
                <div class="row g-2">
                    <div class="col-md">
                        <select name="country" class="form-select" aria-label="Country">
                            <option value="">Any country</option>
                            <?php foreach ($countries as $country) { ?><option value="<?php echo e($country['country']); ?>"><?php echo e($country['country']); ?></option><?php } ?>
                        </select>
                    </div>
                    <div class="col-md">
                        <select name="language" class="form-select" aria-label="Language">
                            <option value="">Any language</option>
                            <?php foreach ($languages as $language) { ?><option value="<?php echo e($language['language']); ?>"><?php echo e($language['language']); ?></option><?php } ?>
                        </select>
                    </div>
                    <div class="col-md-auto"><button class="btn btn-primary w-100 px-4">Search</button></div>
                </div>
            </form>
        </div>
        <div class="col-lg-5 d-none d-lg-block">
            <img src="<?php echo e(url('assets/images/hero.jpg')); ?>" class="cs-hero-img" alt="">
        </div>
    </div>
</section>

<!-- Latest stays -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h3 mb-0">Latest stays</h2>
    <a href="<?php echo e(url('views/stay_list.php')); ?>">View all</a>
</div>
<div class="row">
    <?php foreach ($latestStays as $stay) { include __DIR__ . '/views/partial_stay_card.php'; } ?>
    <?php if (empty($latestStays)) { ?><div class="col-12"><div class="alert alert-light border">No stays available yet.</div></div><?php } ?>
</div>

<!-- How it works -->
<section class="my-5">
    <h2 class="h3 text-center mb-4">How it works</h2>
    <div class="row text-center g-4">
        <?php
        $steps = array(
            array('Find', 'Choose a place and a host that fit you.'),
            array('Request', 'Send your dates and a short message.'),
            array('Exchange', 'Share a skill or a cultural activity.'),
            array('Review', 'Tell others how your stay went.')
        );
        foreach ($steps as $i => $step) { ?>
            <div class="col-6 col-md-3">
                <div class="cs-step mx-auto mb-2"><?php echo $i + 1; ?></div>
                <h3 class="h6"><?php echo e($step[0]); ?></h3>
                <p class="text-muted small mb-0"><?php echo e($step[1]); ?></p>
            </div>
        <?php } ?>
    </div>
</section>

<!-- Become a host -->
<div class="text-center p-4 p-md-5 cs-callout">
    <h2 class="h4">Have a place to share?</h2>
    <p class="text-muted">Welcome travelers into your home and your culture.</p>
    <a class="btn btn-primary" href="<?php echo e(url('views/auth_register.php?role=host')); ?>">Become a host</a>
</div>

<?php require_once __DIR__ . '/include/footer.php'; ?>
