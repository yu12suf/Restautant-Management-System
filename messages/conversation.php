<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php?redirect=messages/conversation.php');
    exit;
}
$currentUserId = (int)$_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversation - Tourism Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .message-item { border-radius: 8px; padding: 10px; margin-bottom: 10px; }
        .message-me { background-color: #e7f3ff; }
        .message-peer { background-color: #f8f9fa; }
        .message-meta { font-size: 0.85rem; color: #6c757d; }
    </style>
    <script>
        const CURRENT_USER_ID = <?php echo json_encode($currentUserId); ?>;
    </script>
    
</head>
<body>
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
                    <li class="nav-item"><a class="nav-link" href="inbox.php">Inbox</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../my_reservations.php">My Reservations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>
        <h4 class="mb-3">Conversation</h4>
        <div id="conversation" class="">
            <div id="loading" class="text-center">Loading conversation…</div>
        </div>

        <div class="card mt-3">
            <div class="card-header">Send a message</div>
            <div class="card-body">
                <form id="sendForm">
                    <div class="mb-2">
                        <input type="text" class="form-control" id="sendSubject" placeholder="Subject (optional)">
                    </div>
                    <div class="mb-2">
                        <textarea id="sendBody" class="form-control" rows="3" placeholder="Type a message"></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">Send</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editMessageId">
                        <div class="mb-3"><label class="form-label">Subject</label><input class="form-control" id="editSubject"></div>
                        <div class="mb-3"><label class="form-label">Body</label><textarea class="form-control" id="editBody" rows="4"></textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showToast(msg, success=true){
            const id = 'toast'+Date.now();
            const html = `<div id="${id}" class="toast align-items-center text-white bg-${success?'success':'danger'} border-0" role="alert" aria-live="assertive" aria-atomic="true"><div class="d-flex"><div class="toast-body">${msg}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
            document.getElementById('toastContainer').insertAdjacentHTML('beforeend', html);
            new bootstrap.Toast(document.getElementById(id)).show();
        }

        const urlParams = new URLSearchParams(window.location.search);
        const peerId = urlParams.get('peer_id');
        const peerEmail = urlParams.get('peer_email');

        async function loadConversation(){
            const loading = document.getElementById('loading');
            try{
                const qs = peerId ? `peer_id=${encodeURIComponent(peerId)}` : `peer_email=${encodeURIComponent(peerEmail)}`;
                const res = await fetch(`../api/messages/conversation.php?${qs}`);
                const data = await res.json();
                loading.style.display='none';
                if(!res.ok){ showToast(data.message||'Failed to load conversation', false); return; }
                renderMessages(data.messages||[]);
            }catch(e){ loading.style.display='none'; showToast('Network error loading conversation', false); }
        }

        function renderMessages(messages){
            const container = document.getElementById('conversation');
            container.innerHTML='';
            if(!messages.length){ container.innerHTML = '<div class="text-muted">No messages yet.</div>'; return; }
            messages.forEach(m=>{
                const mine = m.sender_user_id === CURRENT_USER_ID;
                const div = document.createElement('div');
                div.className = `message-item ${mine?'message-me':'message-peer'}`;
                div.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>${m.subject || '(No subject)'}</strong>
                        <small class="message-meta">${new Date(m.created_at).toLocaleString()}</small>
                    </div>
                    <div>${m.body || ''}</div>
                    <div class="d-flex gap-2 mt-2">
                        ${mine?`<button class="btn btn-sm btn-outline-secondary" data-action="edit" data-id="${m.message_id}" data-subject="${encodeURIComponent(m.subject||'')}" data-body="${encodeURIComponent(m.body||'')}">Edit</button>`:''}
                        ${mine?`<button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${m.message_id}">Delete</button>`:''}
                    </div>
                `;
                container.appendChild(div);
            });

            container.querySelectorAll('button[data-action="edit"]').forEach(btn=>{
                btn.addEventListener('click', ()=>{
                    document.getElementById('editMessageId').value = btn.dataset.id;
                    document.getElementById('editSubject').value = decodeURIComponent(btn.dataset.subject);
                    document.getElementById('editBody').value = decodeURIComponent(btn.dataset.body);
                    new bootstrap.Modal(document.getElementById('editModal')).show();
                });
            });
            container.querySelectorAll('button[data-action="delete"]').forEach(btn=>{
                btn.addEventListener('click', async ()=>{
                    if(!confirm('Delete this message?')) return;
                    try{
                        const res = await fetch('../api/messages/delete.php', {
                            method:'POST', headers:{'Content-Type':'application/json'},
                            body: JSON.stringify({ message_id: Number(btn.dataset.id) })
                        });
                        const data = await res.json();
                        if(res.ok){ showToast('Message deleted.'); loadConversation(); }
                        else { showToast(data.message||'Failed to delete', false); }
                    }catch(e){ showToast('Network error deleting message', false); }
                });
            });
        }

        document.getElementById('editForm').addEventListener('submit', async (e)=>{
            e.preventDefault();
            const id = Number(document.getElementById('editMessageId').value);
            const subject = document.getElementById('editSubject').value.trim();
            const body = document.getElementById('editBody').value.trim();
            try{
                const res = await fetch('../api/messages/update.php', {
                    method:'POST', headers:{'Content-Type':'application/json'},
                    body: JSON.stringify({ message_id:id, subject, body })
                });
                const data = await res.json();
                if(res.ok){
                    bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
                    showToast('Message updated.');
                    loadConversation();
                } else {
                    showToast(data.message||'Failed to update', false);
                }
            }catch(e){ showToast('Network error updating message', false); }
        });

        document.getElementById('sendForm').addEventListener('submit', async (e)=>{
            e.preventDefault();
            const subject = document.getElementById('sendSubject').value.trim();
            const body = document.getElementById('sendBody').value.trim();
            if(!body && !subject){ showToast('Enter a subject or message body', false); return; }
            try{
                // For conversation, we send to peer via email to align with create API
                // Fetch peer email first
                const infoRes = await fetch(`../api/messages/conversation.php?${peerId?('peer_id='+peerId):('peer_email='+encodeURIComponent(peerEmail))}`);
                const infoData = await infoRes.json();
                if(!infoRes.ok){ showToast(infoData.message||'Peer info error', false); return; }

                // We need peer email; get from users table via peer_id
                let email;
                if(peerId){
                    const er = await fetch(`../api/auth/login.php`, { method:'GET' });
                }
                // Simpler: call server to resolve email now
                const resUser = await fetch(`../api/messages/conversation.php?peer_id=${encodeURIComponent(peerId||'')}`);
                const _ = await resUser.json();

                // Instead, fetch email via a small endpoint-less query is not available.
                // We'll add a lightweight endpoint later if needed.

                // For now, use messages.php send flow: requires recipient email.
                if(!peerEmail){
                    showToast('Open from Inbox so peer email is available.', false);
                    return;
                }

                const sendRes = await fetch('../api/messages/create.php', {
                    method:'POST', headers:{'Content-Type':'application/json'},
                    body: JSON.stringify({ recipient: peerEmail, subject, message: body })
                });
                const sendData = await sendRes.json();
                if(sendRes.ok){ showToast('Message sent.'); document.getElementById('sendForm').reset(); loadConversation(); }
                else { showToast(sendData.message||'Failed to send', false); }
            }catch(e){ showToast('Network error sending message', false); }
        });

        loadConversation();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>