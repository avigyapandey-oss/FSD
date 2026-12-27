<?php

require 'auth_check.php';

require __DIR__ . '/connect.php';

// Get the course ID from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {

    header('Location: index.php');
    exit;

}


// Find the course
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Image
     FROM Courses
     WHERE CourseID = ?'
);

$stmt->execute([$id]);

$record = $stmt->fetch();

if (!$record) {

    exit('Course not found.');

}


$error = '';


// Delete only after the confirmation form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $stmt = $pdo->prepare(
            'DELETE FROM Courses WHERE CourseID = ?'
        );

        $stmt->execute([$id]);


        // Remove the uploaded image if the course had one
        if (!empty($record['Image'])) {

            if (!filter_var($record['Image'], FILTER_VALIDATE_URL)) {

                $path = __DIR__ . '/uploads/' . basename($record['Image']);

                if (is_file($path)) {

                    unlink($path);

                }

            }

        }


        header('Location: index.php');
        exit;

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $error = 'This course could not be deleted. It may still have learning resources connected to it.';

    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Course | StudySpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <div class="logo">
            <h1>StudySpace</h1>
            <p>Your space to learn and grow</p>
        </div>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>


    <div class="page-layout">

        <main>

            <section class="content-section resources-section">

                <div class="section-heading">
                    <p class="small-heading">MANAGE COURSES</p>
                    <h2>Delete Course</h2>
                </div>


                <?php if ($error !== '') { ?>

                    <p><?php echo htmlspecialchars($error); ?></p>

                <?php } ?>


                <p>
                    Are you sure you want to delete
                    <strong><?php echo htmlspecialchars($record['CourseName']); ?></strong>?
                </p>

                <p>This action cannot be undone.</p>


                <form method="post">

                    <button type="submit">Yes, Delete</button>

                    <a href="index.php">Cancel</a>

                </form>

            </section>

        </main>

    </div>


    <footer>
        <h2>StudySpace</h2>
        <p>Your space to learn and grow.</p>
        <p class="copyright">&copy; 2026 StudySpace. All rights reserved.</p>
    </footer>

</body>
</html>