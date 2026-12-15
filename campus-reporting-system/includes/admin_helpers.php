<?php
/**
 * Shared Query Helpers for Administrator Pages
 */

/**
 * Fetch summary complaint counts across the whole system.
 */
function fetch_admin_complaint_stats(mysqli $conn): array
{
    $stats = [
        'total' => 0,
        'pending' => 0,
        'in_progress' => 0,
        'resolved' => 0,
        'rejected' => 0,
    ];

    $sql = "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) AS progress_count,
                SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) AS resolved_count,
                SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) AS rejected_count
            FROM complaints";

    $result = $conn->query($sql);
    if ($result && ($row = $result->fetch_assoc())) {
        $stats['total'] = (int)($row['total'] ?? 0);
        $stats['pending'] = (int)($row['pending_count'] ?? 0);
        $stats['in_progress'] = (int)($row['progress_count'] ?? 0);
        $stats['resolved'] = (int)($row['resolved_count'] ?? 0);
        $stats['rejected'] = (int)($row['rejected_count'] ?? 0);
    }

    return $stats;
}

/**
 * Fetch all categories for dropdown filters.
 */
function fetch_all_categories(mysqli $conn): array
{
    $categories = [];
    $result = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_id ASC');
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    return $categories;
}

/**
 * Search and filter complaints for the administrator table.
 */
function fetch_filtered_complaints(mysqli $conn, string $search, string $statusFilter, int $categoryId): array
{
    $sql = 'SELECT c.complaint_id, c.title, c.campus_location, c.room_number, c.status, c.created_at,
                   s.full_name AS student_name, s.enrollment_number,
                   cat.category_name
            FROM complaints c
            INNER JOIN students s ON c.student_id = s.student_id
            INNER JOIN categories cat ON c.category_id = cat.category_id
            WHERE 1=1';

    $params = [];
    $types = '';

    $allowedStatuses = ['Pending', 'In Progress', 'Resolved', 'Rejected'];
    if ($statusFilter !== '' && in_array($statusFilter, $allowedStatuses, true)) {
        $sql .= ' AND c.status = ?';
        $params[] = $statusFilter;
        $types .= 's';
    }

    if ($categoryId > 0) {
        $sql .= ' AND c.category_id = ?';
        $params[] = $categoryId;
        $types .= 'i';
    }

    if ($search !== '') {
        // Support searching by formatted ID like CMP-0004 or numeric ID 4, or text match
        $numericSearch = 0;
        if (preg_match('/^(?:CMP-)?0*(\d+)$/i', $search, $matches)) {
            $numericSearch = (int)$matches[1];
        }

        $like = '%' . $search . '%';
        if ($numericSearch > 0) {
            $sql .= ' AND (c.complaint_id = ? OR c.title LIKE ? OR s.full_name LIKE ? OR s.enrollment_number LIKE ? OR c.campus_location LIKE ?)';
            $params[] = $numericSearch;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= 'issss';
        } else {
            $sql .= ' AND (c.title LIKE ? OR s.full_name LIKE ? OR s.enrollment_number LIKE ? OR c.campus_location LIKE ?)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= 'ssss';
        }
    }

    $sql .= ' ORDER BY c.created_at DESC, c.complaint_id DESC';

    $complaints = [];
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $complaints[] = $row;
        }
        $stmt->close();
    }

    return $complaints;
}
