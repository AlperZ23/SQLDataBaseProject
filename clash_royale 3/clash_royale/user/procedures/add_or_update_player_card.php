<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$input = [
    'player_id' => trim((string) ($_POST['player_id'] ?? 'TestUser1')),
    'card_id' => (int) ($_POST['card_id'] ?? 11),
    'quantity' => (int) ($_POST['quantity'] ?? 5),
    'level' => (int) ($_POST['level'] ?? 6),
];

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($input['player_id'] === '') {
        $error = 'Player id is required.';
    } elseif ($input['card_id'] <= 0) {
        $error = 'Card id must be a positive integer.';
    } elseif ($input['quantity'] <= 0) {
        $error = 'Quantity must be a positive integer.';
    } elseif ($input['level'] <= 0) {
        $error = 'Level must be a positive integer.';
    } else {
        try {
            $db = db_connect();

            $stmt = $db->prepare('CALL AddOrUpdatePlayerCard(?, ?, ?, ?)');
            $stmt->bind_param('siii', $input['player_id'], $input['card_id'], $input['quantity'], $input['level']);
            $stmt->execute();
            $stmt->close();
            clear_db_results($db);

            $stmt = $db->prepare(
                'SELECT quantity_owned, level FROM PlayerCard WHERE player_id = ? AND card_id = ?'
            );
            $stmt->bind_param('si', $input['player_id'], $input['card_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $stmt->close();

            if ($row) {
                $message = sprintf(
                    'Upserted card. Quantity: %d | Level: %d',
                    (int) $row['quantity_owned'],
                    (int) $row['level']
                );
            } else {
                $message = 'Procedure executed, but no PlayerCard row was found.';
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
    <title>Procedure - AddOrUpdatePlayerCard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Stored Procedure: AddOrUpdatePlayerCard</h1>
    <p>Upserts a player's card inventory; increases quantity and keeps the higher level.</p>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <h2>Input Parameters</h2>
    <form method="post">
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
        <label>
            Level:
            <input type="number" name="level" value="<?php echo h((string) $input['level']); ?>">
        </label>
        <br>
        <button type="submit">Run Procedure</button>
    </form>

    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
