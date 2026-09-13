<?php
require '../config.php';
require '../auth.php';
require_admin();
/** @var mysqli $conn */

$userId = (int)($_GET['user_id'] ?? $_POST['user_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message'] ?? '');
    if ($userId > 0 && $message !== '') {
        $stmt = $conn->prepare('INSERT INTO chat_messages (user_id, sender_id, message) VALUES (?, ?, ?)');
        $adminId = current_user_id();
        $stmt->bind_param('iis', $userId, $adminId, $message);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: chat.php?user_id=' . $userId);
    exit;
}
$users = $conn->query('SELECT DISTINCT u.id, u.name, u.email FROM users u JOIN chat_messages m ON m.user_id = u.id ORDER BY u.name')->fetch_all(MYSQLI_ASSOC);
$messages = [];
$selectedUser = null;
if ($userId > 0) {
    $stmt = $conn->prepare('SELECT id, name, email FROM users WHERE id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $selectedUser = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $stmt = $conn->prepare('SELECT m.message, m.created_at, u.name, u.is_admin FROM chat_messages m JOIN users u ON u.id = m.sender_id WHERE m.user_id = ? ORDER BY m.created_at');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $messages = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}
$pageTitle = 'Support Chat';
require 'partials/header.php';
?>
<h1>Support Chat</h1><div class="chat-admin-layout"><aside class="chat-users"><h2>Conversations</h2><?php foreach ($users as $user): ?><a href="chat.php?user_id=<?= (int)$user['id'] ?>" class="<?= $userId === (int)$user['id'] ? 'active' : '' ?>"><?= htmlspecialchars($user['name']) ?><small><?= htmlspecialchars($user['email']) ?></small></a><?php endforeach; ?></aside><section class="chat-panel"><?php if (!$selectedUser): ?><p>Select a user conversation.</p><?php else: ?><h2><?= htmlspecialchars($selectedUser['name']) ?></h2><div class="chat-thread"><?php foreach ($messages as $message): ?><div class="chat-message <?= $message['is_admin'] ? 'chat-admin' : 'chat-user' ?>"><strong><?= htmlspecialchars($message['name']) ?></strong><small><?= htmlspecialchars($message['created_at']) ?></small><p><?= nl2br(htmlspecialchars($message['message'])) ?></p></div><?php endforeach; ?></div><form method="post" class="chat-compose"><input type="hidden" name="user_id" value="<?= $userId ?>"><textarea name="message" rows="3" maxlength="2000" required placeholder="Reply to this user..."></textarea><button type="submit">Send reply</button></form><?php endif; ?></section></div>
<?php if ($selectedUser): ?><script>setInterval(function () { location.reload(); }, 5000);</script><?php endif; ?>
<?php require 'partials/footer.php'; ?>
