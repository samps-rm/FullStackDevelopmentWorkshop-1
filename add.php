<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';


$errors = [];
$title = '';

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
                'INSERT INTO Courses (CourseName, ImagePath)
                 VALUES (:title, :image)'
            );
            $stmt->execute([
                'title' => $title,
                'image' => $imageFile,
            ]);

            header('Location: index.php?added=1');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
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
    <title>Add Course</title>
</head>
<body>
<section class="resources-section">
    <h2>Add New Course</h2>

    <?php if (!empty($errors)): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="add.php" method="post" enctype="multipart/form-data" class="crud-form">
        <label for="title">Course Title:</label>
        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Enter course title"
            required
        >

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

        <button type="submit" class="course-btn">Add Course</button>
    </form>

    <a href="index.php">Back to Courses</a>
</section>
</body>
</html>
