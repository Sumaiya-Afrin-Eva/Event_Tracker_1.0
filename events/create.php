<?php
// events/create.php
// US-8: As a user, I want to create a new event so I can track it

require_once __DIR__ . '/../includes/auth_check.php'; // must run before any output
require_once __DIR__ . '/../config/db.php';

$userId = $_SESSION['user_id'];

$errors = [];
$title = '';
$eventDate = '';
$location = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validation
    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (strlen($title) > 150) {
        $errors[] = 'Title must be 150 characters or fewer.';
    }

    if ($eventDate === '') {
        $errors[] = 'Event date is required.';
    } else {
        $dateObj = DateTime::createFromFormat('Y-m-d', $eventDate);
        if (!$dateObj || $dateObj->format('Y-m-d') !== $eventDate) {
            $errors[] = 'Event date must be a valid date (YYYY-MM-DD).';
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO events (user_id, title, event_date, location, description, created_at)
                 VALUES (?, ?, ?, ?, ?, NOW())'
            );
            $stmt->execute([$userId, $title, $eventDate, $location ?: null, $description ?: null]);

            header('Location: list.php?created=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Could not save the event. Please try again later.';
            error_log('Event create error: ' . $e->getMessage());
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1>New Event</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="create.php" id="event-form" novalidate>
    <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" maxlength="150"
               value="<?php echo htmlspecialchars($title); ?>" required autofocus>
    </div>

    <div class="form-group">
        <label for="event_date">Date *</label>
        <input type="date" id="event_date" name="event_date"
               value="<?php echo htmlspecialchars($eventDate); ?>" required>
    </div>

    <div class="form-group">
        <label for="location">Location</label>
        <input type="text" id="location" name="location" maxlength="150"
               value="<?php echo htmlspecialchars($location); ?>">
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Save Event</button>
    <a href="list.php" class="btn btn-secondary">Cancel</a>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>