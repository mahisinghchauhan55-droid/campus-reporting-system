<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$studentId = (int)$_SESSION['student_id'];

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

// Handle profile update or password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('student/profile.php');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $department = trim($_POST['department'] ?? '');
        $semester = trim($_POST['semester'] ?? '');

        if ($fullName === '' || $department === '' || $semester === '') {
            set_flash('error', 'Full name, department, and semester are required.');
            redirect('student/profile.php');
        }

        $stmt = $conn->prepare('UPDATE students SET full_name = ?, department = ?, semester = ? WHERE student_id = ?');
        $stmt->bind_param('sssi', $fullName, $department, $semester, $studentId);
        if ($stmt->execute()) {
            $_SESSION['student_name'] = $fullName;
            set_flash('success', 'Profile details updated successfully.');
        } else {
            set_flash('error', 'Could not update profile details.');
        }
        $stmt->close();
        redirect('student/profile.php');
    }

    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            set_flash('error', 'All password fields are required.');
            redirect('student/profile.php');
        }
        if (strlen($newPassword) < 6) {
            set_flash('error', 'New password must be at least 6 characters long.');
            redirect('student/profile.php');
        }
        if ($newPassword !== $confirmPassword) {
            set_flash('error', 'New password and confirm password do not match.');
            redirect('student/profile.php');
        }

        $stmt = $conn->prepare('SELECT password FROM students WHERE student_id = ? LIMIT 1');
        $stmt->bind_param('i', $studentId);
        $stmt->execute();
        $studentRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$studentRow || !password_verify($currentPassword, $studentRow['password'])) {
            set_flash('error', 'Current password is incorrect.');
            redirect('student/profile.php');
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updStmt = $conn->prepare('UPDATE students SET password = ? WHERE student_id = ?');
        $updStmt->bind_param('si', $newHash, $studentId);
        if ($updStmt->execute()) {
            set_flash('success', 'Password changed successfully.');
        } else {
            set_flash('error', 'Unable to change password right now.');
        }
        $updStmt->close();
        redirect('student/profile.php');
    }
}

// Fetch current student details
$stmt = $conn->prepare(
    'SELECT full_name, email, enrollment_number, department, semester, created_at
     FROM students WHERE student_id = ? LIMIT 1'
);
$stmt->bind_param('i', $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    redirect('logout.php');
}

$pageTitle = 'My Profile';
$activeNav = 'profile';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>Student Profile</h1>
            <p class="dashboard-subtitle">View and update your academic account information.</p>
        </div>
        <a href="<?php echo e(app_url('student/dashboard.php')); ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>

    <div class="profile-grid">
        <div class="card">
            <h2 class="card-title">Account Details</h2>

            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="action" value="update_profile">

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control"
                           value="<?php echo e($student['full_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>College Email</label>
                    <input type="email" class="form-control" value="<?php echo e($student['email']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Enrollment Number</label>
                    <input type="text" class="form-control" value="<?php echo e($student['enrollment_number']); ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <select id="department" name="department" class="form-control" required>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo e($dept); ?>" <?php echo $student['department'] === $dept ? 'selected' : ''; ?>>
                                <?php echo e($dept); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="semester">Semester / Year</label>
                    <select id="semester" name="semester" class="form-control" required>
                        <?php foreach ($semesters as $sem): ?>
                            <option value="<?php echo e($sem); ?>" <?php echo $student['semester'] === $sem ? 'selected' : ''; ?>>
                                <?php echo e($sem); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <p class="form-hint" style="margin-bottom: 14px;">
                    Account created on: <?php echo e(date('d M Y', strtotime($student['created_at']))); ?>
                </p>

                <button type="submit" class="btn btn-primary">Save Profile Changes</button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">Change Password</h2>

            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <input type="hidden" name="action" value="change_password">

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control"
                           placeholder="Minimum 6 characters" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-secondary">Update Password</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
