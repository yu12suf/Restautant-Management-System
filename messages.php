<?php
session_start();
require_once __DIR__ . '/config/database.php';

// Require login to access messaging
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=messages.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();
if (!$db) {
    die('Database connection failed.');
}

// Collect potential recipients from restaurants and users
$recipients = [];
$emailIndex = [];

// Restaurants as recipients
$rs = $db->query("SELECT name, email FROM restaurants WHERE email IS NOT NULL AND email != ''");
while ($row = $rs->fetch(PDO::FETCH_ASSOC)) {
    $email = trim($row['email']);
    if ($email) {
        $recipients[] = [
            'label' => $row['name'],
            'email' => $email,
            'type'  => 'restaurant'
        ];
        $emailIndex[strtolower($email)] = ['type' => 'restaurant', 'name' => $row['name']];
    }
}

// Users as recipients (exclude current user)
$uid = (int)$_SESSION['user_id'];
$us = $db->query("SELECT username, email, role, user_id FROM users WHERE email IS NOT NULL AND email != ''");
while ($row = $us->fetch(PDO::FETCH_ASSOC)) {
    if ((int)$row['user_id'] === $uid) { continue; }
    $email = trim($row['email']);
    if ($email) {
        $recipients[] = [
            'label' => $row['username'],
            'email' => $email,
            'type'  => 'user',
            'role'  => $row['role']
        ];
        $emailIndex[strtolower($email)] = ['type' => 'user', 'name' => $row['username'], 'role' => $row['role']];
    }
}

// Common subject templates
$subjectTemplates = [
    'restaurant' => [
        'Reservation Inquiry',
        'Menu Availability Question',
        'Feedback for {name}',
        'Special Request for {name}'
    ],
    'admin' => [
        'Account Support Request',
        'Issue with Booking',
        'Feature Suggestion',
    ],
    'staff' => [
        'Reservation Update',
        'Order or Menu Coordination',
        'Customer Feedback',
    ],
    'customer' => [
        'Hello {name}',
        'Question about Services',
        'Thank You',
    ],
    'generic' => [
        'Hello',
        'Quick Question',
        'Feedback',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Tourism Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="restaurants.php">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link" href="tourist.php">Tourist Portal</a></li>
                    <li class="nav-item"><a class="nav-link" href="booking.php">Book a Table</a></li>
                    <li class="nav-item"><a class="nav-link active" href="messages.php">Messages</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="messages/inbox.php">Inbox</a></li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_reservations.php">My Reservations</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Send a Message</h5>
                    </div>
                    <!-- Add right after opening <div class="card-body"> -->
                    <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>
                    
                    <!-- Remove the old stub alert if still present -->
                    <?php if(false): ?>
                    <div class="alert alert-info">Message sending is not implemented yet. Subject suggestions are active.</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <form id="messageForm">
                            <div class="mb-3">
                                <label for="recipient" class="form-label">Recipient name or email</label>
                                <input type="email" class="form-control" id="recipient" name="recipient" list="recipientList" placeholder="Start typing a name or email" required>
                                <datalist id="recipientList">
                                    <?php foreach ($recipients as $r): ?>
                                        <option value="<?php echo htmlspecialchars($r['email']); ?>" label="<?php echo htmlspecialchars($r['label']); ?>"></option>
                                    <?php endforeach; ?>
                                </datalist>
                                <div class="form-text">Suggestions include restaurants and platform users.</div>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" list="subjectList" placeholder="Subject will be suggested based on recipient" required>
                                <datalist id="subjectList"></datalist>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Write your message"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Tourism Management System</h5>
                    <p>Your one-stop solution for all tourism needs.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="restaurants.php" class="text-white">Restaurants</a></li>
                        <li><a href="booking.php" class="text-white">Book a Table</a></li>
                        <li><a href="messages.php" class="text-white">Messages</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Contact</h5>
                    <ul class="list-unstyled">
                        <li>Email: info@tourism.com</li>
                        <li>Phone: +1 234 567 8900</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2023 Tourism Management System. Group 3 - Restaurant Management.</p>
            </div>
        </div>
    </footer>

    <script>
        // Index of emails to types/roles from PHP
        const emailIndex = <?php echo json_encode($emailIndex); ?>;
        const templates = <?php echo json_encode($subjectTemplates); ?>;

        function setSubjectSuggestions(kind, name) {
            const list = document.getElementById('subjectList');
            list.innerHTML = '';
            const base = templates[kind] || templates.generic;
            base.forEach(t => {
                const text = t.replace('{name}', name || '');
                const opt = document.createElement('option');
                opt.value = text;
                list.appendChild(opt);
            });
            // Set placeholder suggestion (first item)
            const subject = document.getElementById('subject');
            subject.placeholder = base[0].replace('{name}', name || '');
        }

        document.getElementById('recipient').addEventListener('change', function() {
            const email = this.value.trim().toLowerCase();
            const info = emailIndex[email];
            if (!info) { setSubjectSuggestions('generic'); return; }
            if (info.type === 'restaurant') {
                setSubjectSuggestions('restaurant', info.name);
            } else if (info.type === 'user') {
                const role = (info.role || '').toLowerCase();
                if (role === 'admin' || role === 'manager') {
                    setSubjectSuggestions('admin', info.name);
                } else if (role === 'staff') {
                    setSubjectSuggestions('staff', info.name);
                } else {
                    setSubjectSuggestions('customer', info.name);
                }
            } else {
                setSubjectSuggestions('generic');
            }
        });

        // Initialize with generic suggestions
        setSubjectSuggestions('generic');

        // Helper to show Bootstrap toast
        const toastContainer = document.getElementById('toastContainer');
        function showToast(msg, success = true) {
            const id = 'toast' + Date.now();
            const html = `
                <div id="${id}" class="toast align-items-center text-white bg-${success ? 'success' : 'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">${msg}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>`;
            toastContainer.insertAdjacentHTML('beforeend', html);
            const toast = new bootstrap.Toast(document.getElementById(id));
            toast.show();
        }

        // Submit handler: send to backend API
        document.getElementById('messageForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true; btn.textContent = 'Sending...';
            try {
                const payload = {
                    recipient: document.getElementById('recipient').value.trim(),
                    subject: document.getElementById('subject').value.trim(),
                    message: document.getElementById('message').value.trim()
                };
                if (!payload.recipient || !payload.subject) {
                    showToast('Please fill recipient and subject.', false);
                    btn.disabled = false; btn.textContent = 'Send';
                    return;
                }
                const res = await fetch('api/messages/create.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json().catch(() => ({ message: 'Unknown response' }));
                if (res.ok) {
                    showToast('Message sent successfully.');
                    this.reset();
                    setSubjectSuggestions('generic');
                } else {
                    showToast(data.message || 'Failed to send message.', false);
                }
            } catch (err) {
                showToast('Network error while sending message.', false);
            } finally {
                btn.disabled = false; btn.textContent = 'Send';
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>