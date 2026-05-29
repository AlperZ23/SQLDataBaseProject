<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$defaultRequestId = 1000;
$defaultRequestError = '';

try {
    $db = db_connect();
    $result = $db->query('SELECT COALESCE(MAX(request_id), 0) + 1 AS next_id FROM CardRequest');
    $row = $result ? $result->fetch_assoc() : null;
    if ($row) {
        $defaultRequestId = (int) $row['next_id'];
    }
    $db->close();
} catch (Throwable $e) {
    $defaultRequestError = 'Could not load next request id. Using default.';
}

$input = [
    'request_id' => (int) ($_POST['request_id'] ?? $defaultRequestId),
    'player_id' => trim((string) ($_POST['player_id'] ?? 'TestUser1')),
    'card_id' => (int) ($_POST['card_id'] ?? 11),
    'quantity' => (int) ($_POST['quantity'] ?? 2),
];

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($input['request_id'] <= 0) {
        $error = 'Request id must be a positive integer.';
    } elseif ($input['player_id'] === '') {
        $error = 'Player id is required.';
    } elseif ($input['card_id'] <= 0) {
        $error = 'Card id must be a positive integer.';
    } elseif ($input['quantity'] <= 0) {
        $error = 'Quantity must be a positive integer.';
    } else {
        try {
            $db = db_connect();

            $stmt = $db->prepare('CALL SubmitCardRequest(?, ?, ?, ?)');
            $stmt->bind_param('isii', $input['request_id'], $input['player_id'], $input['card_id'], $input['quantity']);
            $stmt->execute();
            $stmt->close();
            clear_db_results($db);

            $stmt = $db->prepare(
                'SELECT request_id, player_id, card_id, quantity_requested FROM CardRequest WHERE request_id = ?'
            );
            $stmt->bind_param('i', $input['request_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            if ($row) {
                $message = sprintf(
                    'Inserted request %d for %s (card %d, qty %d).',
                    (int) $row['request_id'],
                    $row['player_id'],
                    (int) $row['card_id'],
                    (int) $row['quantity_requested']
                );
            } else {
                $message = 'Procedure executed, but request row was not found.';
            }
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
    <title>Procedure - SubmitCardRequest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Stored Procedure: SubmitCardRequest</h1>
    <p>Inserts a card request for a player.</p>

    <?php if ($defaultRequestError): ?>
        <p><em><?php echo h($defaultRequestError); ?></em></p>
    <?php endif; ?>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <h2>Input Parameters</h2>
    <form method="post">
        <label>
            Request ID:
            <input type="number" name="request_id" value="<?php echo h((string) $input['request_id']); ?>">
        </label>
        <br>
        <label>
            Player ID:
            <input type="text" name="player_id" value="<?php echo h($input['player_id']); ?>">
        </label>
        <br>
        <label>
            Card ID:
            <input type="number" name="card_id" value="<?php echo h((string) $input['card_id']); ?>">
        </label>
        <br>
        <label>
            Quantity:
            <input type="number" name="quantity" value="<?php echo h((string) $input['quantity']); ?>">
        </label>
        <br>
        <button type="submit">Run Procedure</button>
    </form>

    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
