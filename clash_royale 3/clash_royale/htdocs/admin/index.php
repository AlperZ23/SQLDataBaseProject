<?php
declare(strict_types=1);

require_once __DIR__ . '/../user/lib/helpers.php';
require_once __DIR__ . '/../user/lib/mongo.php';

$tickets = [];
$error = '';

try {
    $manager = mongo_manager();
    $namespace = mongo_namespace();

    $query = new MongoDB\Driver\Query(
        ['status' => true],
        ['sort' => ['created_at' => -1]]
    );
    $cursor = $manager->executeQuery($namespace, $query);

    foreach ($cursor as $doc) {
        $tickets[] = $doc;
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin - Support Tickets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Admin Ticket List</h1>
    <p><a href="../user/index.php">Back to user homepage</a></p>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <?php if (!$tickets): ?>
        <p>No active tickets.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($tickets as $ticket): ?>
                <?php
                $ticketId = isset($ticket->_id) ? (string) $ticket->_id : '';
                $createdAt = isset($ticket->created_at) ? (string) $ticket->created_at : 'N/A';
                $message = isset($ticket->message) ? (string) $ticket->message : '';
                $username = isset($ticket->username) ? (string) $ticket->username : '';
                $commentCount = 0;
                if (isset($ticket->comments) && is_iterable($ticket->comments)) {
                    foreach ($ticket->comments as $comment) {
                        $commentCount++;
                    }
                }
                ?>
                <li>
                    <div><strong>User:</strong> <?php echo h($username); ?></div>
                    <div><strong>Created:</strong> <?php echo h($createdAt); ?></div>
                    <div><strong>Message:</strong> <?php echo h($message); ?></div>
                    <div><strong>Comments:</strong> <?php echo h((string) $commentCount); ?></div>
                    <div>
                        <a href="ticket.php?id=<?php echo h($ticketId); ?>">View details</a>
                    </div>
                </li>
                <hr>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
