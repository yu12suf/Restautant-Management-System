<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();

    // Ensure password_resets table exists
    try {
        $checkTable = $db->query("SHOW TABLES LIKE 'password_resets'");
        if ($checkTable->rowCount() === 0) {
            $createTable = "CREATE TABLE `password_resets` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `email` varchar(255) NOT NULL,
                `token` varchar(255) NOT NULL,
                `expires` bigint(20) NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            $db->exec($createTable);
        }
    } catch (Exception $e) {
        $error = "Database setup issue. Please contact administrator.";
    }

    if (empty($error)) {
        $user = new User($db);
        $user->email = $_POST['email'];

        if ($user->emailExists()) {
            $token = bin2hex(random_bytes(50));
            $expires = time() + 3600; // 1 hour

            $stmt = $db->prepare("INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?)");
            $stmt->execute([$user->email, $token, $expires]);

            // Generate multiple URL options to test
            $current_dir = dirname($_SERVER['SCRIPT_NAME']);
            if ($current_dir === '.' || $current_dir === '') {
                $current_dir = '/';
            }
            if (!str_ends_with($current_dir, '/')) {
                $current_dir .= '/';
            }

            // Option 1: Simple relative path
            $reset_link1 = "reset_password.php?token=$token";

            // Option 2: With current directory
            $reset_link2 = $current_dir . "reset_password.php?token=$token";

            // Option 3: Absolute with current host
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $reset_link3 = $protocol . '://' . $host . $current_dir . "reset_password.php?token=$token";

            $short_link = "reset_password.php?token=$token";

            $message = "<strong>Password reset link (for demonstration purposes):</strong><br><br>";

            // Method 1: Direct link button
            $message .= "<div class='reset-link-container'>";
            $message .= "<div class='mb-2'><strong>Method 1: Click the button below</strong></div>";
            $message .= "<a href='$reset_link1' class='btn btn-primary'>";
            $message .= "<i class='fas fa-key me-1'></i>Reset Password";
            $message .= "</a>";
            $message .= "</div>";

            // Method 2: Copyable link (short version)
            $message .= "<div class='direct-link'>";
            $message .= "<div class='mb-2'><strong>Method 2: Copy this short link</strong></div>";
            $message .= "<div class='url-container'>";
            $message .= "<div class='url-text'>$short_link</div>";
            $message .= "<button type='button' class='btn btn-sm btn-outline-primary copy-button' onclick='copyText(\"$short_link\")'>";
            $message .= "<i class='fas fa-copy me-1'></i>Copy";
            $message .= "</button>";
            $message .= "</div>";
            $message .= "<div class='small text-muted'>If button doesn't work, copy this link and paste in browser</div>";
            $message .= "</div>";

            // Method 3: Full URL (for debugging) - collapsible
            $message .= "<div class='full-url'>";
            $message .= "<div class='mb-2'><strong>Method 3: Full URL (click to show)</strong></div>";
            $message .= "<button type='button' id='toggleUrlBtn' class='btn btn-sm btn-warning'>";
            $message .= "<i class='fas fa-eye me-1'></i>Show Full URL";
            $message .= "</button>";
            $message .= "<div id='fullUrlContainer' style='display: none; margin-top: 10px;'>";
            $message .= "<div class='full-url-text'>$reset_link3</div>";
            $message .= "<button type='button' class='btn btn-sm btn-outline-warning copy-button' onclick='copyText(\"$reset_link3\")'>";
            $message .= "<i class='fas fa-copy me-1'></i>Copy Full URL";
            $message .= "</button>";
            $message .= "</div>";
            $message .= "</div>";

            $message .= "<div class='text-muted small mt-2'>In a real application, this link would be sent to your email.</div>";

        } else {
            $error = "No user found with that email address.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Restaurant Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .forgot-password-container {
            max-width: 600px;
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
        .reset-link-container {
            background-color: #e8f5e8;
            border: 1px solid #4caf50;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }
        .direct-link {
            background-color: #e3f2fd;
            border: 1px solid #2196f3;
            border-radius: 6px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }
        .url-container {
            background-color: #fff;
            border: 2px dashed #ccc;
            border-radius: 6px;
            padding: 12px;
            margin: 10px 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
            hyphens: auto;
            max-width: 100%;
        }
        .url-text {
            font-family: 'Courier New', monospace;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            word-break: break-all;
            text-align: left;
        }
        .copy-button {
            margin-top: 8px;
            font-size: 12px;
            padding: 4px 8px;
        }
        .full-url {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 12px;
            margin: 15px 0;
            text-align: center;
        }
        .full-url-text {
            font-family: 'Courier New', monospace;
            font-size: 10px;
            line-height: 1.3;
            word-break: break-all;
            max-height: 60px;
            overflow-y: auto;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        @media (max-width: 576px) {
            .forgot-password-container {
                margin: 20px auto;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="forgot-password-container">
            <!-- Back to Home Link -->
            <div class="back-to-home">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
            </div>

            <h2 class="text-center mb-4">Forgot Password</h2>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group mb-3">
                    <label for="email">Enter your email address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Password Reset Link</button>
            </form>
        </div>
    </div>

    <script>
        // Copy text to clipboard
        function copyText(text) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() {
                    showCopyFeedback();
                }).catch(function() {
                    fallbackCopyTextToClipboard(text);
                });
            } else {
                fallbackCopyTextToClipboard(text);
            }
        }

        // Fallback copy method for older browsers
        function fallbackCopyTextToClipboard(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();

            try {
                document.execCommand('copy');
                showCopyFeedback();
            } catch (err) {
                console.error('Fallback copy failed: ', err);
                alert('Copy failed. Please manually copy the text.');
            }

            document.body.removeChild(textArea);
        }

        // Show copy feedback
        function showCopyFeedback() {
            // Create temporary feedback message
            const feedback = document.createElement('div');
            feedback.className = 'alert alert-success position-fixed';
            feedback.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 200px;';
            feedback.innerHTML = '<i class="fas fa-check me-2"></i>Copied to clipboard!';
            document.body.appendChild(feedback);

            // Remove after 3 seconds
            setTimeout(() => {
                if (feedback.parentNode) {
                    feedback.parentNode.removeChild(feedback);
                }
            }, 3000);
        }

        // Initialize toggle function when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('toggleUrlBtn');
            const fullUrlContainer = document.getElementById('fullUrlContainer');

            if (toggleBtn && fullUrlContainer) {
                toggleBtn.addEventListener('click', function() {
                    if (fullUrlContainer.style.display === 'none') {
                        fullUrlContainer.style.display = 'block';
                        toggleBtn.innerHTML = '<i class="fas fa-eye-slash me-1"></i>Hide Full URL';
                        toggleBtn.classList.remove('btn-warning');
                        toggleBtn.classList.add('btn-outline-warning');
                    } else {
                        fullUrlContainer.style.display = 'none';
                        toggleBtn.innerHTML = '<i class="fas fa-eye me-1"></i>Show Full URL';
                        toggleBtn.classList.remove('btn-outline-warning');
                        toggleBtn.classList.add('btn-warning');
                    }
                });
            }
        });
    </script>
</body>
</html>