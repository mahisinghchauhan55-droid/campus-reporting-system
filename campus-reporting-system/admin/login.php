<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}
if (is_student_logged_in()) {
    set_flash('error', 'Students cannot access the administrator portal.');
    redirect('student/dashboard.php');
}

// Automatically create the default administrator account if none exists yet
ensure_default_admin($conn);

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission. Please refresh and try again.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Please enter both administrator email and password.';
        } else {
            $stmt = $conn->prepare('SELECT admin_id, name, email, password FROM admins WHERE email = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'admin';
                $_SESSION['admin_id'] = (int)$admin['admin_id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];

                redirect('admin/dashboard.php');
            } else {
                $error = 'Invalid administrator email or password.';
            }
        }
    }
}

$pageTitle = 'Administrator Login';
$activeNav = '';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <div class="auth-wrapper">
        <div class="card">
            <div class="auth-header">
                <h1>Administrator Login</h1>
                <p>Restricted access for authorized college administration staff only.</p>
            </div>

            <?php render_flash(); ?>

            <?php if ($error !== ''): ?>
                <div class="alert alert-error">
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST" id="loginForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                <div class="form-group">
                    <label for="email">Administrator Email <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="e.g. admin@campus.edu"
                           value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required-star">*</span></label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Enter administrator password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login to Admin Panel</button>
            </form>

            <div class="auth-footer-note">
                Are you a student? <a href="<?php echo e(app_url('login.php')); ?>">Go to Student Login</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
