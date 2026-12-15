<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'About';
$activeNav = 'about';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>About Campus Reporting System</h1>
        <p>An organized online platform for reporting and tracking college infrastructure and facility issues.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="card">
                <h2 class="card-title">Project Overview</h2>
                <p>
                    In a college campus, students frequently encounter day-to-day problems such as faulty
                    classroom fans or projectors, power outages, drinking water issues, unclean washrooms,
                    broken furniture, slow Wi-Fi, or laboratory equipment faults.
                </p>
                <p>
                    Traditional verbal or paper-based reporting makes it hard to track whether an issue has
                    been assigned or resolved. The <strong>Campus Reporting System</strong> replaces manual
                    complaint registers with a centralized web portal built using PHP and MySQL.
                </p>
            </div>

            <div class="card">
                <h2 class="card-title">Main Objectives</h2>
                <ul class="clean-list">
                    <li>Provide a simple online form for students to submit campus complaints anytime.</li>
                    <li>Assign a unique Complaint ID to every submission for clear tracking.</li>
                    <li>Allow students to monitor complaint status (Pending, In Progress, Resolved, Rejected).</li>
                    <li>Enable college administrators to review, filter, and update complaints from one dashboard.</li>
                    <li>Maintain a timestamped history of remarks and status updates for accountability.</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Technologies Used</h2>
            <p>
                This mini-project is developed using standard, lightweight web technologies suitable for
                academic deployment on XAMPP or standard PHP/MySQL servers:
            </p>
            <ul class="clean-list">
                <li><strong>HTML5 &amp; CSS3:</strong> Semantic page structure and clean responsive layout.</li>
                <li><strong>JavaScript:</strong> Client-side form validation, image preview, and mobile navigation.</li>
                <li><strong>PHP (MySQLi):</strong> Server-side logic, prepared statements, password hashing, and session management.</li>
                <li><strong>MySQL (phpMyAdmin):</strong> Relational database storing students, admins, categories, complaints, and update history.</li>
            </ul>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
