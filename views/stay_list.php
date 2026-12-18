<?php
require_once __DIR__ . '/../include/auth.php';
require_once __DIR__ . '/../models/Stay.php';
$stayModel=new Stay();
$country=isset($_GET['country'])?trim($_GET['country']):'';
$language=isset($_GET['language'])?trim($_GET['language']):'';
$page=isset($_GET['page'])?(int)$_GET['page']:1; if($page<1)$page=1;
$stays=$stayModel->search($country,$language,$page);
$total=$stayModel->countSearch($country,$language);
$perPage=defined('PER_PAGE')?PER_PAGE:9; $totalPages=(int)ceil($total/$perPage);
$countries=$stayModel->getDistinctCountries(); $languages=$stayModel->getDistinctLanguages();
$pageTitle='Find a stay'; require_once __DIR__ . '/../include/header.php';
?>
<h1>Find a stay</h1><form method="get" action="<?php echo e(url('views/stay_list.php')); ?>" class="card card-body mb-4"><div class="row g-2"><div class="col-md-5"><select name="country" class="form-select"><option value="">All countries</option><?php foreach($countries as $item){ ?><option value="<?php echo e($item['country']); ?>" <?php echo $country==$item['country']?'selected':''; ?>><?php echo e($item['country']); ?></option><?php } ?></select></div><div class="col-md-5"><select name="language" class="form-select"><option value="">All languages</option><?php foreach($languages as $item){ ?><option value="<?php echo e($item['language']); ?>" <?php echo $language==$item['language']?'selected':''; ?>><?php echo e($item['language']); ?></option><?php } ?></select></div><div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div></div></form>
<p><?php echo e($total); ?> stays found</p><div class="row">
<?php foreach($stays as $stay){ ?><div class="col-12 col-sm-6 col-lg-4 mb-4"><div class="card h-100 cs-card"><img class="card-img-top" src="<?php echo e(url($stay['main_image']?:'assets/images/stay-placeholder.jpg')); ?>" alt="Stay"><div class="card-body"><h5><?php echo e($stay['title']); ?></h5><p><?php echo e($stay['city'].' · '.$stay['country']); ?></p><span class="badge bg-info"><?php echo e($stay['language']); ?></span><p class="mt-2"><?php echo e(excerpt($stay['description'])); ?></p><a class="btn btn-outline-primary" href="<?php echo e(url('views/stay_details.php?id='.$stay['id'])); ?>">View</a></div></div></div><?php } ?>
<?php if(empty($stays)){ ?><div class="col-12"><p>No stays match your filters.</p><a href="<?php echo e(url('views/stay_list.php')); ?>">Reset filters</a></div><?php } ?></div>
<?php if($totalPages>1){ ?><nav><ul class="pagination"><?php for($i=1;$i<=$totalPages;$i++){ $params=array('country'=>$country,'language'=>$language,'page'=>$i); ?><li class="page-item <?php echo $i==$page?'active':''; ?>"><a class="page-link" href="?<?php echo e(http_build_query($params)); ?>"><?php echo $i; ?></a></li><?php } ?></ul></nav><?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
