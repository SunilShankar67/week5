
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

    // Check password
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        // Regenerate session ID
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;

    } else {

        $error = 'Incorrect username or password.';
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - StudySpace</title>
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header>
    <h1>StudySpace.</h1>
    <p>Your little corner of learning</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="register.php">Register</a>
</nav>

<main>

    <div class="content">

        <section>

            <h2>Login to StudySpace</h2>

            <?php if ($error): ?>
                <p class="errors">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form method="post">

                <label for="username">Username</label>

                <input type="text" id="username" name="username"
                       placeholder="Enter username">

                <br><br>

                <label for="password">Password</label>

                <input type="password" id="password" name="password"
                       placeholder="Enter password">

                <br><br>

                <button type="submit">Login</button>

            </form>

            <p>Don't have an account? 
                <a href="register.php">Register here</a>
            </p>

            <p><a href="index.php">Back to Home</a></p>

        </section>

    </div>

</main>

</body>
</html>
