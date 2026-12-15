<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$complaintId = isset($_GET['id']) && ctype_digit($_GET['id']) ? (int)$_GET['id'] : 0;
if ($complaintId <= 0) {
    set_flash('error', 'Invalid complaint ID.');
    redirect('admin/complaints.php');
}

$stmt = $conn->prepare(
    'SELECT c.*, cat.category_name,
            s.full_name AS student_name, s.email AS student_email,
            s.enrollment_number, s.department, s.semester
     FROM complaints c
     INNER JOIN categories cat ON c.category_id = cat.category_id
     INNER JOIN students s ON c.student_id = s.student_id
     WHERE c.complaint_id = ?
     LIMIT 1'
);
$stmt->bind_param('i', $complaintId);
$stmt->execute();
$complaint = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$complaint) {
    set_flash('error', 'Complaint record not found.');
    redirect('admin/complaints.php');
}

// Fetch status update history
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

$statuses = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

$pageTitle = 'Manage ' . format_complaint_id($complaintId);
$activeNav = 'admin_complaints';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>Manage Complaint <?php echo e(format_complaint_id((int)$complaint['complaint_id'])); ?></h1>
            <p class="dashboard-subtitle"><?php echo e($complaint['title']); ?></p>
        </div>
        <a href="<?php echo e(app_url('admin/dashboard.php')); ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>

    <div class="details-grid">
        <div>
            <div class="card" style="margin-bottom: 22px;">
                <h2 class="card-title">Complaint Details</h2>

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
                        <h3 style="margin: 0 0 8px; font-size: 1rem; color: var(--primary);">Uploaded Image</h3>
                        <img src="<?php echo e(app_url($complaint['image_path'])); ?>" alt="Complaint uploaded image">
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2 class="card-title">Submitted By (Student Information)</h2>
                <table class="meta-table" style="margin-bottom: 0;">
                    <tr>
                        <th>Student Name</th>
                        <td><?php echo e($complaint['student_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Enrollment No.</th>
                        <td><?php echo e($complaint['enrollment_number']); ?></td>
                    </tr>
                    <tr>
                        <th>College Email</th>
                        <td><?php echo e($complaint['student_email']); ?></td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td><?php echo e($complaint['department']); ?></td>
                    </tr>
                    <tr>
                        <th>Semester</th>
                        <td><?php echo e($complaint['semester']); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div>
            <div class="card" style="margin-bottom: 22px;">
                <h2 class="card-title">Update Complaint Status</h2>

                <form action="<?php echo e(app_url('admin/update_status.php')); ?>" method="POST" id="statusUpdateForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="complaint_id" value="<?php echo (int)$complaint['complaint_id']; ?>">

                    <div class="form-group">
                        <label for="status">New Status <span class="required-star">*</span></label>
                        <select id="status" name="status" class="form-control" required>
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?php echo e($st); ?>" <?php echo $complaint['status'] === $st ? 'selected' : ''; ?>>
                                    <?php echo e($st); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="remarks">Action Remark <span class="required-star">*</span></label>
                        <textarea id="remarks" name="remarks" class="form-control"
                                  placeholder="Explain the action taken or reason for status change..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Save Status Update</button>
                </form>
            </div>

            <div class="card">
                <h2 class="card-title">Complaint Update History</h2>

                <?php if (empty($updates)): ?>
                    <div class="empty-state" style="padding: 18px 10px;">
                        <p style="margin: 0;">No status updates recorded yet.</p>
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
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
