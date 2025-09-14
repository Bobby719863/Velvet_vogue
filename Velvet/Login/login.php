<?php
session_start();
@include 'db.php'; // db.php naththam config.php use karanna

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['email']) || empty($_POST['password'])) {
        $error = "Please enter both email and password.";
    } else {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];

        $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            // PLAIN TEXT password check
            if (password_verify($password, $row['password'])) {
                if (isset($row['user_type']) && strtolower($row['user_type']) === 'admin') {
                    $_SESSION['admin_name'] = $row['first_name'];
                    header('Location: /Velvet/admin/dashboard.php');
                    exit;
                } else {
                    $_SESSION['user_name'] = $row['first_name'];
                    header('Location: /Velvet/index.php'); // or index.php
                    exit;
                }
            } else {
                $error = "Incorrect password!";
            }
        } else {
            $error = "No user found with that email!";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="main.css" />
    <link rel="stylesheet" href="login.css" />
</head>
<body>

    <div id="message-box" class="message-box">
        <p id="message-text"></p>
    </div>

    <!-- Authentication Section -->
    <section class="auth-section">
        <div class="auth-container">
            <!-- Left Side - Image Carousel -->
            <div class="auth-image-side">
                <div class="image-carousel">
                    <div class="carousel-slide active" data-slide="0">
                        <img src="login assets/l1.png" alt="Fashion">
                        <div class="slide-content">
                            <h3>Discover Your Style</h3>
                            <p>Explore our luxurious contemporary fashion collection designed for the modern woman</p>
                        </div>
                    </div>
                    <div class="carousel-slide" data-slide="1">
                        <img src="login assets/l2.png" alt="Fashion">
                        <div class="slide-content">
                            <h3>Spring Summer 2025</h3>
                            <p>Fresh designs and elegant silhouettes that celebrate femininity and confidence</p>
                        </div>
                    </div>
                    <div class="carousel-slide" data-slide="2">
                        <img src="login assets/l3.png" alt="Fashion">
                        <div class="slide-content">
                            <h3>Let's Act Together</h3>
                            <p>Join our commitment to sustainable fashion and responsible luxury</p>
                        </div>
                    </div>
                </div>
                
                <!-- Carousel Indicators -->
                <div class="carousel-indicators">
                    <button class="indicator active" data-slide="0"></button>
                    <button class="indicator" data-slide="1"></button>
                    <button class="indicator" data-slide="2"></button>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="auth-form-side">
                <div class="auth-form-container">
                    <div class="auth-header">
                        <h1>Welcome Back</h1>
                        <p>Sign in to your Velvet Vogue account</p>
                    </div>

                    <form class="auth-form" id="loginForm" action="login.php" method="POST">
                        <?php if ($error): ?>
                            <div class="form-errors">
                                <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
                            </div>
                        <?php endif; ?>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your email"
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="password-field">
                                <input type="password" id="password" name="password" required placeholder="Enter your password">
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>

                        <button type="submit" class="auth-btn primary">Sign In</button>

                        <div class="auth-divider">
                            <span>or</span>
                        </div>

                        <button type="button" class="auth-btn google">
                            <i class='fab fa-google'></i>
                            Sign in with Google
                        </button>

                        <div class="auth-footer">
                            <p>New to Velvet Vogue? <a href="register.php" class="auth-link">Create Account</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="login.js"></script>

    <!-- Show error popup -->
    <?php if (!empty($error)): ?>
        <script>
            window.onload = function() {
                showNotification("<?php echo htmlspecialchars($error); ?>", true);
            };
        </script>
    <?php endif; ?>

</body>
</html>