<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/helpers.php';
require_once __DIR__ . '/../lib/mongo.php';

$input = [
    'username' => trim((string) ($_POST['username'] ?? '')),
    'message' => trim((string) ($_POST['message'] ?? '')),
];

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($input['username'] === '') {
        $error = 'Username is required.';
    } elseif ($input['message'] === '') {
        $error = 'Message is required.';
    } else {
        try {
            $manager = mongo_manager();
            $namespace = mongo_namespace();

            $document = [
                'username' => $input['username'],
                'message' => $input['message'],
                'created_at' => date('Y-m-d H:i:s'),
                'status' => true,
                'comments' => [],
            ];

            $bulk = new MongoDB\Driver\BulkWrite();
            $ticketId = $bulk->insert($document);
            $manager->executeBulkWrite($namespace, $bulk);

            $message = 'Ticket created successfully. ID: ' . (string) $ticketId;
            $input['message'] = '';
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Create Support Ticket</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Create Ticket</h1>
    <p><a href="../index.php">Back to homepage</a> | <a href="index.php">Back to ticket list</a></p>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <label>
            Username:
            <input type="text" name="username" value="<?php echo h($input['username']); ?>">
        </label>
        <br>
        <label>
            Message:
            <textarea name="message" rows="4" cols="40"><?php echo h($input['message']); ?></textarea>
        </label>
        <br>
        <button type="submit">Create Ticket</button>
    </form>
</body>
</html>
