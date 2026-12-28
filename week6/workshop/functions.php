
<?php

// Function 1: Format course duration
function formatDuration($weeks) {
    $weeks = (int) $weeks;

    if ($weeks === 1) {
        return $weeks . " week";
    }

    return $weeks . " weeks";
}


// Function 2: Get courses by learning level
function getCoursesByLevel($courses, $level) {

    $filteredCourses = array_filter($courses, function($course) use ($level) {
        return $course["category"]["Level"] === $level;
    });

    return array_values($filteredCourses);
}


// Function 3: Create course summaries
function getCourseSummaries($courses) {

    return array_map(function($course) {
        return $course["title"] . " (" . $course["Length"] . ")";
    }, $courses);
}


// Function 4: Calculate total course duration
function getTotalWeeks($courses) {

    return array_reduce($courses, function($total, $course) {
        return $total + (int) $course["Length"];
    }, 0);
}

?>
