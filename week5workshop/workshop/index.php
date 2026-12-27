<?php
require 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';

// Get available courses for the filter dropdown
$courses = $pdo->query(
    "SELECT CourseID, CourseName FROM Courses ORDER BY CourseName"
)->fetchAll();

// Get search and filter values
$search = trim($_GET['q'] ?? '');
$courseFilter = $_GET['filter'] ?? '';

if (!filter_var($courseFilter, FILTER_VALIDATE_INT)) {
    $courseFilter = '';
}

// Build the SQL conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = "(Resources.Title LIKE :search1
                 OR Resources.Description LIKE :search2)";
    $params['search1'] = "%$search%";
    $params['search2'] = "%$search%";
}

if ($courseFilter !== '') {
    $where[] = "Resources.CourseID = :course";
    $params['course'] = (int)$courseFilter;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Count matching resources and calculate total duration
$summarySQL = "SELECT
                   COUNT(*) AS totalResources,
                   COALESCE(SUM(Courses.DurationWeeks), 0) AS totalWeeks
               FROM Resources
               INNER JOIN Courses
               ON Resources.CourseID = Courses.CourseID
               $whereSQL";

$stmt = $pdo->prepare($summarySQL);
$stmt->execute($params);
$summary = $stmt->fetch();

$totalResources = (int)$summary['totalResources'];
$totalWeeks = (int)$summary['totalWeeks'];

// Pagination settings
$perPage = 10;
$totalPages = max(1, (int)ceil($totalResources / $perPage));

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Get resources for the current page
$sql = "SELECT
            Resources.ResourceID,
            Resources.Title,
            Resources.Description,
            Resources.ImagePath,
            Resources.AltText,
            Resources.ResourceURL,
            Courses.CourseID,
            Courses.CourseName,
            Courses.Level,
            Courses.DurationWeeks
        FROM Resources
        INNER JOIN Courses
        ON Resources.CourseID = Courses.CourseID
        $whereSQL
        ORDER BY Resources.ResourceID DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$resources = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Learning Resources</title>

    <link rel="stylesheet" href="style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

    <header>
    <h1>Student Learning Resources</h1>
    <p>Resources for students</p>

    <?php if (isset($_SESSION['user_id'])): ?>

        <p>
            Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!
            <a href="logout.php">Logout</a>
        </p>

    <?php else: ?>

        <p>
            <a href="login.php">Login</a> |
            <a href="register.php">Register</a>
        </p>

     <?php endif; ?>

    </header>


    <nav>
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#subjects">Subjects</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>


    <main>

        <div class="main-content">

            <section id="home">

                <h2>Welcome</h2>

                <p>
                    Welcome to my learning website. Here students
                    can find useful websites, study materials and
                    videos to help them learn different subjects.
                </p>

                <figure>
                    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80"
                         alt="Students studying in a library">

                    <figcaption>Students studying in a library</figcaption>
                </figure>

            </section>


            
<section id="resources">

    <h2>Learning Resources</h2>


<form method="get" action="index.php" class="search-form">

    <label for="q">Search Resources</label>
    <input
        type="text"
        id="q"
        name="q"
        placeholder="Search by title or description..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <label for="course">Filter by Course</label>
    <select id="course" name="filter">

        <option value="">All Courses</option>

        <?php foreach ($courses as $course): ?>

            <option
                value="<?= (int)$course['CourseID'] ?>"
                <?= (string)$courseFilter === (string)$course['CourseID'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($course['CourseName']) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <button type="submit">Search</button>

    <a href="index.php">Clear Filters</a>

</form>

<p>
    Found <?= $totalResources ?> resource(s).
</p>


    <div class="resource-grid">

        <?php foreach ($resources as $resource): ?>

            <article class="resource-card">

                <img src="<?= htmlspecialchars($resource['ImagePath'] ?? '') ?>"
                     alt="<?= htmlspecialchars($resource['AltText'] ?? '') ?>">

                <h3><?= htmlspecialchars($resource['Title']) ?></h3>

                <p><?= htmlspecialchars($resource['Description'] ?? '') ?></p>

                <span><?= htmlspecialchars($resource['CourseName']) ?></span>

                <a href="<?= htmlspecialchars($resource['ResourceURL'] ?? '') ?>">
                    Visit Website
                </a>
                <a href="edit.php?id=<?= (int)$resource['ResourceID'] ?>">
                      Edit Resource
                </a>

                <a href="delete.php?id=<?= (int)$resource['ResourceID'] ?>">
                    Delete Resource
                </a>

            </article>

        <?php endforeach; ?>

    </div>


<?php if ($totalPages > 1): ?>

    <div class="pagination">

        <?php if ($page > 1): ?>
            <a href="?q=<?= urlencode($search) ?>&filter=<?= urlencode((string)$courseFilter) ?>&page=<?= $page - 1 ?>">
                Previous
            </a>
        <?php endif; ?>

        <span>Page <?= $page ?> of <?= $totalPages ?></span>

        <?php if ($page < $totalPages): ?>
            <a href="?q=<?= urlencode($search) ?>&course=<?= urlencode((string)$courseFilter) ?>&page=<?= $page + 1 ?>">
                Next
            </a>
        <?php endif; ?>

    </div>

<?php endif; ?>


    <h3>Beginner Resources</h3>

    <?php foreach ($resources as $resource): ?>

        <?php if ($resource['Level'] === 'Beginner'): ?>

            <p>
                <?= htmlspecialchars($resource['Title']) ?>
                -
                <?= htmlspecialchars($resource['Level']) ?>
            </p>

        <?php endif; ?>

    <?php endforeach; ?>

    <h3>Course Summaries</h3>

    <ul>

        <?php foreach ($resources as $resource): ?>

            <li>
                <?= htmlspecialchars($resource['CourseName']) ?>
                -
                <?= htmlspecialchars($resource['DurationWeeks']) ?>
                weeks
            </li>

        <?php endforeach; ?>

    </ul>

    <h3>Total Course Duration</h3>

    <p>
        All courses together take
        <strong><?= htmlspecialchars((string) $totalWeeks) ?> weeks</strong>.
    </p>

</section>



            <section id="subjects">

                <h2>Subjects</h2>

                <div class="subject-list">

                    <div class="subject">
                        <h3>Programming</h3>
                        <p>Basic programming and coding.</p>
                    </div>

                    <div class="subject">
                        <h3>Cybersecurity</h3>
                        <p>Computer security and protection.</p>
                    </div>

                    <div class="subject">
                        <h3>Web Development</h3>
                        <p>Creating websites using HTML and CSS.</p>
                    </div>

                </div>

            </section>


            <section id="media">

                <h2>Learning Media</h2>

                <h3>HTML Coding Tutorial</h3>

                <p>
                    This video explains how to create a website using HTML.
                </p>

                <video width="100%" controls>

                    <source src="HTML_tutorial.mp4" type="video/mp4">

                    Your browser does not support video.

                </video>


                <h3>Audio</h3>

                <p>Listen to some music while studying.</p>

                <audio controls>

                    <source src="HTML_Voiceover.wav" type="audio/wav">

                    Your browser does not support audio.

                </audio>

            </section>


            <section id="about">

                <h2>About</h2>

                <p>
                    This website is my Week 5 workshop project.
                    I created it using HTML, CSS and PHP to provide
                    useful learning resources for students.
                </p>

            </section>

        </div>


        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Study every day.</li>
                <li>Take short breaks.</li>
                <li>Practice coding.</li>
                <li>Make notes.</li>
                <li>Ask questions.</li>
            </ul>

            <p>
                Keep learning and practicing.
            </p>

        </aside>

    </main>


    <footer>
        <p>Student Learning Resources - Week 5 Workshop</p>
    </footer>

</body>

</html>
