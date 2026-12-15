<?php
/**
 * Shared Page Header and Navigation Bar
 *
 * Expects optional variables before inclusion:
 * - $pageTitle (string)
 * - $activeNav (string)
 * - $isDashboard (bool) - loads dashboard.css when true
 */
$pageTitle = $pageTitle ?? 'Campus Reporting System';
$activeNav = $activeNav ?? '';
$isDashboard = $isDashboard ?? false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | Campus Reporting System</title>
    <link rel="stylesheet" href="<?php echo e(app_url('assets/css/style.css')); ?>">
    <?php if ($isDashboard): ?>
        <link rel="stylesheet" href="<?php echo e(app_url('assets/css/dashboard.css')); ?>">
    <?php endif; ?>
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo e(app_url('index.php')); ?>" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 21h18"></path>
                    <path d="M5 21V7l7-4 7 4v14"></path>
                    <path d="M9 21v-6h6v6"></path>
                </svg>
            </span>
            <span class="brand-text">Campus Reporting System</span>
        </a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <ul>
                <?php if (is_student_logged_in()): ?>
                    <li>
                        <a href="<?php echo e(app_url('student/dashboard.php')); ?>" class="<?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="<?php echo $activeNav === 'submit' ? 'active' : ''; ?>">Submit Complaint</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('student/my_complaints.php')); ?>" class="<?php echo $activeNav === 'complaints' ? 'active' : ''; ?>">My Complaints</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('student/profile.php')); ?>" class="<?php echo $activeNav === 'profile' ? 'active' : ''; ?>">Profile</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('logout.php')); ?>" class="nav-btn-outline">Logout</a>
                    </li>
                <?php elseif (is_admin_logged_in()): ?>
                    <li>
                        <a href="<?php echo e(app_url('admin/dashboard.php')); ?>" class="<?php echo $activeNav === 'admin_dashboard' ? 'active' : ''; ?>">Admin Dashboard</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('admin/complaints.php')); ?>" class="<?php echo $activeNav === 'admin_complaints' ? 'active' : ''; ?>">All Complaints</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('logout.php')); ?>" class="nav-btn-outline">Logout</a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?php echo e(app_url('index.php')); ?>" class="<?php echo $activeNav === 'home' ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('about.php')); ?>" class="<?php echo $activeNav === 'about' ? 'active' : ''; ?>">About</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('index.php#features')); ?>" class="<?php echo $activeNav === 'features' ? 'active' : ''; ?>">Features</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('login.php')); ?>" class="<?php echo $activeNav === 'login' ? 'active' : ''; ?>">Login</a>
                    </li>
                    <li>
                        <a href="<?php echo e(app_url('register.php')); ?>" class="nav-btn-primary <?php echo $activeNav === 'register' ? 'active' : ''; ?>">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
<main class="main-content">
