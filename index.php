<?php
require_once "functions.php";
require __DIR__ . '/connect.php';
require 'session_config.php';

$featuredCourses = [
    [
        "title" => "Machine Learning Course",
        "description" => "In this era, this course provides comprehensive understanding of how Machine Learning algorithms are designed. Learn about different algorithms, data processing, and artificial intelligence through practical lessons and examples.",
        "image" => "assets/ml.jpg",
        "alt" => "Machine Learning and Artificial Intelligence illustration",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Python Learning Course",
        "description" => "Start your programming journey with Python. This course introduces basic programming concepts, variables, loops, functions, and object-oriented programming through beginner-friendly lessons.",
        "image" => "assets/py.jpg",
        "alt" => "Illustration of learning Python programming",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ],

    [
        "title" => "Web Development Course",
        "description" => "Learn the fundamentals of web development using HTML and CSS. Understand webpage structure, styling, layouts, and responsive web design.",
        "image" => "assets/ml.jpg",
        "alt" => "Web Development illustration",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

// Workshop Part 2: search, filter and pagination
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM Courses' . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT CourseID, CourseName, ImagePath, Level
        FROM Courses' . $whereSql .
        ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Populate the filter using real levels already stored in the database.
$levelStmt = $pdo->query(
    "SELECT DISTINCT Level FROM Courses
     WHERE Level IS NOT NULL AND Level <> ''
     ORDER BY Level"
);
$levels = $levelStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" type="text/css" href="style.css">

    <title>Learn With Fun</title>
</head>

<body>

    <header>

        <h1>Learn with Fun</h1>

        <nav>
            <ul id="ul">
                <li><a href="#enrolled">Enrolled Course</a></li>
                <li><a href="#courses">Browse Courses</a></li>
                <li><a href="#bookmarks">Bookmarks</a></li>
                <li><a href="#tutors">Tutors</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            </ul>
            
        </nav>

    </header>

    <main>


<section class="resources-section crud-section">

    <h2>Course Management</h2>

<?php if (isset($_GET['added']) && $_GET['added'] == '1'): ?>
    <p class="success">
        Course added successfully!
    </p>
<?php endif; ?>

<?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
    <p class="success">
        Course updated successfully!
    </p>
<?php endif; ?>

<?php if (isset($_GET['deleted']) && $_GET['deleted'] == '1'): ?>
    <p class="success">
        Course deleted successfully!
    </p>
<?php endif; ?>

    <h3>Add New Course</h3>

    <form action="add.php" method="post" enctype="multipart/form-data" class="crud-form">

        <label for="title">Course Title:</label>

        <input
            type="text"
            id="title"
            name="title"
            maxlength="150"
            placeholder="Enter course title"
            required
        >

        <label for="course-file">Image (JPG, PNG or WEBP, maximum 2 MB):</label>

        <input
            type="file"
            id="course-file"
            name="file"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit" class="course-btn">
            Add Course
        </button>

    </form>

    <hr>

    <h3>Manage Existing Courses</h3>

    <form method="get" action="index.php" class="crud-form search-form">
        <input
            type="search"
            name="q"
            placeholder="Search course title"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
        >

        <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $level): ?>
                <option
                    value="<?= htmlspecialchars($level, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $filter === $level ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($level, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="course-btn">Search</button>
        <a href="index.php" class="reset-link">Reset</a>
    </form>


    <?php if (empty($rows)): ?>

        <p>No courses found in the database.</p>

    <?php else: ?>

        <div class="crud-table-wrapper">

            <table class="crud-table">

                <thead>
                    <tr>
                        <th>Course ID</th>
                        <th>Course Name</th>
                        <th>Image</th>
                        <th>Level</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($rows as $row): ?>

                        <tr>

                            <td>
                                <?= (int) $row['CourseID'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $row['CourseName'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?php if (!empty($row['ImagePath'])): ?>
                                    <?php
                                        $courseImage = str_starts_with($row['ImagePath'], 'assets/')
                                            ? $row['ImagePath']
                                            : 'uploads/' . basename($row['ImagePath']);
                                    ?>
                                    <img
                                        src="<?= htmlspecialchars($courseImage, ENT_QUOTES, 'UTF-8') ?>"
                                        alt=""
                                        class="course-thumbnail"
                                    >
                                <?php else: ?>
                                    No image
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Level'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="crud-actions">

                                <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Course pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                    $linkParams = ['page' => $i];
                    if ($search !== '') {
                        $linkParams['q'] = $search;
                    }
                    if ($filter !== '') {
                        $linkParams['filter'] = $filter;
                    }
                    $url = 'index.php?' . http_build_query($linkParams);
                ?>
                <a
                    href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= $i === $page ? 'active' : '' ?>"
                ><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>

</section>


        <div class="main-layout">

            <div class="course-container" id="courses">

                <?php foreach ($featuredCourses as $index => $course): ?>

                    <section class="course-section"
                        <?= $index === 0 ? 'id="enrolled"' : '' ?>>

                        <div class="text-box">

                            <h3>
                                <?= htmlspecialchars($course["title"]) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course["description"]) ?>
                            </p>

                            <a href="#resources" class="course-btn">
                                Explore Course
                            </a>

                            <div class="course-details">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                |
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </div>

                        </div>

                        <figure>

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                                class="course-img"
                            >

                            <figcaption>
                                <?= htmlspecialchars($course["title"]) ?>
                            </figcaption>

                        </figure>

                    </section>

                <?php endforeach; ?>

            </div>

            <aside>

                <h2>Announcements</h2>

                <ul>
                    <li>New Machine Learning course available!</li>
                    <li>Python beginner lessons are now open.</li>
                    <li>New study materials added this week.</li>
                </ul>

                <hr>

                <h2>Study Tips</h2>

                <ul id="study-tips">
                    <li>Set daily learning goals.</li>
                    <li>Practice coding regularly.</li>
                    <li>Take short breaks while studying.</li>
                </ul>

                <hr>

                <h2 id="tutors">Need Help?</h2>

                <p>
                    Explore tutorials and learning materials
                    to improve your skills.
                </p>

            </aside>

        </div>

        <section class="resources-section course-overview" id="beginner-courses">

            <h2>Beginner Courses</h2>

            <div class="course-container">

                <?php foreach ($beginnerCourses as $course): ?>

                    <section class="course-section">

                        <div class="text-box">

                            <h3>
                                <?= htmlspecialchars($course["title"]) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course["description"]) ?>
                            </p>

                            <a href="#resources" class="course-btn">
                                Explore Course
                            </a>

                            <div class="course-details">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                |
                                
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </div>

                        </div>

                        <figure>

                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                                class="course-img"
                            >

                            <figcaption>
                                <?= htmlspecialchars($course["title"]) ?>
                            </figcaption>

                        </figure>

                    </section>

                <?php endforeach; ?>

            </div>

        </section>

        <section class="resources-section">

            <h2>Course at a Glance</h2>

            <ul class="course-summary-list">

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>

                <?php endforeach; ?>

            </ul>

            <h3>Total Study Time</h3>

            <p class="total-study-time">
                Total study time: <?= $totalWeeks ?> weeks
            </p>

        </section>

        <section class="resources-section" id="resources">

            <h2>Learning Resources</h2>

            <div class="resource-grid">

                <article id="ml-resources">

                    <h3>Machine Learning Tutorial</h3>

                    <p>
                        Watch this video to understand the basics
                        of Machine Learning.
                    </p>

                    <video controls>
                        <source src="assets/ml-video.mp4"
                                type="video/mp4">
                    </video>

                </article>

                <article id="python-resources">

                    <h3>Python Audio Lesson</h3>

                    <p>
                        Listen to this audio lesson to improve
                        your Python programming knowledge.
                    </p>

                    <audio controls>
                        <source src="assets/python-audio.mp3"
                                type="audio/mpeg">
                    </audio>

                </article>

            </div>

        </section>

        <section class="resources-section" id="bookmarks">

            <h2>My Bookmarks</h2>

            <p>
                Save your favourite learning materials and access
                them whenever you need.
            </p>

            <div class="bookmark-grid">

                <article class="bookmark-card">

                    <h3>Machine Learning Video</h3>

                    <p>Learn the basics of Machine Learning.</p>

                    <a href="#ml-resources">View Resource →</a>

                </article>

                <article class="bookmark-card">

                    <h3>Python Audio Lesson</h3>

                    <p>Improve your Python programming knowledge.</p>

                    <a href="#python-resources">View Resource →</a>

                </article>

                <article class="bookmark-card">

                    <h3>Study Tips</h3>

                    <p>Explore useful tips for better learning.</p>

                    <a href="#study-tips">View Tips →</a>

                </article>

            </div>

        </section>

    </main>

    <footer>

        <p>&copy; 2026 Learn with Fun. All Rights Reserved.</p>

        <p>Learn Something New Every Day!</p>

    </footer>

</body>

</html>
