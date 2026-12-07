<?php

require_once "functions.php";

$courses = [
    [
        "title" => "HTML Fundamentals",
        "description" => "Learn the structure of web pages using HTML5 semantic elements.",
        "image" => "images/html-course.jpg",
        "alt" => "HTML Course",
        "level" => "Beginner",
        "length" => 4
    ],

    [
        "title" => "CSS Essentials",
        "description" => "Design responsive websites with modern CSS techniques.",
        "image" => "images/css-course.jpg",
        "alt" => "CSS Course",
        "level" => "Beginner",
        "length" => 5
    ],

    [
        "title" => "JavaScript Basics",
        "description" => "Make websites interactive by learning JavaScript concepts.",
        "image" => "images/javascript-course.jpg",
        "alt" => "JavaScript Course",
        "level" => "Intermediate",
        "length" => 6
    ]
];

$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub - Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>LearnHub</h1>
    <p>Your One-Stop Student Learning Resource Platform</p>
</header>

<nav>
    <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#announcements">Announcements</a></li>
    </ul>
</nav>

<div class="container">

<main>

<section class="hero">
    <figure>
        <img src="images/banner.jpg" alt="Students studying together">
        <figcaption>
            Students working together to improve learning outcomes.
        </figcaption>
    </figure>
</section>

<section id="courses">

    <h2>Featured Courses</h2>

    <div class="course-grid">

        <?php foreach($courses as $course){ ?>

        <article class="card">

            <img src="<?php echo $course['image']; ?>" alt="<?php echo $course['alt']; ?>">

            <h3><?php echo $course['title']; ?></h3>

            <p><?php echo $course['description']; ?></p>

            <p>Level: <?php echo $course['level']; ?></p>

            <p>Duration: <?php echo $course['length']; ?> weeks</p>

        </article>

        <?php } ?>

    </div>

</section>

<section id="resources">
    <h2>Learning Resources</h2>

    <ul>
        <li><a href="#">HTML Study Guide</a></li>
        <li><a href="#">CSS Cheat Sheet</a></li>
        <li><a href="#">Programming Tutorials</a></li>
        <li><a href="#">Academic Writing Resources</a></li>
    </ul>
</section>

<section id="media">

    <h2>Multimedia Learning</h2>

    <h3>Video Tutorial</h3>

    <video controls width="100%">
        <source src="video/tutorial.mp4" type="video/mp4">
    </video>

    <h3>Study Audio</h3>

    <audio controls>
        <source src="audio/study-music.mp3" type="audio/mpeg">
    </audio>

</section>

<section id="announcements">

    <h2>Latest Announcements</h2>

    <article>
        <h3>Workshop Submission</h3>
        <p>
            Submit your website before the deadline and deploy it on the college server.
        </p>
    </article>

    <article>
        <h3>New Learning Materials</h3>
        <p>
            Additional resources for HTML and CSS have been uploaded.
        </p>
    </article>

</section>

</main>

<aside>

    <h2>Quick Links</h2>

    <ul>
        <li><a href="#">Library</a></li>
        <li><a href="#">Student Portal</a></li>
        <li><a href="#">Timetable</a></li>
        <li><a href="#">Assignments</a></li>
    </ul>

    <h2>Study Tips</h2>

    <p>
        Practice coding daily, take notes, and work on mini projects
        to improve your web development skills.
    </p>

    <h2>Course Summary</h2>

    <ul>

        <?php foreach($courseSummaries as $summary){ ?>

        <li><?php echo $summary; ?></li>

        <?php } ?>

    </ul>

    <p>
        <strong>Beginner Courses:</strong>
        <?php echo count($beginnerCourses); ?>
    </p>

    <p>
        <strong>Total Study Time:</strong>
        <?php echo $totalWeeks; ?> weeks
    </p>

</aside>

</div>

<footer>
    <p>&copy; 2026 LearnHub | Student Learning Resource Platform</p>
</footer>

</body>
</html>