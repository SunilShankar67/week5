
<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {

        $error = 'Please fill in all fields.';

    } else {

        // Check if username already exists
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );

        $stmt->execute([$username]);

        if ($stmt->fetch()) {

            $error = 'That username is already taken.';

        } else {

            // Hash the password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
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
<html>
<head>
    <title>Register - StudySpace</title>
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
    <a href="login.php">Login</a>
</nav>

<main>

    <div class="content">

        <section>

            <h2>Create an Account</h2>

            <?php if ($error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form method="post">

                <input type="text" name="username" placeholder="Username">

                <br><br>

                <input type="password" name="password" placeholder="Password">

                <br><br>

                <button type="submit">Register</button>

            </form>

            <p>Already have an account? <a href="login.php">Login here</a></p>

            <p><a href="index.php">Back to Home</a></p>

        </section>

    </div>

</main>

</body>
</html>
