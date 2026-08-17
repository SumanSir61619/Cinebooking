<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}

require '../database/db.php';
$error = 0;
$errorMessage = '';
$successMessage = '';

if (isset($_GET['registered'])) {
    $successMessage = 'Registration successful! Please login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // username OR email
    $password = $_POST['password'] ?? '';

    if (empty($identifier)) {
        $error = 1;
        $errorMessage = 'Username or Email is required.';
    } elseif (empty($password)) {
        $error = 1;
        $errorMessage = 'Password is required.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            
            $next = $_GET['next'] ?? '';
            if ($next) {
                header("Location: ../" . ltrim($next, '/'));
            } else {
                header("Location: ../index.php");
            }
            exit;
        } else {
            $error = 1;
            $errorMessage = 'Invalid username or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBooking | Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="login-box">

        <div class="logo">
            <h1>CineBooking</h1>
            <p>Book Movies Anytime, Anywhere</p>
        </div>
        
        <?php if ($successMessage): ?>
            <div class="alert" style="background: rgba(108, 191, 31, 0.15); border: 1px solid rgba(108, 191, 31, 0.4); color: #8fd946;"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert"><?php echo htmlspecialchars($errorMessage ?: 'Invalid login credentials.'); ?></div>
        <?php endif; ?>

        <form id="loginForm" action="" method="POST">

            <div class="input-group">
                <label for="identifier">Username or Email</label>
                <input type="text" id="identifier" name="identifier" placeholder="Enter your username or email" required>
                <span class="error-msg" id="identifierError"></span>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                <span class="error-msg" id="passwordError"></span>

                <div class="show-password">
                    <input type="checkbox" onclick="showPassword()">
                    <span>Show Password</span>
                </div>
            </div>

            <div class="options">

                <label>
                    <input type="checkbox">
                    Remember Me
                </label>

                <a href="/login/forgot_password.php">Forgot Password?</a>

            </div>

            <button type="submit">Login</button>

        </form>


        <div class="demo-credentials">
            <p><strong>Testing credentials</strong></p>
            <p>Username: <code>demo</code> (or Email: <code>demo@cinebooking.com</code>)</p>
            <p>Password: <code>demo123</code></p>
        </div>


        <div class="signup">
            Don't have an account?
            <a href="../signup/signup.php">Sign Up</a>
        </div>

    </div>

    <script src="script.js"></script>

</body>

</html>