<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_student_logged_in()) {
    redirect('student/dashboard.php');
}
if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Please enter both your college email and password.';
        } else {
            $stmt = $conn->prepare(
                'SELECT student_id, full_name, enrollment_number, password FROM students WHERE email = ? LIMIT 1'
            );
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $student = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($student && password_verify($password, $student['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_role'] = 'student';
                $_SESSION['student_id'] = (int)$student['student_id'];
                $_SESSION['student_name'] = $student['full_name'];
                $_SESSION['enrollment_number'] = $student['enrollment_number'];

                redirect('student/dashboard.php');
            } else {
                $error = 'Invalid email address or password.';
            }
        }
    }
}

$pageTitle = 'Student Login';
$activeNav = 'login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="auth-wrapper">
        <div class="card">
            <div class="auth-header">
                <h1>Student Login</h1>
                <p>Sign in with your college email to submit and track complaints.</p>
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
                    <label for="email">College Email <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="Enter your registered email"
                           value="<?php echo e($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required-star">*</span></label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login to Student Portal</button>
            </form>

            <div class="auth-footer-note">
                New student? <a href="<?php echo e(app_url('register.php')); ?>">Create an account</a>
                <br>
                College administrator? <a href="<?php echo e(app_url('admin/login.php')); ?>">Go to Admin Login</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
