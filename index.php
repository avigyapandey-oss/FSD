
<?php

require_once "functions.php";

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn the basics of HTML, CSS and web design to create your own websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Laptop showing a digital workspace",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Understand computer systems, programming concepts and technology.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3",
        "alt" => "Computer used for technology studies",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Study Skills",
        "description" => "Improve your learning habits, time management and study techniques.",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8",
        "alt" => "Open book and notes on a study desk",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudySpace | Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <h1>StudySpace</h1>
            <p>Your space to learn and grow</p>
        </div>

        <!-- Navigation -->
        <nav>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
            </ul>
        </nav>
    </header>


    <!-- Main page layout -->
    <div class="page-layout">

        <main>

            <!-- Home section -->
            <section id="home" class="hero">
                <div class="hero-text">
                    <p class="small-heading">WELCOME TO STUDYSPACE</p>
                    <h2>Learn something new every day.</h2>
                    <p>
                        Explore helpful courses, study materials and learning
                        resources. Everything you need to support your studies
                        in one place.
                    </p>
                    <a href="#courses" class="main-button">Explore Courses</a>
                </div>

                <figure class="hero-image">
                    <img
                        src="https://images.unsplash.com/photo-1497633762265-9d179a990aa6"
                        alt="Books and study materials arranged on a desk">
                    <figcaption>Your journey to knowledge starts here.</figcaption>
                </figure>
            </section>


            <!-- Courses section -->
            <section id="courses" class="content-section">
                <div class="section-heading">
                    <p class="small-heading">WHAT YOU CAN LEARN</p>
                    <h2>Explore Our Courses</h2>
                    <p>Choose a subject and start learning at your own pace.</p>
                </div>

                <div class="course-grid">

                    <?php

                    foreach ($featuredCourses as $course) {

                    ?>

                        <article class="course-card">
                            <img
                                src="<?php echo $course["image"]; ?>"
                                alt="<?php echo $course["alt"]; ?>">

                            <div class="card-content">
                                <h3><?php echo $course["title"]; ?></h3>
                                <p>
                                    <?php echo $course["description"]; ?>
                                </p>
                                <a href="#resources">View Resources</a>
                            </div>
                        </article>

                    <?php

                    }

                    ?>

                </div>
            </section>


            <!-- Beginner Courses section -->
            <section class="content-section">
                <div class="section-heading">
                    <p class="small-heading">START YOUR LEARNING JOURNEY</p>
                    <h2>Beginner Courses</h2>
                    <p>Explore courses suitable for beginners.</p>
                </div>

                <div class="course-grid">

                    <?php

                    foreach ($beginnerCourses as $course) {

                    ?>

                        <article class="course-card">
                            <img
                                src="<?php echo $course["image"]; ?>"
                                alt="<?php echo $course["alt"]; ?>">

                            <div class="card-content">
                                <h3><?php echo $course["title"]; ?></h3>
                                <p>
                                    <?php echo $course["description"]; ?>
                                </p>
                                <p>Level: <?php echo $course["category"]["Level"]; ?></p>
                                <p>Length: <?php echo $course["category"]["Length"]; ?></p>
                            </div>
                        </article>

                    <?php

                    }

                    ?>

                </div>
            </section>


            <!-- Course at a Glance section -->
            <section class="content-section">
                <div class="section-heading">
                    <p class="small-heading">COURSE OVERVIEW</p>
                    <h2>Course at a Glance</h2>
                    <p>A quick look at our courses and their durations.</p>
                </div>

                <ul>

                    <?php

                    foreach ($courseSummaries as $summary) {

                    ?>

                        <li><?php echo $summary; ?></li>

                    <?php

                    }

                    ?>

                </ul>

                <p>Total study time: <?php echo formatDuration($totalWeeks); ?></p>
            </section>


            <!-- Resources section -->
            <section id="resources" class="content-section resources-section">
                <div class="section-heading">
                    <p class="small-heading">LEARNING MATERIALS</p>
                    <h2>Useful Study Resources</h2>
                    <p>Helpful websites to support your learning.</p>
                </div>

                <div class="resource-list">

                    <article class="resource-item">
                        <h3>HTML and CSS</h3>
                        <p>Learn how to structure and style webpages.</p>
                        <a href="https://www.w3schools.com/"
                           target="_blank">Visit W3Schools</a>
                    </article>

                    <article class="resource-item">
                        <h3>Web Development Documentation</h3>
                        <p>Read guides and examples about web technologies.</p>
                        <a href="https://developer.mozilla.org/"
                           target="_blank">Visit MDN</a>
                    </article>

                    <article class="resource-item">
                        <h3>Programming Practice</h3>
                        <p>Practise programming and improve your skills.</p>
                        <a href="https://www.freecodecamp.org/"
                           target="_blank">Visit freeCodeCamp</a>
                    </article>

                </div>
            </section>


            <!-- Multimedia section -->
            <section id="media" class="content-section">
                <div class="section-heading">
                    <p class="small-heading">LEARN THROUGH MEDIA</p>
                    <h2>Video and Audio Resources</h2>
                    <p>Use multimedia content as another way to learn.</p>
                </div>

                <div class="media-grid">

                    <article class="media-card">
                        <h3>Educational Video</h3>
                        <p>
                            Watch a short educational content.
                        </p>

                        <video controls>
                            <source
                                src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                                type="video/mp4">
                            Your browser does not support the video element.
                        </video>
                    </article>

                    <article class="media-card">
                        <h3>Audio Learning</h3>
                        <p>
                            Listen to this short poem.
                        </p>

                        <audio controls>
                            <source
                                src="https://www.archive.org/download/shortpoetry_010_librivox/enigma_poe_mdr_64kb.mp3"
                                type="audio/mpeg">
                            Your browser does not support the audio element.
                        </audio>
                    </article>

                </div>
            </section>

        </main>


        <!-- Sidebar -->
        <aside>

            <section class="sidebar-box">
                <h2>Announcements</h2>

                <article>
                    <h3>Welcome Students!</h3>
                    <p>
                        Welcome to StudySpace. Explore the learning
                        materials and make the most of your studies.
                    </p>
                </article>
            </section>


            <section class="sidebar-box">
                <h2>Study Tips</h2>

                <ul>
                    <li>Make a daily study plan.</li>
                    <li>Take short breaks.</li>
                    <li>Practise what you learn.</li>
                    <li>Review your notes regularly.</li>
                </ul>
            </section>


            <section class="sidebar-box">
                <h2>Quick Links</h2>

                <ul>
                    <li><a href="#courses">Explore Courses</a></li>
                    <li><a href="#resources">Study Resources</a></li>
                    <li><a href="#media">Media Resources</a></li>
                </ul>
            </section>

        </aside>

    </div>


    <!-- Footer -->
    <footer>
        <h2>StudySpace</h2>
        <p>Your space to learn and grow.</p>
        <p class="copyright">
            &copy; 2026 StudySpace. All rights reserved.
        </p>
    </footer>

</body>
</html>
