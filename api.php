<?php
require_once 'config.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$db = getDB();

// Submit a message
if ($method === 'POST' && $action === 'submit') {
    $data = json_decode(file_get_contents('php://input'), true);
    $name    = trim($db->real_escape_string($data['name'] ?? ''));
    $email   = trim($db->real_escape_string($data['email'] ?? ''));
    $subject = trim($db->real_escape_string($data['subject'] ?? ''));
    $message = trim($db->real_escape_string($data['message'] ?? ''));

    if (!$name || !$email || !$subject || !$message) {
        echo json_encode(['error' => 'All fields are required.']); exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'Please enter a valid email address.']); exit;
    }

    $db->query("INSERT INTO messages (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')");
    echo json_encode(['success' => true]);
}

// Get all messages (admin)
elseif ($method === 'GET' && $action === 'list') {
    $filter = $_GET['filter'] ?? 'all';
    $where = $filter === 'unread' ? 'WHERE is_read = 0' : ($filter === 'read' ? 'WHERE is_read = 1' : '');
    $res = $db->query("SELECT * FROM messages $where ORDER BY created_at DESC");
    $rows = [];
    while ($row = $res->fetch_assoc()) $rows[] = $row;
    $unread = $db->query("SELECT COUNT(*) as c FROM messages WHERE is_read = 0")->fetch_assoc()['c'];
    echo json_encode(['messages' => $rows, 'unread' => (int)$unread]);
}

// Mark as read
elseif ($method === 'PUT' && $action === 'read') {
    $id = intval($_GET['id'] ?? 0);
    $db->query("UPDATE messages SET is_read = 1 WHERE id = $id");
    echo json_encode(['success' => true]);
}

// Delete message
elseif ($method === 'DELETE' && $action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    $db->query("DELETE FROM messages WHERE id = $id");
    echo json_encode(['success' => true]);
}

$db->close();
?>
