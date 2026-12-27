<?php

require 'auth_check.php';

require __DIR__ . '/connect.php';

// Get the course ID from the URL
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {

    header('Location: index.php');
    exit;

}


// Find the selected course
$stmt = $pdo->prepare(
    'SELECT * FROM Courses WHERE CourseID = ?'
);

$stmt->execute([$id]);

$record = $stmt->fetch();

if (!$record) {

    exit('Course not found.');

}


// Put the existing information into the form
$courseName = $record['CourseName'];
$description = $record['Description'];
$imageAlt = $record['ImageAlt'];
$level = $record['Level'];
$lengthWeeks = $record['LengthWeeks'];

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courseName = trim($_POST['courseName'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $imageAlt = trim($_POST['imageAlt'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $lengthWeeks = trim($_POST['lengthWeeks'] ?? '');

    // Check the course name
    if ($courseName === '' || mb_strlen($courseName) > 100) {

        $errors[] = 'Course name is required and must be no more than 100 characters.';

    }

    // Check the description
    if (mb_strlen($description) > 65535) {

        $errors[] = 'The description is too long.';

    }

    // Check the image alternative text
    if (mb_strlen($imageAlt) > 255) {

        $errors[] = 'Image alternative text must be no more than 255 characters.';

    }

    // Check the course level
    if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'])) {

        $errors[] = 'Please select a valid course level.';

    }

    // Check the course duration
    $lengthWeeks = filter_var($lengthWeeks, FILTER_VALIDATE_INT);

    if ($lengthWeeks === false || $lengthWeeks < 1) {

        $errors[] = 'Enter a valid course duration of at least 1 week.';

    }


    // Check the uploaded image
    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $errors[] = 'The upload failed. Please try again.';

        } elseif ($file['size'] > $maxSize) {

            $errors[] = 'File is too large. The maximum size is 2 MB.';

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {

                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';

                $mime = null;

            }

        }

    }


    // Move the new image into the uploads folder
    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {

            $errors[] = 'The image could not be saved.';

            $imageFile = null;
            $imagePath = null;

        }

    }


    // Update the course
    if (!$errors) {

        try {

            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET CourseName = :courseName,
                     Description = :description,
                     Image = COALESCE(:image, Image),
                     ImageAlt = :imageAlt,
                     Level = :level,
                     LengthWeeks = :lengthWeeks
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'courseName' => $courseName,
                'description' => $description,
                'image' => $imageFile,
                'imageAlt' => $imageAlt,
                'level' => $level,
                'lengthWeeks' => $lengthWeeks,
                'id' => $id
            ]);


            // Remove the previous uploaded image after a successful update
            if ($imageFile !== null && !empty($record['Image'])) {

                if (!filter_var($record['Image'], FILTER_VALIDATE_URL)) {

                    $oldPath = __DIR__ . '/uploads/' . basename($record['Image']);

                    if (is_file($oldPath)) {

                        unlink($oldPath);

                    }

                }

            }


            header('Location: index.php');
            exit;

        } catch (PDOException $e) {

            // Remove the new image if the database update fails
            if ($imagePath !== null && is_file($imagePath)) {

                unlink($imagePath);

            }

            error_log($e->getMessage());

            $errors[] = 'The course could not be updated. Please try again.';

        }

    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | StudySpace</title>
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
                    <h2>Edit Course</h2>
                    <p>Update the information for this course.</p>
                </div>


                <?php if ($errors) { ?>

                    <ul>

                        <?php foreach ($errors as $error) { ?>

                            <li><?php echo htmlspecialchars($error); ?></li>

                        <?php } ?>

                    </ul>

                <?php } ?>


                <form method="post" enctype="multipart/form-data">

                    <p>
                        <label for="courseName">Course Name</label><br>

                        <input
                            type="text"
                            id="courseName"
                            name="courseName"
                            value="<?php echo htmlspecialchars($courseName); ?>"
                            required>
                    </p>


                    <p>
                        <label for="description">Description</label><br>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"><?php echo htmlspecialchars($description); ?></textarea>
                    </p>


                    <p>
                        <label for="imageAlt">Image Alternative Text</label><br>

                        <input
                            type="text"
                            id="imageAlt"
                            name="imageAlt"
                            value="<?php echo htmlspecialchars($imageAlt); ?>">
                    </p>


                    <p>
                        <label for="level">Course Level</label><br>

                        <select id="level" name="level">

                            <option value="Beginner"
                                <?php if ($level === 'Beginner') { echo 'selected'; } ?>>
                                Beginner
                            </option>

                            <option value="Intermediate"
                                <?php if ($level === 'Intermediate') { echo 'selected'; } ?>>
                                Intermediate
                            </option>

                            <option value="Advanced"
                                <?php if ($level === 'Advanced') { echo 'selected'; } ?>>
                                Advanced
                            </option>

                        </select>
                    </p>


                    <p>
                        <label for="lengthWeeks">Course Duration in Weeks</label><br>

                        <input
                            type="number"
                            id="lengthWeeks"
                            name="lengthWeeks"
                            min="1"
                            value="<?php echo htmlspecialchars((string) $lengthWeeks); ?>"
                            required>
                    </p>


                    <p>
                        <label for="file">Replace Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>

                        <input
                            type="file"
                            id="file"
                            name="file"
                            accept="image/jpeg,image/png,image/webp">
                    </p>


                    <button type="submit">Save Changes</button>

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