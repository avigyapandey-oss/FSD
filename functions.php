<?php

function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}

function getCourseSummaries($courses) {

    return array_map(
        fn($course) => $course["CourseName"] . " (" . formatDuration((int) $course["LengthWeeks"]) . ")",
        $courses
    );

}

function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["LengthWeeks"],
        0
    );

}

?>