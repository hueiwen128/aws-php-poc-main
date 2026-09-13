<?php
require 'config.php';
require 'auth.php';
require 'helpers.php';
require_login();
/** @var mysqli $conn */
header('Content-Type: application/json; charset=utf-8');

function api_response($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? 'bookings';
$uid = current_user_id();

if ($resource === 'bookings' && $method === 'GET') {
    $stmt = $conn->prepare('SELECT b.id, r.room_name, b.booking_date, b.time_slot, b.purpose, b.status FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.user_id = ? ORDER BY b.booking_date, b.time_slot');
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    api_response(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
}

if ($resource === 'bookings' && $method === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $roomId = (int)($payload['room_id'] ?? 0);
    $date = trim($payload['booking_date'] ?? '');
    $slot = trim($payload['time_slot'] ?? '');
    $purpose = trim($payload['purpose'] ?? '');
    if (!$roomId || !$date || !$slot || !$purpose || $date < date('Y-m-d') || is_slot_in_past($date, $slot)) {
        api_response(['error' => 'Invalid booking data.'], 422);
    }
    $stmt = $conn->prepare("SELECT COUNT(*) AS total FROM bookings WHERE user_id = ? AND booking_date = ? AND status IN ('pending', 'confirmed')");
    $stmt->bind_param('is', $uid, $date);
    $stmt->execute();
    if ((int)$stmt->get_result()->fetch_assoc()['total'] >= daily_booking_limit()) {
        api_response(['error' => 'Daily booking limit reached.'], 409);
    }
    $stmt->close();
    $stmt = $conn->prepare('INSERT INTO bookings (user_id, room_id, booking_date, time_slot, purpose) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('iisss', $uid, $roomId, $date, $slot, $purpose);
    if (!$stmt->execute()) {
        api_response(['error' => 'Slot unavailable or booking failed.'], 409);
    }
    api_response(['id' => $stmt->insert_id, 'status' => 'pending'], 201);
}

if ($resource === 'chat' && $method === 'GET') {
    $stmt = $conn->prepare('SELECT m.id, m.message, m.created_at, u.name, u.is_admin FROM chat_messages m JOIN users u ON u.id = m.sender_id WHERE m.user_id = ? ORDER BY m.created_at');
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    api_response(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
}

if ($resource === 'chat' && $method === 'POST') {
    $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $message = trim($payload['message'] ?? '');
    if ($message === '') api_response(['error' => 'Message is required.'], 422);
    $stmt = $conn->prepare('INSERT INTO chat_messages (user_id, sender_id, message) VALUES (?, ?, ?)');
    $stmt->bind_param('iis', $uid, $uid, $message);
    $stmt->execute();
    api_response(['id' => $stmt->insert_id], 201);
}

api_response(['error' => 'Unknown API resource or method.'], 404);