<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';

$message = '';
$error = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    $error = "Invalid password reset token.";
} else {
    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT * FROM password_resets WHERE token = ? AND expires > ?");
    $stmt->execute([$token, time()]);
    $reset_request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reset_request) {
        $error = "Invalid or expired password reset token.";
    } else {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'];
            $password_confirm = $_POST['password_confirm'];

            if ($password !== $password_confirm) {
                $error = "Passwords do not match.";
            } else {
                $user = new User($db);
                $user->email = $reset_request['email'];
                $user->password = $password;

                if ($user->updatePassword()) {
                    $stmt = $db->prepare("DELETE FROM password_resets WHERE token = ?");
                    $stmt->execute([$token]);
                    $message = "Your password has been reset successfully. You can now <a href='login.php'>login</a>.";
                } else {
                    $error = "Failed to reset password. Please try again.";
                }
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
    <title>Reset Password - Restaurant Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .reset-password-container {
            max-width: 450px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .back-to-home {
            text-align: center;
            margin-bottom: 20px;
        }
        @media (max-width: 576px) {
            .reset-password-container {
                margin: 20px auto;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="reset-password-container">
            <!-- Back to Home Link -->
            <div class="back-to-home">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
            </div>

            <h2 class="text-center mb-4">Reset Password</h2>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $message; ?>
                </div>
                <div class="text-center">
                    <a href="login.php" class="btn btn-primary">Go to Login</a>
                </div>
            <?php else: ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?php echo $error; ?>
                    </div>
                    <?php if ($token && strpos($error, 'token') !== false): ?>
                        <div class="text-center mt-3">
                            <a href="forgot_password.php" class="btn btn-outline-primary">Request New Reset Link</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <form method="POST">
                        <div class="form-group mb-3">
                            <label for="password">
                                <i class="fas fa-lock me-1"></i>New Password
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   required
                                   minlength="6"
                                   placeholder="Enter your new password (min 6 characters)">
                            <div class="form-text">Password must be at least 6 characters long.</div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password_confirm">
                                <i class="fas fa-lock me-1"></i>Confirm New Password
                            </label>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirm"
                                   name="password_confirm"
                                   required
                                   minlength="6"
                                   placeholder="Confirm your new password">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Reset Password
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Password confirmation validation
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const passwordConfirm = document.getElementById('password_confirm');
            const form = document.querySelector('form');

            if (form) {
                form.addEventListener('submit', function(e) {
                    if (password.value !== passwordConfirm.value) {
                        e.preventDefault();
                        passwordConfirm.setCustomValidity('Passwords do not match');
                        passwordConfirm.reportValidity();
                    } else {
                        passwordConfirm.setCustomValidity('');
                    }
                });

                // Clear validation on input
                passwordConfirm.addEventListener('input', function() {
                    this.setCustomValidity('');
                });
            }
        });
    </script>
</body>
</html>