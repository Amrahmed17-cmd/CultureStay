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
<div class="d-flex flex-wrap justify-content-between align-items-end mb-3">
    <div>
        <h1 class="h2 mb-1">Find a stay</h1>
        <p class="text-muted mb-0"><?php echo e($total); ?> stay<?php echo $total == 1 ? '' : 's'; ?> found</p>
    </div>
</div>

<form method="get" action="<?php echo e(url('views/stay_list.php')); ?>" class="card card-body border-0 shadow-sm mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <select name="country" class="form-select" aria-label="Country">
                <option value="">All countries</option>
                <?php foreach($countries as $item){ ?><option value="<?php echo e($item['country']); ?>" <?php echo $country==$item['country']?'selected':''; ?>><?php echo e($item['country']); ?></option><?php } ?>
            </select>
        </div>
        <div class="col-md-5">
            <select name="language" class="form-select" aria-label="Language">
                <option value="">All languages</option>
                <?php foreach($languages as $item){ ?><option value="<?php echo e($item['language']); ?>" <?php echo $language==$item['language']?'selected':''; ?>><?php echo e($item['language']); ?></option><?php } ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
    </div>
</form>

<div class="row">
    <?php foreach($stays as $stay){ include __DIR__ . '/partial_stay_card.php'; } ?>
    <?php if(empty($stays)){ ?>
        <div class="col-12">
            <div class="cs-empty">
                <p class="mb-2">No stays match your filters.</p>
                <a class="btn btn-outline-primary btn-sm" href="<?php echo e(url('views/stay_list.php')); ?>">Reset filters</a>
            </div>
        </div>
    <?php } ?>
</div>

<?php if($totalPages>1){ ?>
    <nav aria-label="Pages"><ul class="pagination justify-content-center">
        <?php for($i=1;$i<=$totalPages;$i++){ $params=array('country'=>$country,'language'=>$language,'page'=>$i); ?>
            <li class="page-item <?php echo $i==$page?'active':''; ?>"><a class="page-link" href="?<?php echo e(http_build_query($params)); ?>"><?php echo $i; ?></a></li>
        <?php } ?>
    </ul></nav>
<?php } ?>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
