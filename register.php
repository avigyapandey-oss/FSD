
<?php

require 'session_config.php';

require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');

    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } elseif (mb_strlen($username) > 50) {

        $error = 'Username must be no more than 50 characters.';

    } else {

        // Check whether the username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Create a secure password hash
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Save the new user
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );

            $stmt->execute([$username, $hash]);

            header('Location: login.php');

            exit;

        }

    }

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | StudySpace</title>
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
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>

    </header>


    <div class="page-layout">

        <main>

            <section class="content-section resources-section">

                <div class="section-heading">
                    <p class="small-heading">JOIN STUDYSPACE</p>
                    <h2>Create an Account</h2>
                    <p>Register to manage your courses.</p>
                </div>


                <?php if ($error !== '') { ?>

                    <p><?php echo htmlspecialchars($error); ?></p>

                <?php } ?>


                <form method="post">

                    <p>
                        <label for="username">Username</label><br>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            maxlength="50"
                            required>
                    </p>

                    <p>
                        <label for="password">Password</label><br>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required>
                    </p>

                    <button type="submit">Register</button>

                    <a href="login.php">Already have an account? Login</a>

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
