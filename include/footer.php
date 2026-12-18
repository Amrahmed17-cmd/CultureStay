</main>

<footer class="cs-footer mt-5 py-4">
    <div class="container">
        <div class="row gy-3">
            <div class="col-md-6">
                <strong class="d-block mb-1">CultureStay</strong>
                <span class="small">Connecting travelers and hosts through cultural exchange.</span>
            </div>
            <div class="col-6 col-md-3">
                <strong class="d-block mb-1 small">Explore</strong>
                <a class="d-block small" href="<?php echo e(url('views/stay_list.php')); ?>">Find a stay</a>
                <a class="d-block small" href="<?php echo e(url('views/auth_register.php?role=host')); ?>">Become a host</a>
            </div>
            <div class="col-6 col-md-3">
                <strong class="d-block mb-1 small">Account</strong>
                <?php if (isLoggedIn()) { ?>
                    <a class="d-block small" href="<?php echo e(url(roleHome(currentRole()))); ?>">My dashboard</a>
                    <a class="d-block small" href="<?php echo e(url('controllers/LogoutController.php')); ?>">Log out</a>
                <?php } else { ?>
                    <a class="d-block small" href="<?php echo e(url('views/auth_login.php')); ?>">Log in</a>
                    <a class="d-block small" href="<?php echo e(url('views/auth_register.php')); ?>">Register</a>
                <?php } ?>
            </div>
        </div>
        <hr>
        <p class="small mb-0">&copy; <?php echo date('Y'); ?> CultureStay</p>
    </div>
</footer>

<script src="<?php echo e(url('assets/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/app.js')); ?>"></script>

</body>
</html>
