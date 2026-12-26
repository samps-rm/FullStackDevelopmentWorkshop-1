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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM Courses
             WHERE CourseID = :id'
        );
        $del->execute(['id' => $id]);

        // Delete only the corresponding file from the uploads folder.
        // Existing images stored in assets/ are not removed.
        if (
            !empty($record['ImagePath']) &&
            strpos($record['ImagePath'], 'assets/') !== 0
        ) {
            $fileName = basename($record['ImagePath']);
            $path = __DIR__ . '/uploads/' . $fileName;

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php?deleted=1');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Unable to delete this course. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Delete Course</title>
</head>
<body>
<section class="resources-section">
    <h2>Delete Course</h2>

    <?php if ($error): ?>
        <p class="errors"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p>
        Are you sure you want to delete
        <strong><?= htmlspecialchars($record['CourseName'], ENT_QUOTES, 'UTF-8') ?></strong>?
    </p>

    <form method="post" class="crud-form">
        <button type="submit" class="course-btn">Yes, Delete</button>
        <a href="index.php">Cancel</a>
    </form>
</section>
</body>
</html>
