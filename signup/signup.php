<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

require '../database/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name && $username && $email && $password) {
        if (strlen($name) < 2) {
            $error = "Full Name must be at least 2 characters.";
        } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $name)) {
            $error = "Full Name can only contain letters, spaces, hyphens, and apostrophes.";
        } elseif (strlen($username) < 3 || strlen($username) > 20) {
            $error = "Username must be between 3 and 20 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            $error = "Username can only contain letters, numbers, underscores, and hyphens.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 8) {
            $error = "Password must be at least 8 characters.";
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $error = "Password must contain at least one uppercase letter.";
        } elseif (!preg_match('/[a-z]/', $password)) {
            $error = "Password must contain at least one lowercase letter.";
        } elseif (!preg_match('/[0-9]/', $password)) {
            $error = "Password must contain at least one number.";
        } elseif (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $error = "Password must contain at least one special character.";
        } else {
            $stmt = $pdo->prepare("SELECT user_id, email, username FROM users WHERE email = ? OR username = ?");
            $stmt->execute([$email, $username]);
            $existing = $stmt->fetch();

            if ($existing && $existing['email'] === $email) {
                $error = "Email already registered.";
            } elseif ($existing && $existing['username'] === $username) {
                $error = "Username already taken.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, username, email, password_hash, role) VALUES (?, ?, ?, ?, 'customer')");
                $stmt->execute([$name, $username, $email, $hashedPassword]);
                header("Location: ../login/login.php?registered=1");
                exit;
            }
        }
    } else {
        $error = "All fields are required.";
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBooking | Sign Up</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="signup.css">
</head>
<body>

<div class="signup-box">

    <div class="logo">
        <h1>CineBooking</h1>
        <p>Create Your Account</p>
    </div>
    
    <?php if ($error): ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form id="signupForm" action="" method="POST">

        <div class="input-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            <span class="error-msg" id="nameError"></span>
        </div>

        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Choose a username" required>
            <span class="error-msg" id="usernameError"></span>
        </div>

        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
            <span class="error-msg" id="emailError"></span>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Create password" required>
            <span class="error-msg" id="passwordError"></span>
        </div>

        <div class="input-group">
            <label for="confirmPassword">Confirm Password</label>
            <input type="password" id="confirmPassword" placeholder="Confirm password" required>
            <span class="error-msg" id="confirmPasswordError"></span>
        </div>

        <div class="show-password">
            <input type="checkbox" onclick="togglePassword()">
            <span>Show Password</span>
        </div>

        <button type="submit">Sign Up</button>

    </form>

    <div class="login-link">
        <p>Already have an account?
            <a href="../login/login.php">Login</a>
        </p>
    </div>

</div>

<script src="signup.js"></script>

</body>
</html>