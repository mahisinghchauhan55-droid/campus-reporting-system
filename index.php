<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Home';
$activeNav = 'home';

// Load complaint categories from MySQL
$categories = [];
$catResult = $conn->query('SELECT category_name FROM categories ORDER BY category_id ASC');
if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row['category_name'];
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container hero-grid">
        <div>
            <span class="hero-tag">College Grievance &amp; Maintenance Portal</span>
            <h1>Report Campus Issues Easily</h1>
            <p class="hero-text">
                Welcome to the <strong>Campus Reporting System</strong>. Students can submit complaints
                regarding classrooms, electricity, water supply, internet, laboratories, and hostel
                facilities online and track their resolution status without paperwork.
            </p>
            <div class="hero-actions">
                <?php if (is_student_logged_in()): ?>
                    <a href="<?php echo e(app_url('student/dashboard.php')); ?>" class="btn btn-primary">Go to Student Dashboard</a>
                    <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="btn btn-outline">Submit New Complaint</a>
                <?php elseif (is_admin_logged_in()): ?>
                    <a href="<?php echo e(app_url('admin/dashboard.php')); ?>" class="btn btn-primary">Go to Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(app_url('register.php')); ?>" class="btn btn-primary">Get Started (Register)</a>
                    <a href="<?php echo e(app_url('login.php')); ?>" class="btn btn-outline">Student Login</a>
                <?php endif; ?>
            </div>
        </div>

        <aside class="hero-info-box">
            <h2>Why Use This Portal?</h2>
            <ul class="hero-info-list">
                <li>Submit campus complaints anytime from mobile or desktop.</li>
                <li>Receive a unique Complaint ID for every reported issue.</li>
                <li>Check real-time progress: Pending, In Progress, Resolved, or Rejected.</li>
                <li>Read official remarks added by the college administration.</li>
            </ul>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>How the System Works</h2>
            <p>A simple four-step process connecting students with the campus maintenance team.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <span class="step-number">1</span>
                <h3>Student Registration</h3>
                <p>Create an account using your enrollment number, department, semester, and college email.</p>
            </div>
            <div class="step-card">
                <span class="step-number">2</span>
                <h3>Submit Complaint</h3>
                <p>Choose a category, enter the campus location and issue details, and optionally attach a photo.</p>
            </div>
            <div class="step-card">
                <span class="step-number">3</span>
                <h3>Admin Review</h3>
                <p>The college administrator reviews incoming complaints, takes action, and records remarks.</p>
            </div>
            <div class="step-card">
                <span class="step-number">4</span>
                <h3>Track Progress</h3>
                <p>Monitor status updates and view the complete action history from your student dashboard.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-white" id="features">
    <div class="container">
        <div class="section-header">
            <h2>Key Features</h2>
            <p>Designed to make campus complaint management transparent, organized, and easy to track.</p>
        </div>

        <div class="features-grid">
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    Structured Reporting
                </h3>
                <p>Categorized complaint forms ensure every issue reaches the administration with clear location details.</p>
            </div>
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    Status History
                </h3>
                <p>Every update made by an administrator is saved with timestamp and remarks so nothing is lost.</p>
            </div>
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    Photo Attachment
                </h3>
                <p>Students can optionally upload an image of damaged equipment or infrastructure for quicker verification.</p>
            </div>
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Role-Based Access
                </h3>
                <p>Separate student and administrator portals ensure students only view and manage their own records.</p>
            </div>
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    Search &amp; Filtering
                </h3>
                <p>Administrators can search complaints by ID, keyword, or student name and filter by status or category.</p>
            </div>
            <div class="feature-item">
                <h3>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                        <line x1="8" y1="21" x2="16" y2="21"></line>
                        <line x1="12" y1="17" x2="12" y2="21"></line>
                    </svg>
                    Live Dashboard Stats
                </h3>
                <p>Both students and administrators see real-time counts calculated directly from the MySQL database.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Common Complaint Categories</h2>
            <p>Issues you can report through the Campus Reporting System.</p>
        </div>

        <div class="categories-grid">
            <?php foreach ($categories as $categoryName): ?>
                <div class="category-chip">
                    <span class="category-dot" aria-hidden="true"></span>
                    <span><?php echo e($categoryName); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
