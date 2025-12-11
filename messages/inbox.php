<?php
session_start();
// Use the correct path to the shared DB config from the project root
require_once __DIR__ . '/../config/database.php';

// Require login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?redirect=messages/inbox.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();
if (!$db) {
    die('Database connection failed.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Tourism Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="../restaurants.php">Restaurants</a></li>
                    <li class="nav-item"><a class="nav-link" href="../booking.php">Book a Table</a></li>
                    <li class="nav-item"><a class="nav-link" href="../messages.php">Send Message</a></li>
                    <li class="nav-item"><a class="nav-link active" href="inbox.php">Inbox</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../my_reservations.php">My Reservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Inbox</h5>
                        <button id="refreshBtn" class="btn btn-sm btn-light">Refresh</button>
                    </div>
                    <div class="card-body">
                        <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>
                        <div id="loading" class="text-center">Loading messages…</div>
                        <div id="messagesList" class="list-group"></div>
                        <div id="noMessages" class="text-muted text-center py-4" style="display:none;">No messages yet.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reply Modal -->
    <div class="modal fade" id="replyModal" tabindex="-1" aria-labelledby="replyModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="replyForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="replyModalLabel">Reply</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="replyMessageId">
                        <div class="mb-3">
                            <label for="replyBody" class="form-label">Your reply</label>
                            <textarea class="form-control" id="replyBody" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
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

        async function loadMessages() {
            const list = document.getElementById('messagesList');
            const loading = document.getElementById('loading');
            const noMsg = document.getElementById('noMessages');
            loading.style.display = 'block';
            list.innerHTML = '';
            noMsg.style.display = 'none';
            try {
                const res = await fetch('../api/messages/read.php');
                const data = await res.json();
                loading.style.display = 'none';
                if (data.messages && data.messages.length) {
                    data.messages.forEach(m => {
                        const date = new Date(m.created_at).toLocaleString();
                        const item = document.createElement('div');
                        item.className = 'list-group-item';
                        item.innerHTML = `
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">${m.subject}</h6>
                                <small class="text-muted">${date}</small>
                            </div>
                            <p class="mb-1">${m.body}</p>
                            <small class="text-muted">From: ${m.sender_name} &lt;${m.sender_email}&gt;</small>
                            <div class="mt-2 d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary replyBtn" data-id="${m.message_id}">Reply</button>
                                <a class="btn btn-sm btn-outline-secondary" href="conversation.php?peer_id=${m.sender_user_id}&peer_email=${encodeURIComponent(m.sender_email)}">View Conversation</a>
                            </div>`;
                        list.appendChild(item);
                    });
                    attachReplyHandlers();
                } else {
                    noMsg.style.display = 'block';
                }
            } catch (e) {
                loading.style.display = 'none';
                showToast('Failed to load messages.', false);
            }
        }

        function attachReplyHandlers() {
            document.querySelectorAll('.replyBtn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('replyMessageId').value = btn.dataset.id;
                    document.getElementById('replyBody').value = '';
                    new bootstrap.Modal(document.getElementById('replyModal')).show();
                });
            });
        }

        document.getElementById('replyForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('replyMessageId').value;
            const body = document.getElementById('replyBody').value.trim();
            if (!body) return;
            try {
                const res = await fetch('../api/messages/reply.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message_id: id, body })
                });
                const data = await res.json();
                if (res.ok) {
                    bootstrap.Modal.getInstance(document.getElementById('replyModal')).hide();
                    showToast('Reply sent.');
                    loadMessages();
                } else {
                    showToast(data.message || 'Error sending reply.', false);
                }
            } catch (e) {
                showToast('Network error.', false);
            }
        });

        document.getElementById('refreshBtn').addEventListener('click', loadMessages);

        // Initial load
        loadMessages();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>