<?php

function formatDuration($weeks)
{
    return $weeks . " weeks";
}

function getCoursesByLevel($courses, $level)
{
    $newCourses = [];

    foreach($courses as $course)
    {
        if($course["level"] == $level)
        {
            $newCourses[] = $course;
        }
    }

    return $newCourses;
}

function getCourseSummaries($courses)
{
    $summaries = [];

    foreach($courses as $course)
    {
        $summaries[] = $course["title"] . " (" . $course["length"] . " weeks)";
    }

    return $summaries;
}

function getTotalWeeks($courses)
{
    $total = 0;

    foreach($courses as $course)
    {
        $total += $course["length"];
    }

    return $total;
}

?>