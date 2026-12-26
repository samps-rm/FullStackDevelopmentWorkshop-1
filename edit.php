<?php
require __DIR__ . '/connect.php';
require 'auth_check.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, ImagePath
     FROM Courses
     WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    http_response_code(404);
    exit('Course not found.');
}

$title = $record['CourseName'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');

    if ($title === '') {
        $errors[] = 'Course title is required.';
    } elseif (mb_strlen($title, 'UTF-8') > 150) {
        $errors[] = 'Course title cannot exceed 150 characters.';
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {
        $uploadDir = __DIR__ . '/uploads/';

        if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            $errors[] = 'The uploads folder is missing or not writable.';
        } else {
            $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            $imagePath = $uploadDir . $imageFile;

            if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
                $errors[] = 'The image could not be saved.';
                $imageFile = null;
                $imagePath = null;
            }
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :title,
                     ImagePath = COALESCE(:image, ImagePath)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'image' => $imageFile,
                'id' => $id,
            ]);

            // Remove the previous uploaded image only after the update succeeds.
            if (
                $imageFile !== null &&
                !empty($record['ImagePath']) &&
                strpos($record['ImagePath'], 'assets/') !== 0
            ) {
                $oldName = basename($record['ImagePath']);
                $oldPath = __DIR__ . '/uploads/' . $oldName;

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php?updated=1');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'Unable to update the course. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Edit Course</title>
</head>
<body>
<section class="resources-section">
    <h2>Edit Course</h2>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!empty($record['ImagePath'])): ?>
        <p>Current image:</p>
        <img
            src="<?= htmlspecialchars($record['ImagePath'], ENT_QUOTES, 'UTF-8') ?>"
            alt="Current course image"
            class="edit-course-image"
        >
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="crud-form">
        <label for="title">Course Title:</label>
        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label for="file">New image (optional; JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="course-btn">Update Course</button>
    </form>

    <a href="index.php">Cancel and Go Back</a>
</section>
</body>
</html>
