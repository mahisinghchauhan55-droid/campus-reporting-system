<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$studentId = (int)$_SESSION['student_id'];
$complaintId = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;

if ($complaintId <= 0) {
    set_flash('error', 'Invalid complaint ID requested.');
    redirect('student/my_complaints.php');
}

// Students can only view complaints that belong to them
$stmt = $conn->prepare(
    'SELECT c.*, cat.category_name
     FROM complaints c
     INNER JOIN categories cat ON c.category_id = cat.category_id
     WHERE c.complaint_id = ? AND c.student_id = ?
     LIMIT 1'
);
$stmt->bind_param('ii', $complaintId, $studentId);
$stmt->execute();
$complaint = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$complaint) {
    set_flash('error', 'Complaint not found or you do not have permission to view it.');
    redirect('student/my_complaints.php');
}

// Fetch chronological status updates and admin remarks
$updates = [];
$updStmt = $conn->prepare(
    'SELECT cu.previous_status, cu.new_status, cu.remarks, cu.updated_at, a.name AS admin_name
     FROM complaint_updates cu
     INNER JOIN admins a ON cu.admin_id = a.admin_id
     WHERE cu.complaint_id = ?
     ORDER BY cu.updated_at DESC, cu.update_id DESC'
);
$updStmt->bind_param('i', $complaintId);
$updStmt->execute();
$updRes = $updStmt->get_result();
while ($row = $updRes->fetch_assoc()) {
    $updates[] = $row;
}
$updStmt->close();

$pageTitle = 'Complaint ' . format_complaint_id($complaintId);
$activeNav = 'complaints';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>Complaint <?php echo e(format_complaint_id((int)$complaint['complaint_id'])); ?></h1>
            <p class="dashboard-subtitle"><?php echo e($complaint['title']); ?></p>
        </div>
        <a href="<?php echo e(app_url('student/my_complaints.php')); ?>" class="btn btn-outline">Back to My Complaints</a>
    </div>

    <div class="details-grid">
        <div class="card">
            <h2 class="card-title">Complaint Information</h2>

            <table class="meta-table">
                <tr>
                    <th>Complaint ID</th>
                    <td><strong><?php echo e(format_complaint_id((int)$complaint['complaint_id'])); ?></strong></td>
                </tr>
                <tr>
                    <th>Current Status</th>
                    <td>
                        <span class="badge <?php echo e(status_badge_class($complaint['status'])); ?>">
                            <?php echo e($complaint['status']); ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td><?php echo e($complaint['category_name']); ?></td>
                </tr>
                <tr>
                    <th>Campus Location</th>
                    <td><?php echo e($complaint['campus_location']); ?></td>
                </tr>
                <tr>
                    <th>Room / Lab Number</th>
                    <td><?php echo !empty($complaint['room_number']) ? e($complaint['room_number']) : 'Not specified'; ?></td>
                </tr>
                <tr>
                    <th>Submitted On</th>
                    <td><?php echo e(date('d M Y, h:i A', strtotime($complaint['created_at']))); ?></td>
                </tr>
                <tr>
                    <th>Last Updated</th>
                    <td><?php echo e(date('d M Y, h:i A', strtotime($complaint['updated_at']))); ?></td>
                </tr>
            </table>

            <h3 style="margin: 0 0 8px; font-size: 1rem; color: var(--primary);">Issue Description</h3>
            <div class="description-box"><?php echo e($complaint['description']); ?></div>

            <?php if (!empty($complaint['image_path'])): ?>
                <div class="complaint-image-box">
                    <h3 style="margin: 0 0 8px; font-size: 1rem; color: var(--primary);">Attached Image</h3>
                    <img src="<?php echo e(app_url($complaint['image_path'])); ?>" alt="Uploaded issue image">
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2 class="card-title">Status Progress History</h2>

            <?php if (empty($updates)): ?>
                <div class="empty-state" style="padding: 20px 10px;">
                    <p style="margin: 0;">No administrator updates yet. Your complaint is currently <strong><?php echo e($complaint['status']); ?></strong>.</p>
                </div>
            <?php else: ?>
                <ul class="history-list">
                    <?php foreach ($updates as $upd): ?>
                        <li class="history-item">
                            <div class="history-meta">
                                <span>By <?php echo e($upd['admin_name']); ?></span>
                                <span><?php echo e(date('d M Y, h:i A', strtotime($upd['updated_at']))); ?></span>
                            </div>
                            <div class="history-status-change">
                                <?php echo e($upd['previous_status']); ?> &rarr;
                                <span class="badge <?php echo e(status_badge_class($upd['new_status'])); ?>">
                                    <?php echo e($upd['new_status']); ?>
                                </span>
                            </div>
                            <p class="history-remark"><?php echo e($upd['remarks']); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
