<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_student();

$studentId = (int)$_SESSION['student_id'];
$errors = [];
$formData = [
    'title' => '',
    'category_id' => '',
    'campus_location' => '',
    'room_number' => '',
    'description' => '',
];

// Load categories for dropdown
$categories = [];
$catRes = $conn->query('SELECT category_id, category_name FROM categories ORDER BY category_id ASC');
if ($catRes) {
    while ($row = $catRes->fetch_assoc()) {
        $categories[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please refresh and try again.';
    } else {
        $formData['title'] = trim($_POST['title'] ?? '');
        $formData['category_id'] = trim($_POST['category_id'] ?? '');
        $formData['campus_location'] = trim($_POST['campus_location'] ?? '');
        $formData['room_number'] = trim($_POST['room_number'] ?? '');
        $formData['description'] = trim($_POST['description'] ?? '');

        if ($formData['title'] === '' || strlen($formData['title']) < 5) {
            $errors[] = 'Complaint title must be at least 5 characters long.';
        }
        if ($formData['category_id'] === '' || !ctype_digit($formData['category_id'])) {
            $errors[] = 'Please select a valid complaint category.';
        }
        if ($formData['campus_location'] === '') {
            $errors[] = 'Campus location is required.';
        }
        if ($formData['description'] === '' || strlen($formData['description']) < 10) {
            $errors[] = 'Please provide a clear description (at least 10 characters).';
        }

        // Verify selected category exists in DB
        $categoryId = (int)$formData['category_id'];
        if (empty($errors)) {
            $catCheck = $conn->prepare('SELECT category_id FROM categories WHERE category_id = ? LIMIT 1');
            $catCheck->bind_param('i', $categoryId);
            $catCheck->execute();
            if (!$catCheck->get_result()->fetch_assoc()) {
                $errors[] = 'Selected category does not exist.';
            }
            $catCheck->close();
        }

        // Optional image upload validation and processing
        $imagePath = null;
        if (empty($errors) && isset($_FILES['complaint_image']) && $_FILES['complaint_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['complaint_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'File upload failed. Please try again with a smaller image.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $errors[] = 'Uploaded image must not exceed 2 MB.';
            } else {
                $allowedMimeToExt = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                ];

                $detectedMime = '';
                if (function_exists('finfo_open')) {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $detectedMime = finfo_file($finfo, $file['tmp_name']);
                    finfo_close($finfo);
                } elseif (function_exists('getimagesize')) {
                    $imgInfo = @getimagesize($file['tmp_name']);
                    $detectedMime = $imgInfo['mime'] ?? '';
                }

                if (!isset($allowedMimeToExt[$detectedMime])) {
                    $errors[] = 'Invalid image format. Only JPG, PNG, and WEBP files are allowed.';
                } else {
                    $uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $ext = $allowedMimeToExt[$detectedMime];
                    $fileName = 'cmp_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $imagePath = 'uploads/' . $fileName;
                    } else {
                        $errors[] = 'Could not save uploaded image. Please check folder permissions.';
                    }
                }
            }
        }

        // Save complaint to database
        if (empty($errors)) {
            $roomNumber = $formData['room_number'] !== '' ? $formData['room_number'] : null;
            $status = 'Pending';

            $stmt = $conn->prepare(
                'INSERT INTO complaints (student_id, category_id, title, description, campus_location, room_number, image_path, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->bind_param(
                'iissssss',
                $studentId,
                $categoryId,
                $formData['title'],
                $formData['description'],
                $formData['campus_location'],
                $roomNumber,
                $imagePath,
                $status
            );

            if ($stmt->execute()) {
                $newComplaintId = (int)$conn->insert_id;
                $stmt->close();

                $formattedId = format_complaint_id($newComplaintId);
                set_flash('success', 'Complaint submitted successfully! Your unique Complaint ID is ' . $formattedId . '.');
                redirect('student/complaint_details.php?id=' . $newComplaintId);
            } else {
                $errors[] = 'Database error while saving your complaint. Please try again.';
                $stmt->close();
            }
        }
    }
}

$pageTitle = 'Submit Complaint';
$activeNav = 'submit';
$isDashboard = true;
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container dashboard-container">
    <div class="dashboard-header">
        <div>
            <h1>Submit a New Complaint</h1>
            <p class="dashboard-subtitle">Describe the campus issue clearly so the maintenance team can resolve it quickly.</p>
        </div>
        <a href="<?php echo e(app_url('student/dashboard.php')); ?>" class="btn btn-outline">Back to Dashboard</a>
    </div>

    <div class="card" style="max-width: 780px;">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <div>
                    <?php foreach ($errors as $error): ?>
                        <div><?php echo e($error); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" id="complaintForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

            <div class="form-group">
                <label for="title">Complaint Title <span class="required-star">*</span></label>
                <input type="text" id="title" name="title" class="form-control" maxlength="150"
                       placeholder="e.g. Ceiling fan not working in CSE Classroom"
                       value="<?php echo e($formData['title']); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="category_id">Complaint Category <span class="required-star">*</span></label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (int)$cat['category_id']; ?>"
                                <?php echo (string)$formData['category_id'] === (string)$cat['category_id'] ? 'selected' : ''; ?>>
                                <?php echo e($cat['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="campus_location">Campus Location <span class="required-star">*</span></label>
                    <input type="text" id="campus_location" name="campus_location" class="form-control" maxlength="120"
                           placeholder="e.g. Academic Block B, Central Library, Boys Hostel 2"
                           value="<?php echo e($formData['campus_location']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="room_number">Room / Lab Number (Optional)</label>
                <input type="text" id="room_number" name="room_number" class="form-control" maxlength="40"
                       placeholder="e.g. Room 204 or CSE Lab 1"
                       value="<?php echo e($formData['room_number']); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description of the Issue <span class="required-star">*</span></label>
                <textarea id="description" name="description" class="form-control"
                          placeholder="Explain the problem in detail (since when it started, severity, exact spot, etc.)" required><?php echo e($formData['description']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="complaint_image">Attach Photo (Optional)</label>
                <input type="file" id="complaint_image" name="complaint_image" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <span class="form-hint">Supported formats: JPG, PNG, WEBP. Maximum file size: 2 MB.</span>
                <div class="image-preview-wrap" id="imagePreviewWrap">
                    <img id="imagePreview" src="" alt="Selected complaint image preview">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Submit Complaint</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
