<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

require_admin();

$search = trim($_GET['search'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$categoryId = isset($_GET['category']) && ctype_digit($_GET['category']) ? (int)$_GET['category'] : 0;

$categories = fetch_all_categories($conn);
$complaints = fetch_filtered_complaints($conn, $search, $statusFilter, $categoryId);
$statuses = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

$pageTitle = 'All Complaints';
$activeNav = 'admin_complaints';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <?php render_flash(); ?>

    <div class="dashboard-header">
        <div>
            <h1>All Campus Complaints</h1>
            <p class="dashboard-subtitle">Search, filter, and manage complaints submitted by students.</p>
        </div>
        <a href="<?php echo e(app_url('admin/dashboard.php')); ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>

    <div class="card">
        <form action="" method="GET" class="filter-bar">
            <div class="filter-field">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" class="form-control"
                       placeholder="ID (e.g. CMP-0001), title, student, or location"
                       value="<?php echo e($search); ?>">
            </div>

            <div class="filter-field" style="max-width: 190px;">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?php echo e($st); ?>" <?php echo $statusFilter === $st ? 'selected' : ''; ?>>
                            <?php echo e($st); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field" style="max-width: 230px;">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat['category_id']; ?>"
                            <?php echo $categoryId === (int)$cat['category_id'] ? 'selected' : ''; ?>>
                            <?php echo e($cat['category_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                <a href="<?php echo e(app_url('admin/complaints.php')); ?>" class="btn btn-outline btn-sm">Reset</a>
            </div>
        </form>

        <?php if (empty($complaints)): ?>
            <div class="empty-state">
                <p>No complaints found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Complaint ID</th>
                            <th>Student Name</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($complaints as $row): ?>
                            <tr>
                                <td><strong><?php echo e(format_complaint_id((int)$row['complaint_id'])); ?></strong></td>
                                <td>
                                    <?php echo e($row['student_name']); ?>
                                    <br><small style="color: var(--text-muted);"><?php echo e($row['enrollment_number']); ?></small>
                                </td>
                                <td><?php echo e($row['title']); ?></td>
                                <td><?php echo e($row['category_name']); ?></td>
                                <td><?php echo e($row['campus_location']); ?></td>
                                <td><?php echo e(date('d M Y', strtotime($row['created_at']))); ?></td>
                                <td>
                                    <span class="badge <?php echo e(status_badge_class($row['status'])); ?>">
                                        <?php echo e($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(app_url('admin/complaint_details.php?id=' . (int)$row['complaint_id'])); ?>" class="btn btn-primary btn-sm">
                                        Manage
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
