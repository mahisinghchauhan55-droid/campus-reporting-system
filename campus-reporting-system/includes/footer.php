</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-info">
            <p class="footer-title">Campus Reporting System</p>
            <p class="footer-subtitle">Student Grievance &amp; Campus Maintenance Portal &mdash; B.Tech CSE Mini Project (IWT)</p>
        </div>
        <div class="footer-links">
            <a href="<?php echo e(app_url('index.php')); ?>">Home</a>
            <a href="<?php echo e(app_url('about.php')); ?>">About</a>
            <?php if (!is_student_logged_in() && !is_admin_logged_in()): ?>
                <a href="<?php echo e(app_url('login.php')); ?>">Student Login</a>
                <a href="<?php echo e(app_url('register.php')); ?>">Register</a>
                <a href="<?php echo e(app_url('admin/login.php')); ?>">Admin Login</a>
            <?php elseif (is_student_logged_in()): ?>
                <a href="<?php echo e(app_url('student/dashboard.php')); ?>">Student Dashboard</a>
                <a href="<?php echo e(app_url('logout.php')); ?>">Logout</a>
            <?php elseif (is_admin_logged_in()): ?>
                <a href="<?php echo e(app_url('admin/dashboard.php')); ?>">Admin Dashboard</a>
                <a href="<?php echo e(app_url('logout.php')); ?>">Logout</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Campus Reporting System. Designed for Academic Use.</p>
        </div>
    </div>
</footer>
<script src="<?php echo e(app_url('assets/js/script.js')); ?>"></script>
</body>
</html>
