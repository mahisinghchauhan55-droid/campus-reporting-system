<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$studentId = (int)$_SESSION['student_id'];
$statusFilter = trim($_GET['status'] ?? '');
$allowedStatuses = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

if ($statusFilter !== '' && !in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = '';
}

$sql = 'SELECT c.complaint_id, c.title, c.campus_location, c.room_number, c.status, c.created_at, cat.category_name
        FROM complaints c
        INNER JOIN categories cat ON c.category_id = cat.category_id
        WHERE c.student_id = ?';

$params = [$studentId];
$types = 'i';

if ($statusFilter !== '') {
    $sql .= ' AND c.status = ?';
    $params[] = $statusFilter;
    $types .= 's';
}

$sql .= ' ORDER BY c.created_at DESC, c.complaint_id DESC';

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$complaints = [];
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}
$stmt->close();

$pageTitle = 'My Complaints';
$activeNav = 'complaints';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>My Complaints</h1>
            <p class="dashboard-subtitle">View all complaints you have submitted and track their current status.</p>
        </div>
        <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="btn btn-primary">+ Submit New Complaint</a>
    </div>

    <div class="card">
        <form action="" method="GET" class="filter-bar">
            <div class="filter-field" style="max-width: 260px;">
                <label for="status">Filter by Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <?php foreach ($allowedStatuses as $st): ?>
                        <option value="<?php echo e($st); ?>" <?php echo $statusFilter === $st ? 'selected' : ''; ?>>
                            <?php echo e($st); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                <a href="<?php echo e(app_url('student/my_complaints.php')); ?>" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </form>

        <?php if (empty($complaints)): ?>
            <div class="empty-state">
                <p>No complaints found<?php echo $statusFilter !== '' ? ' for status "' . e($statusFilter) . '"' : ''; ?>.</p>
                <a href="<?php echo e(app_url('student/submit_complaint.php')); ?>" class="btn btn-primary btn-sm">Submit a Complaint</a>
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
                            <th>Submission Date</th>
                            <th>Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($complaints as $row): ?>
                            <tr>
                                <td><strong><?php echo e(format_complaint_id((int)$row['complaint_id'])); ?></strong></td>
                                <td><?php echo e($row['title']); ?></td>
                                <td><?php echo e($row['category_name']); ?></td>
                                <td>
                                    <?php echo e($row['campus_location']); ?>
                                    <?php if (!empty($row['room_number'])): ?>
                                        <br><small style="color: var(--text-muted);">Room: <?php echo e($row['room_number']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e(date('d M Y, h:i A', strtotime($row['created_at']))); ?></td>
                                <td>
                                    <span class="badge <?php echo e(status_badge_class($row['status'])); ?>">
                                        <?php echo e($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(app_url('student/complaint_details.php?id=' . (int)$row['complaint_id'])); ?>" class="btn btn-outline btn-sm">
                                        View Details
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
