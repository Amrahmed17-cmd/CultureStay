<?php
require_once __DIR__ . '/../include/auth.php';
if (!isset($stay)) redirect('views/stay_list.php');
if (currentRole() != 'traveler') return;
?>
<div id="request" class="card mt-4">
    <div class="card-body">
        <h3 class="h5">Request this stay</h3>
        <p class="text-muted">Dates already booked are blocked automatically.</p>
        <form action="<?php echo e(url('controllers/RequestController.php')); ?>" method="post">
            <input type="hidden" name="action" value="create">
            <input type="hidden" name="stay_id" value="<?php echo (int)$stay['id']; ?>">
            <div class="mb-3">
                <label for="start_date" class="form-label">Start date</label>
                <input type="date" id="start_date" name="start_date" min="<?php echo date('Y-m-d'); ?>" class="form-control" value="<?php echo e(old('start_date')); ?>" required>
                <div class="text-danger small"><?php echo e(getError('start_date')); ?></div>
            </div>
            <div class="mb-3">
                <label for="end_date" class="form-label">End date</label>
                <input type="date" id="end_date" name="end_date" min="<?php echo date('Y-m-d'); ?>" class="form-control" value="<?php echo e(old('end_date')); ?>" required>
                <div class="text-danger small"><?php echo e(getError('end_date')); ?></div>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message to host</label>
                <textarea id="message" name="message" class="form-control" maxlength="1000" required><?php echo e(old('message')); ?></textarea>
                <div class="text-danger small"><?php echo e(getError('message')); ?></div>
            </div>
            <button type="submit" class="btn btn-primary">Send request</button>
        </form>
    </div>
</div>
<?php clearFormState(); ?>
