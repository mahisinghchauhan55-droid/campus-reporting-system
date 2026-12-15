<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/complaints.php');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Invalid form submission. Please try again.');
    redirect('admin/complaints.php');
}

$complaintId = isset($_POST['complaint_id']) && ctype_digit($_POST['complaint_id']) ? (int)$_POST['complaint_id'] : 0;
$newStatus = trim($_POST['status'] ?? '');
$remarks = trim($_POST['remarks'] ?? '');
$adminId = (int)$_SESSION['admin_id'];

$allowedStatuses = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

if ($complaintId <= 0) {
    set_flash('error', 'Invalid complaint ID.');
    redirect('admin/complaints.php');
}

if (!in_array($newStatus, $allowedStatuses, true)) {
    set_flash('error', 'Invalid status selected.');
    redirect('admin/complaint_details.php?id=' . $complaintId);
}

if ($remarks === '') {
    set_flash('error', 'Please enter a remark explaining the action taken.');
    redirect('admin/complaint_details.php?id=' . $complaintId);
}

// Perform status update and history logging inside a transaction
$conn->begin_transaction();

try {
    $selectStmt = $conn->prepare('SELECT status FROM complaints WHERE complaint_id = ? LIMIT 1');
    $selectStmt->bind_param('i', $complaintId);
    $selectStmt->execute();
    $currentRow = $selectStmt->get_result()->fetch_assoc();
    $selectStmt->close();

    if (!$currentRow) {
        $conn->rollback();
        set_flash('error', 'Complaint not found.');
        redirect('admin/complaints.php');
    }

    $previousStatus = $currentRow['status'];

    $updateStmt = $conn->prepare('UPDATE complaints SET status = ?, updated_at = NOW() WHERE complaint_id = ?');
    $updateStmt->bind_param('si', $newStatus, $complaintId);
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to update complaint status.');
    }
    $updateStmt->close();

    $historyStmt = $conn->prepare(
        'INSERT INTO complaint_updates (complaint_id, admin_id, previous_status, new_status, remarks)
         VALUES (?, ?, ?, ?, ?)'
    );
    $historyStmt->bind_param('iisss', $complaintId, $adminId, $previousStatus, $newStatus, $remarks);
    if (!$historyStmt->execute()) {
        throw new Exception('Failed to record complaint update history.');
    }
    $historyStmt->close();

    $conn->commit();
    set_flash('success', 'Complaint status updated to "' . $newStatus . '" and saved to history.');
} catch (Exception $ex) {
    $conn->rollback();
    set_flash('error', 'Could not update complaint status. Please try again.');
}

redirect('admin/complaint_details.php?id=' . $complaintId);
