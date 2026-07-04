<?php
// events/delete.php
// US-12: As a user, I want to delete an event so I can remove ones I no longer need

require_once __DIR__ . '/../includes/auth_check.php'; // must run before any output
require_once __DIR__ . '/../config/db.php';

$userId = $_SESSION['user_id'];

// Only accept deletes via POST (never via a plain GET link)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

$eventId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$eventId) {
    header('Location: list.php?error=invalid_id');
    exit;
}

try {
    // Ownership check baked into the query: user_id = ? ensures
    // nobody can delete another user's event by guessing an id.
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ? AND user_id = ?');
    $stmt->execute([$eventId, $userId]);

    if ($stmt->rowCount() > 0) {
        header('Location: list.php?deleted=1');
    } else {
        // Either it didn't exist, or it belonged to someone else
        header('Location: list.php?notfound=1');
    }
    exit;
} catch (PDOException $e) {
    error_log('Event delete error: ' . $e->getMessage());
    header('Location: list.php?error=delete_failed');
    exit;
}