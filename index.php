<?php

require_once "connect.php";
require_once "functions.php";

// Get the search and filter values from the URL
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 10;

// Only allow the course levels used by the website
if (!in_array($filter, ['', 'Beginner', 'Intermediate', 'Advanced'])) {
    $filter = '';
}

// Prepare the search and filter conditions
$where = [];
$params = [];

if ($search !== '') {

    $where[] = '(c.CourseName LIKE :searchName OR c.Description LIKE :searchDescription)';

    $params['searchName'] = '%' . $search . '%';

    $params['searchDescription'] = '%' . $search . '%';

}

if ($filter !== '') {

    $where[] = 'c.Level = :filter';

    $params['filter'] = $filter;

}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';


// Count the matching courses
$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Courses c' . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;


// Get the courses for the current page
$sql = 'SELECT c.CourseID, c.CourseName, c.Description,
        c.Image, c.ImageAlt, c.Level, c.LengthWeeks
        FROM Courses c'
        . $whereSql
        . ' ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {

    $stmt->bindValue(':' . $key, $value);

}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$featuredCourses = $stmt->fetchAll();


// Get all beginner courses for the Beginner Courses section
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, Image, ImageAlt, Level, LengthWeeks
     FROM Courses
     WHERE Level = ?
     ORDER BY CourseID DESC'
);

$stmt->execute(['Beginner']);

$beginnerCourses = $stmt->fetchAll();


// Get all courses for the Course at a Glance section
$stmt = $pdo->query(
    'SELECT CourseName, LengthWeeks
     FROM Courses
     ORDER BY CourseID'
);

$allCourses = $stmt->fetchAll();

$courseSummaries = getCourseSummaries($allCourses);

$totalWeeks = getTotalWeeks($allCourses);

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
                <li><a href="add.php">Add Course</a></li>
                <li><a href="login.php">login</a></li>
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

                <!-- Search and filter form -->
                <form method="get" action="index.php">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search courses"
                        value="<?php echo htmlspecialchars($search); ?>">

                    <select name="filter">

                        <option value="">All Levels</option>

                        <option value="Beginner"
                            <?php if ($filter === 'Beginner') { echo 'selected'; } ?>>
                            Beginner
                        </option>

                        <option value="Intermediate"
                            <?php if ($filter === 'Intermediate') { echo 'selected'; } ?>>
                            Intermediate
                        </option>

                        <option value="Advanced"
                            <?php if ($filter === 'Advanced') { echo 'selected'; } ?>>
                            Advanced
                        </option>

                    </select>

                    <button type="submit">Search</button>

                    <a href="index.php">Reset</a>

                </form>

                <div class="course-grid">

                    <?php

                    if (!$featuredCourses) {

                        echo '<p>No records found.</p>';

                    }

                    foreach ($featuredCourses as $course) {

                    ?>

                        <article class="course-card">

                            <?php if (!empty($course["Image"])) { ?>

                                <?php

                                if (filter_var($course["Image"], FILTER_VALIDATE_URL)) {

                                    $imageSrc = $course["Image"];

                                } else {

                                    $imageSrc = "uploads/" . rawurlencode($course["Image"]);

                                }

                                ?>

                                <img
                                    src="<?php echo htmlspecialchars($imageSrc); ?>"
                                    alt="<?php echo htmlspecialchars($course["ImageAlt"] ?? ''); ?>">

                            <?php } ?>

                            <div class="card-content">

                                <h3><?php echo htmlspecialchars($course["CourseName"]); ?></h3>

                                <p>
                                    <?php echo htmlspecialchars($course["Description"]); ?>
                                </p>

                                <p>Level: <?php echo htmlspecialchars($course["Level"]); ?></p>

                                <p>
                                    Length:
                                    <?php echo formatDuration((int) $course["LengthWeeks"]); ?>
                                </p>

                                <a href="#resources">View Resources</a>

                                <p>
                                    <a href="edit.php?id=<?php echo (int) $course["CourseID"]; ?>">
                                        Edit
                                    </a>

                                    |

                                    <a href="delete.php?id=<?php echo (int) $course["CourseID"]; ?>">
                                        Delete
                                    </a>
                                </p>

                            </div>

                        </article>

                    <?php

                    }

                    ?>

                </div>

                <!-- Pagination links -->
                <p>Pages:

                    <?php

                    for ($i = 1; $i <= $totalPages; $i++) {

                        $linkParams = ['page' => $i];

                        if ($search !== '') {

                            $linkParams['q'] = $search;

                        }

                        if ($filter !== '') {

                            $linkParams['filter'] = $filter;

                        }

                        $url = 'index.php?' . http_build_query($linkParams);

                        echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';

                    }

                    ?>

                </p>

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

                            <?php if (!empty($course["Image"])) { ?>

                                <?php

                                if (filter_var($course["Image"], FILTER_VALIDATE_URL)) {

                                    $imageSrc = $course["Image"];

                                } else {

                                    $imageSrc = "uploads/" . rawurlencode($course["Image"]);

                                }

                                ?>

                                <img
                                    src="<?php echo htmlspecialchars($imageSrc); ?>"
                                    alt="<?php echo htmlspecialchars($course["ImageAlt"] ?? ''); ?>">

                            <?php } ?>

                            <div class="card-content">

                                <h3><?php echo htmlspecialchars($course["CourseName"]); ?></h3>

                                <p>
                                    <?php echo htmlspecialchars($course["Description"]); ?>
                                </p>

                                <p>Level: <?php echo htmlspecialchars($course["Level"]); ?></p>

                                <p>
                                    Length:
                                    <?php echo formatDuration((int) $course["LengthWeeks"]); ?>
                                </p>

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

                        <li><?php echo htmlspecialchars($summary); ?></li>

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