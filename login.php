<?php

require 'session_config.php';

require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Find the user
    $stmt = $pdo->prepare(
        'SELECT * FROM users WHERE username = ?'
    );

    $stmt->execute([trim($_POST['username'] ?? '')]);

    $user = $stmt->fetch();


    // Check the password
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        // Create a new session ID
        session_regenerate_id(true);

        // Remember the logged-in user
        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];


        header('Location: index.php');

        exit;

    }


    $error = 'Incorrect username or password.';

}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | StudySpace</title>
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
                <li><a href="register.php">Register</a></li>
            </ul>
        </nav>

    </header>


    <div class="page-layout">

        <main>

            <section class="content-section resources-section">

                <div class="section-heading">
                    <p class="small-heading">WELCOME BACK</p>
                    <h2>Login</h2>
                    <p>Enter your account details to continue.</p>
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


                    <button type="submit">Login</button>

                    <a href="register.php">Create an account</a>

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
