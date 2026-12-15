<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_student_logged_in()) {
    redirect('student/dashboard.php');
}
if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$errors = [];
$formData = [
    'full_name' => '',
    'email' => '',
    'enrollment_number' => '',
    'department' => '',
    'semester' => '',
];

$departments = [
    'Computer Science & Engineering (CSE)',
    'Information Technology (IT)',
    'Electronics & Communication (ECE)',
    'Electrical Engineering (EE)',
    'Mechanical Engineering (ME)',
    'Civil Engineering (CE)',
    'Other',
];

$semesters = [
    '1st Semester',
    '2nd Semester',
    '3rd Semester',
    '4th Semester',
    '5th Semester',
    '6th Semester',
    '7th Semester',
    '8th Semester',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please refresh the page and try again.';
    } else {
        $formData['full_name'] = trim($_POST['full_name'] ?? '');
        $formData['email'] = strtolower(trim($_POST['email'] ?? ''));
        $formData['enrollment_number'] = strtoupper(trim($_POST['enrollment_number'] ?? ''));
        $formData['department'] = trim($_POST['department'] ?? '');
        $formData['semester'] = trim($_POST['semester'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($formData['full_name'] === '') {
            $errors[] = 'Full name is required.';
        }
        if ($formData['email'] === '' || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid college email address.';
        }
        if ($formData['enrollment_number'] === '') {
            $errors[] = 'Enrollment number is required.';
        }
        if ($formData['department'] === '') {
            $errors[] = 'Please select your department.';
        }
        if ($formData['semester'] === '') {
            $errors[] = 'Please select your semester.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters long.';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Password and confirm password do not match.';
        }

        // Check for duplicate email or enrollment number
        if (empty($errors)) {
            $checkStmt = $conn->prepare(
                'SELECT email, enrollment_number FROM students WHERE email = ? OR enrollment_number = ? LIMIT 1'
            );
            $checkStmt->bind_param('ss', $formData['email'], $formData['enrollment_number']);
            $checkStmt->execute();
            $existing = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();

            if ($existing) {
                if (strcasecmp($existing['email'], $formData['email']) === 0) {
                    $errors[] = 'An account with this college email is already registered.';
                }
                if (strcasecmp($existing['enrollment_number'], $formData['enrollment_number']) === 0) {
                    $errors[] = 'This enrollment number is already registered.';
                }
            }
        }

        // Insert new student account
        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $conn->prepare(
                'INSERT INTO students (full_name, email, enrollment_number, department, semester, password) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insertStmt->bind_param(
                'ssssss',
                $formData['full_name'],
                $formData['email'],
                $formData['enrollment_number'],
                $formData['department'],
                $formData['semester'],
                $hashedPassword
            );

            if ($insertStmt->execute()) {
                $insertStmt->close();
                set_flash('success', 'Registration successful! You can now log in with your email and password.');
                redirect('login.php');
            } else {
                $errors[] = 'Unable to create your account right now. Please try again.';
                $insertStmt->close();
            }
        }
    }
}

$pageTitle = 'Student Registration';
$activeNav = 'register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="auth-wrapper auth-wrapper-wide">
        <div class="card">
            <div class="auth-header">
                <h1>Student Registration</h1>
                <p>Create your student account to submit and track campus complaints.</p>
            </div>

            <?php render_flash(); ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <div>
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="POST" id="registerForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                <div class="form-group">
                    <label for="full_name">Full Name <span class="required-star">*</span></label>
                    <input type="text" id="full_name" name="full_name" class="form-control"
                           placeholder="e.g. Aarav Sharma"
                           value="<?php echo e($formData['full_name']); ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">College Email <span class="required-star">*</span></label>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="e.g. aarav@college.edu"
                               value="<?php echo e($formData['email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="enrollment_number">Enrollment Number <span class="required-star">*</span></label>
                        <input type="text" id="enrollment_number" name="enrollment_number" class="form-control"
                               placeholder="e.g. 0101CS231045"
                               value="<?php echo e($formData['enrollment_number']); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="department">Department <span class="required-star">*</span></label>
                        <select id="department" name="department" class="form-control" required>
                            <option value="">-- Select Department --</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo e($dept); ?>" <?php echo $formData['department'] === $dept ? 'selected' : ''; ?>>
                                    <?php echo e($dept); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester / Year <span class="required-star">*</span></label>
                        <select id="semester" name="semester" class="form-control" required>
                            <option value="">-- Select Semester --</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?php echo e($sem); ?>" <?php echo $formData['semester'] === $sem ? 'selected' : ''; ?>>
                                    <?php echo e($sem); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password <span class="required-star">*</span></label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Minimum 6 characters" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span class="required-star">*</span></label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                               placeholder="Re-enter password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Create Student Account</button>
            </form>

            <div class="auth-footer-note">
                Already have an account? <a href="<?php echo e(app_url('login.php')); ?>">Login here</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
