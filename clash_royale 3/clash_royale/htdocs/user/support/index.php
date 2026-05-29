<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/mongo.php';

$selectedUser = trim((string) ($_GET['username'] ?? ''));
$userList = [];
$tickets = [];
$error = '';

try {
    $manager = mongo_manager();
    $namespace = mongo_namespace();

    $query = new MongoDB\Driver\Query(
        ['status' => true],
        ['projection' => ['username' => 1]]
    );
    $cursor = $manager->executeQuery($namespace, $query);

    $users = [];
    foreach ($cursor as $doc) {
        $username = isset($doc->username) ? (string) $doc->username : '';
        if ($username !== '') {
            $users[$username] = true;
        }
    }
    $userList = array_keys($users);
    sort($userList, SORT_NATURAL | SORT_FLAG_CASE);

    if ($selectedUser !== '') {
        $query = new MongoDB\Driver\Query(
            ['status' => true, 'username' => $selectedUser],
            ['sort' => ['created_at' => -1]]
        );
        $cursor = $manager->executeQuery($namespace, $query);
        foreach ($cursor as $doc) {
            $tickets[] = $doc;
        }
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Support Tickets</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Support Ticket List</h1>
    <p><a href="../index.php">Back to homepage</a> | <a href="create.php">Create a new ticket</a></p>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <form method="get" style="margin-bottom: 20px;">
        <label>
            Select username:
            <select name="username">
                <option value="">-- Choose --</option>
                <?php foreach ($userList as $username): ?>
                    <option value="<?php echo h($username); ?>" <?php echo $username === $selectedUser ? 'selected' : ''; ?>>
                        <?php echo h($username); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Show Tickets</button>
    </form>

    <?php if (!$userList): ?>
        <p>No active tickets found.</p>
    <?php elseif ($selectedUser === ''): ?>
        <p>Select a username to view active tickets.</p>
    <?php else: ?>
        <h2>Active Tickets for <?php echo h($selectedUser); ?></h2>
        <?php if (!$tickets): ?>
            <p>No active tickets for this user.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($tickets as $ticket): ?>
                    <?php
                    $ticketId = isset($ticket->_id) ? (string) $ticket->_id : '';
                    $createdAt = isset($ticket->created_at) ? (string) $ticket->created_at : 'N/A';
                    $message = isset($ticket->message) ? (string) $ticket->message : '';
                    $commentCount = 0;
                    if (isset($ticket->comments) && is_iterable($ticket->comments)) {
                        foreach ($ticket->comments as $comment) {
                            $commentCount++;
                        }
                    }
                    ?>
                    <li>
                        <div><strong>Created:</strong> <?php echo h($createdAt); ?></div>
                        <div><strong>Message:</strong> <?php echo h($message); ?></div>
                        <div><strong>Comments:</strong> <?php echo h((string) $commentCount); ?></div>
                        <div>
                            <a href="detail.php?id=<?php echo h($ticketId); ?>">View details</a>
                        </div>
                    </li>
                    <hr>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
