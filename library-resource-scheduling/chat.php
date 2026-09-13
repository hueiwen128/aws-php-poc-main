<?php
require 'config.php';
require 'auth.php';
require_login();
/** @var mysqli $conn */

$uid = current_user_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    if ($message !== '') {
        $stmt = $conn->prepare('INSERT INTO chat_messages (user_id, sender_id, message) VALUES (?, ?, ?)');
        $stmt->bind_param('iis', $uid, $uid, $message);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: chat.php');
    exit;
}
$stmt = $conn->prepare('SELECT m.message, m.created_at, u.name, u.is_admin FROM chat_messages m JOIN users u ON u.id = m.sender_id WHERE m.user_id = ? ORDER BY m.created_at');
$stmt->bind_param('i', $uid);
$stmt->execute();
$messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$pageTitle = 'Support Chat';
require 'partials/header.php';
?>
<div class="chat-panel"><h1>Support Chat</h1><p class="page-intro">Ask a question and an administrator will reply in this thread.</p>
<div class="chat-thread"><?php if (!$messages): ?><p class="empty-state">No messages yet. Start the conversation below.</p><?php endif; ?><?php foreach ($messages as $message): ?><div class="chat-message <?= $message['is_admin'] ? 'chat-admin' : 'chat-user' ?>"><strong><?= htmlspecialchars($message['name']) ?></strong><small><?= htmlspecialchars($message['created_at']) ?></small><p><?= nl2br(htmlspecialchars($message['message'])) ?></p></div><?php endforeach; ?></div>
<form method="post" class="chat-compose"><textarea name="message" rows="3" maxlength="2000" required placeholder="Type your support question..."></textarea><button type="submit">Send message</button></form></div>
<script>setInterval(function () { fetch('api.php?resource=chat').then(function (response) { return response.json(); }).then(function (data) { if (data.data && data.data.length > <?= count($messages) ?>) location.reload(); }); }, 5000);</script>
<?php require 'partials/footer.php'; ?>
