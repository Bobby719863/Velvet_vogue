<?php
@include 'db.php'; // Include database connection file

$errors = array();
$success = '';
$firstName = $lastName = $email = '';

if (isset($_POST['submit'])) {
    // Collect and sanitize input
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    // Validate input: Check if passwords match
    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match!";
    } else {
        // Check if email already exists
        $select = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $select);

        if (mysqli_num_rows($result) > 0) {
            $errors[] = 'User with this email already exists!';
        } else {
            // Hash the password before inserting into the database
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user into the database with hashed password
            $insert = "INSERT INTO users (first_name, last_name, email, password) 
                    VALUES ('$firstName', '$lastName', '$email', '$hashedPassword')";
            if (mysqli_query($conn, $insert)) {
                $success = "Registration successful!";
                // Optionally clear form fields after successful registration
                $firstName = $lastName = $email = '';
            } else {
                $errors[] = 'Registration failed. Error: ' . mysqli_error($conn);
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register page</title>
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
                            <h3>Join Our Community</h3>
                            <p>Become part of a community that celebrates style, sustainability, and empowerment</p>
                        </div>
                    </div>
                    <div class="carousel-slide" data-slide="1">
                        <img src="login assets/l2.png" alt="Fashion">
                        <div class="slide-content">
                            <h3>Exclusive Benefits</h3>
                            <p>Enjoy early access to collections, member-only events, and personalized styling advice</p>
                        </div>
                    </div>
                    <div class="carousel-slide" data-slide="2">
                        <img src="#" alt="Fashion">
                        <div class="slide-content">
                            <h3>Personal Style Journey</h3>
                            <p>Create your wishlist, track your orders, and discover pieces that reflect your unique style</p>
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

            <!-- Right Side - Register Form -->
            <div class="auth-form-side">
                <div class="auth-form-container">
                    <div class="auth-header">
                        <h1>Create Account</h1>
                        <p>Join Velvet Vogue for an exclusive shopping experience</p>
                    </div>

                    <form class="auth-form" id="registerForm" action="register.php" method="POST">
                        <?php if (!empty($errors)): ?>
                            <div class="form-errors">
                                <?php foreach ($errors as $msg): ?>
                                    <div class="error-msg"><?php echo htmlspecialchars($msg); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($success): ?>
                            <div class="form-success">
                                <?php echo $success; ?>
                            </div>
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name</label>
                                <input type="text" id="firstName" name="firstName" required placeholder="Enter your first name"
                                value="<?php echo htmlspecialchars($firstName); ?>">
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name</label>
                                <input type="text" id="lastName" name="lastName" required placeholder="Enter your last name"
                                value="<?php echo htmlspecialchars($lastName); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="registerEmail">Email Address</label>
                            <input type="email" id="registerEmail" name="email" required placeholder="Enter your email"
                            value="<?php echo htmlspecialchars($email); ?>">
                        </div>

                        <div class="form-group">
                            <label for="registerPassword">Password</label>
                            <div class="password-field">
                                <input type="password" id="registerPassword" name="password" required placeholder="Create a password">
                                <button type="button" class="password-toggle" onclick="togglePassword('registerPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <div class="password-field">
                                <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm your password">
                                <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" <?php if (isset($_POST['newsletter'])) echo "checked"; ?>>
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for style updates and exclusive offers
                            </label>
                        </div>

                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" required <?php if (isset($_POST['terms'])) echo "checked"; ?>>
                                <span class="checkmark"></span>
                                I agree to the <a href="#" class="auth-link">Terms of Service</a> and <a href="#" class="auth-link">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="auth-btn primary" name="submit">Create Account</button>

                        <div class="auth-divider">
                            <span>or</span>
                        </div>

                        <button type="button" class="auth-btn google">
                            <i class="fab fa-google"></i>
                            Sign up with Google
                        </button>

                        <div class="auth-footer">
                            <p>Already have an account? <a href="login.html" class="auth-link">Sign In</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>    

    <script src="login.js"></script>
    
    <?php if (!empty($errors)): ?>
        <script>
            window.onload = function() {
                showNotification("<?php echo htmlspecialchars(implode(', ', $errors)); ?>", true);
            };
        </script>
    <?php elseif ($success): ?>
        <script>
            window.onload = function() {
                showNotification("<?php echo $success; ?>", false);
            };
        </script>
    <?php endif; ?>
</body>
</html>