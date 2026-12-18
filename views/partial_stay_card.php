<?php // One stay card. Expects $stay; $cardCols can change the grid width. Used on the home page, the stay list and host profiles. ?>
<div class="<?php echo isset($cardCols) ? e($cardCols) : 'col-12 col-sm-6 col-lg-4'; ?> mb-4">
    <div class="card h-100 cs-card">
        <img class="card-img-top" src="<?php echo e(stayImage($stay)); ?>" alt="<?php echo e($stay['title']); ?>" loading="lazy">
        <div class="card-body d-flex flex-column">
            <h5 class="card-title mb-1"><?php echo e($stay['title']); ?></h5>
            <p class="text-muted small mb-2"><?php echo e($stay['city'] . ', ' . $stay['country']); ?></p>
            <div class="mb-2">
                <span class="badge bg-info"><?php echo e($stay['language']); ?></span>
                <?php if (isset($stay['max_guests'])) { ?><span class="badge bg-light text-dark border">Up to <?php echo e($stay['max_guests']); ?> guest<?php echo $stay['max_guests'] > 1 ? 's' : ''; ?></span><?php } ?>
            </div>
            <p class="card-text small text-muted"><?php echo e(excerpt($stay['description'])); ?></p>
            <a class="btn btn-outline-primary mt-auto" href="<?php echo e(url('views/stay_details.php?id=' . $stay['id'])); ?>">View details</a>
        </div>
    </div>
</div>
