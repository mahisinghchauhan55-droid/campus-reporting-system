<?php
/**
 * Authentication, Session, Security, and Common Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape text safely for HTML output to prevent XSS attacks.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a path relative to the application root.
 */
function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

/**
 * Format numeric complaint_id into a readable code like CMP-0001.
 */
function format_complaint_id(int $id): string
{
    return sprintf('CMP-%04d', $id);
}

/**
 * Return CSS class for a complaint status badge.
 */
function status_badge_class(string $status): string
{
    switch ($status) {
        case 'Pending':
            return 'badge-pending';
        case 'In Progress':
            return 'badge-progress';
        case 'Resolved':
            return 'badge-resolved';
        case 'Rejected':
            return 'badge-rejected';
        default:
            return 'badge-pending';
    }
}

/**
 * Generate or return the current CSRF token stored in the session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token against the session token.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Store a one-time flash message in the session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and clear the one-time flash message.
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Render flash alert HTML if a flash message exists.
 */
function render_flash(): void
{
    $flash = get_flash();
    if (!$flash) {
        return;
    }
    $allowedTypes = ['success', 'error', 'info', 'warning'];
    $type = in_array($flash['type'], $allowedTypes, true) ? $flash['type'] : 'info';
    echo '<div class="alert alert-' . e($type) . '" role="alert">';
    echo '<span>' . e($flash['message']) . '</span>';
    echo '<button type="button" class="alert-close" aria-label="Close message">&times;</button>';
    echo '</div>';
}

/**
 * Check if a student is currently logged in.
 */
function is_student_logged_in(): bool
{
    return isset($_SESSION['user_role'], $_SESSION['student_id'])
        && $_SESSION['user_role'] === 'student'
        && (int)$_SESSION['student_id'] > 0;
}

/**
 * Check if an administrator is currently logged in.
 */
function is_admin_logged_in(): bool
{
    return isset($_SESSION['user_role'], $_SESSION['admin_id'])
        && $_SESSION['user_role'] === 'admin'
        && (int)$_SESSION['admin_id'] > 0;
}

/**
 * Protect student-only pages.
 */
function require_student(): void
{
    if (is_student_logged_in()) {
        return;
    }

    if (is_admin_logged_in()) {
        set_flash('warning', 'You are logged in as an administrator. Please use the admin panel.');
        redirect('admin/dashboard.php');
    }

    set_flash('error', 'Please log in as a student to access that page.');
    redirect('login.php');
}

/**
 * Protect administrator-only pages.
 */
function require_admin(): void
{
    if (is_admin_logged_in()) {
        return;
    }

    if (is_student_logged_in()) {
        set_flash('error', 'Access denied. Only administrators can view admin pages.');
        redirect('student/dashboard.php');
    }

    set_flash('error', 'Please log in as an administrator to continue.');
    redirect('admin/login.php');
}

/**
 * Ensure an initial administrator account exists when the database is freshly set up.
 * Runs only if the admins table has 0 rows; never exposes a public registration form.
 */
function ensure_default_admin(mysqli $conn): void
{
    $result = $conn->query('SELECT COUNT(*) AS total FROM admins');
    if (!$result) {
        return;
    }
    $row = $result->fetch_assoc();
    if ((int)($row['total'] ?? 0) > 0) {
        return;
    }

    $name = 'College Administrator';
    $email = 'admin@campus.edu';
    $hashedPassword = password_hash('Admin@123', PASSWORD_DEFAULT);

    $stmt = $conn->prepare('INSERT INTO admins (name, email, password) VALUES (?, ?, ?)');
    if ($stmt) {
        $stmt->bind_param('sss', $name, $email, $hashedPassword);
        $stmt->execute();
        $stmt->close();
    }
}
