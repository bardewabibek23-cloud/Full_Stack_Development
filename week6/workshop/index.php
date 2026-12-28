<?php
require 'session_config.php';
require_once 'connect.php';
require_once 'functions.php';
require 'blade.php';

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

echo $blade->run('index', [
    'courses' => $courses,
    'search' => $search,
    'courseFilter' => $courseFilter,
    'totalResources' => $totalResources,
    'totalWeeks' => $totalWeeks,
    'totalPages' => $totalPages,
    'page' => $page,
    'resources' => $resources
]);