</main>

<footer class="cs-footer mt-5 py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between">
        <p class="mb-2">CultureStay connects travelers and hosts through cultural exchange.</p>
        <div><a href="<?php echo e(url('views/stay_list.php')); ?>">Stays</a> · <a href="<?php echo e(url('views/auth_register.php?role=host')); ?>">Become a host</a></div>
        <p class="mb-0">&copy; <?php echo date('Y'); ?> CultureStay</p>
    </div>
</footer>

<script src="<?php echo e(url('assets/js/jquery-3.6.0.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/app.js')); ?>"></script>

</body>
</html>
