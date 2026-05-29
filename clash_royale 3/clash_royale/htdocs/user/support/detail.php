<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/mongo.php';

$idParam = trim((string) ($_GET['id'] ?? ''));
$commentInput = trim((string) ($_POST['comment'] ?? ''));

$message = '';
$error = '';
$ticket = null;

$ticketId = null;
if ($idParam === '') {
    $error = 'Missing ticket id.';
} else {
    try {
        $ticketId = new MongoDB\BSON\ObjectId($idParam);
    } catch (Throwable $e) {
        $error = 'Invalid ticket id.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
    if ($commentInput === '') {
        $error = 'Comment is required.';
    } else {
        try {
            $manager = mongo_manager();
            $namespace = mongo_namespace();

            $comment = date('Y-m-d H:i:s') . ' - ' . $commentInput;

            $bulk = new MongoDB\Driver\BulkWrite();
            $bulk->update(
                ['_id' => $ticketId],
                ['$push' => ['comments' => $comment]]
            );
            $manager->executeBulkWrite($namespace, $bulk);

            header('Location: detail.php?id=' . urlencode($idParam));
            exit;
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

if (!$error && $ticketId instanceof MongoDB\BSON\ObjectId) {
    try {
        $manager = mongo_manager();
        $namespace = mongo_namespace();

        $query = new MongoDB\Driver\Query(['_id' => $ticketId], ['limit' => 1]);
        $cursor = $manager->executeQuery($namespace, $query);
        $results = $cursor->toArray();
        if ($results) {
            $ticket = $results[0];
        } else {
            $error = 'Ticket not found.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$comments = [];
if ($ticket && isset($ticket->comments) && is_iterable($ticket->comments)) {
    foreach ($ticket->comments as $comment) {
        $comments[] = (string) $comment;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Ticket Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Ticket Detail</h1>
    <p><a href="index.php">Back to ticket list</a></p>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <?php if ($ticket): ?>
        <div><strong>Username:</strong> <?php echo h((string) ($ticket->username ?? '')); ?></div>
        <div><strong>Created at:</strong> <?php echo h((string) ($ticket->created_at ?? '')); ?></div>
        <div><strong>Status:</strong> <?php echo h(!empty($ticket->status) ? 'active' : 'inactive'); ?></div>
        <div><strong>Message:</strong> <?php echo h((string) ($ticket->message ?? '')); ?></div>

        <h2>Comments</h2>
        <?php if (!$comments): ?>
            <p>No comments yet.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($comments as $comment): ?>
                    <li><?php echo h($comment); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <h2>Add Comment</h2>
        <form method="post" action="detail.php?id=<?php echo h($idParam); ?>">
            <label>
                Comment:
                <textarea name="comment" rows="3" cols="40"><?php echo h($commentInput); ?></textarea>
            </label>
            <br>
            <button type="submit">Add Comment</button>
        </form>
    <?php endif; ?>
</body>
</html>
