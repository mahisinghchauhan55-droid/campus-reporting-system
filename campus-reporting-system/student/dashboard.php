<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$studentId = (int)$_SESSION['student_id'];
$studentName = $_SESSION['student_name'] ?? 'Student';
$enrollmentNo = $_SESSION['enrollment_number'] ?? '';

// Fetch complaint statistics for the logged-in student
$stats = [
    'total' => 0,
    'pending' => 0,
    'in_progress' => 0,
    'resolved' => 0,
];

$statsStmt = $conn->prepare(
    "SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) AS progress_count,
        SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved_count
     FROM complaints
     WHERE student_id = ?"
);
$statsStmt->bind_param('i', $studentId);
$statsStmt->execute();
$statsRow = $statsStmt->get_result()->fetch_assoc();
$statsStmt->close();

if ($statsRow) {
    $stats['total'] = (int)($statsRow['total'] ?? 0);
    $stats['pending'] = (int)($statsRow['pending_count'] ?? 0);
    $stats['in_progress'] = (int)($statsRow['progress_count'] ?? 0);
    $stats['resolved'] = (int)($statsRow['resolved_count'] ?? 0);
}

// Fetch 5 most recent complaints
$recentComplaints = [];
$recentStmt = $conn->prepare(
    'SELECT c.complaint_id, c.title, c.campus_location, c.status, c.created_at, cat.category_name
     FROM complaints c
     INNER JOIN categories cat ON c.category_id = cat.category_id
     WHERE c.student_id = ?
     ORDER BY c.created_at DESC, c.complaint_id DESC
     LIMIT 5'
);
$recentStmt->bind_param('i', $studentId);
$recentStmt->execute();
$recentResult = $recentStmt->get_result();
while ($row = $recentResult->fetch_assoc()) {
    $recentComplaints[] = $row;
}
$recentStmt->close();

$pageTitle = 'Student Dashboard';
$activeNav = 'dashboard';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>Welcome, <?php echo e($studentName); ?></h1>
            <p class="dashboard-subtitle">
                Enrollment No: <strong><?php echo e($enrollmentNo); ?></strong> &bull; Student Portal
            </p>
        </div>
        <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="btn btn-primary">
            + Submit New Complaint
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Complaints</span>
            <span class="stat-value"><?php echo $stats['total']; ?></span>
        </div>
        <div class="stat-card stat-pending">
            <span class="stat-label">Pending</span>
            <span class="stat-value"><?php echo $stats['pending']; ?></span>
        </div>
        <div class="stat-card stat-progress">
            <span class="stat-label">In Progress</span>
            <span class="stat-value"><?php echo $stats['in_progress']; ?></span>
        </div>
        <div class="stat-card stat-resolved">
            <span class="stat-label">Resolved</span>
            <span class="stat-value"><?php echo $stats['resolved']; ?></span>
        </div>
    </div>

    <div class="card">
        <div class="card-header-flex">
            <h2>Recently Submitted Complaints</h2>
            <a href="<?php echo e(app_url('student/my_complaints.php')); ?>" class="btn btn-outline btn-sm">View All Complaints</a>
        </div>

        <?php if (empty($recentComplaints)): ?>
            <div class="empty-state">
                <p>You have not submitted any complaints yet.</p>
                <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="btn btn-primary btn-sm">Submit Your First Complaint</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentComplaints as $item): ?>
                            <tr>
                                <td><strong><?php echo e(format_complaint_id((int)$item['complaint_id'])); ?></strong></td>
                                <td><?php echo e($item['title']); ?></td>
                                <td><?php echo e($item['category_name']); ?></td>
                                <td><?php echo e($item['campus_location']); ?></td>
                                <td><?php echo e(date('d M Y', strtotime($item['created_at']))); ?></td>
                                <td>
                                    <span class="badge <?php echo e(status_badge_class($item['status'])); ?>">
                                        <?php echo e($item['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(app_url('student/complaint_details.php?id=' . (int)$item['complaint_id'])); ?>" class="btn btn-outline btn-sm">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
