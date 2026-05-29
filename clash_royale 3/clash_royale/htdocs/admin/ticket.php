<?php
declare(strict_types=1);

require_once __DIR__ . '/../user/lib/helpers.php';
require_once __DIR__ . '/../user/lib/mongo.php';

$idParam = trim((string) ($_GET['id'] ?? ''));
$commentInput = trim((string) ($_POST['comment'] ?? ''));
$action = trim((string) ($_POST['action'] ?? ''));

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
    try {
        $manager = mongo_manager();
        $namespace = mongo_namespace();
        $bulk = new MongoDB\Driver\BulkWrite();

        if ($action === 'comment') {
            if ($commentInput === '') {
                $error = 'Comment is required.';
            } else {
                $comment = date('Y-m-d H:i:s') . ' - admin: ' . $commentInput;
                $bulk->update(
                    ['_id' => $ticketId],
                    ['$push' => ['comments' => $comment]]
                );
                $manager->executeBulkWrite($namespace, $bulk);
                header('Location: ticket.php?id=' . urlencode($idParam));
                exit;
            }
        } elseif ($action === 'resolve') {
            $bulk->update(
                ['_id' => $ticketId],
                ['$set' => ['status' => false]]
            );
            $manager->executeBulkWrite($namespace, $bulk);
            $message = 'Ticket resolved. It will no longer appear in lists.';
        } else {
            $error = 'Invalid action.';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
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
    <title>Admin - Ticket Detail</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Admin Ticket Detail</h1>
    <p><a href="index.php">Back to admin list</a></p>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <?php if ($ticket): ?>
        <div><strong>User:</strong> <?php echo h((string) ($ticket->username ?? '')); ?></div>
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

        <h2>Add Admin Comment</h2>
        <form method="post" action="ticket.php?id=<?php echo h($idParam); ?>">
            <input type="hidden" name="action" value="comment">
            <label>
                Comment:
                <textarea name="comment" rows="3" cols="40"><?php echo h($commentInput); ?></textarea>
            </label>
            <br>
            <button type="submit">Add Comment</button>
        </form>

        <h2>Resolve Ticket</h2>
        <form method="post" action="ticket.php?id=<?php echo h($idParam); ?>" onsubmit="return confirm('Resolve this ticket?');">
            <input type="hidden" name="action" value="resolve">
            <button type="submit">Mark Resolved</button>
        </form>
    <?php endif; ?>
</body>
</html>
