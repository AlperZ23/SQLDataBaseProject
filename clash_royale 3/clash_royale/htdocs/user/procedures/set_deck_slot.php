<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$input = [
    'deck_id' => (int) ($_POST['deck_id'] ?? 11),
    'slot_number' => (int) ($_POST['slot_number'] ?? 1),
    'card_id' => (int) ($_POST['card_id'] ?? 12),
];

function fetch_slot_card(mysqli $db, int $deckId, int $slotNumber): ?int
{
    $stmt = $db->prepare('SELECT card_id FROM DeckCard WHERE deck_id = ? AND slot_number = ?');
    $stmt->bind_param('ii', $deckId, $slotNumber);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row ? (int) $row['card_id'] : null;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($input['deck_id'] <= 0) {
        $error = 'Deck id must be a positive integer.';
    } elseif ($input['slot_number'] < 1 || $input['slot_number'] > 8) {
        $error = 'Slot number must be between 1 and 8.';
    } elseif ($input['card_id'] <= 0) {
        $error = 'Card id must be a positive integer.';
    } else {
        try {
            $db = db_connect();
            $before = fetch_slot_card($db, $input['deck_id'], $input['slot_number']);

            $stmt = $db->prepare('CALL SetDeckSlot(?, ?, ?)');
            $stmt->bind_param('iii', $input['deck_id'], $input['slot_number'], $input['card_id']);
            $stmt->execute();
            $stmt->close();
            clear_db_results($db);

            $after = fetch_slot_card($db, $input['deck_id'], $input['slot_number']);

            $message = sprintf(
                'Deck %d slot %d: %s -> %s',
                $input['deck_id'],
                $input['slot_number'],
                $before === null ? 'empty' : (string) $before,
                $after === null ? 'empty' : (string) $after
            );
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
    <title>Procedure - SetDeckSlot</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Stored Procedure: SetDeckSlot</h1>
    <p>Replaces the card in a specific deck slot.</p>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <h2>Input Parameters</h2>
    <form method="post">
        <label>
            Deck ID:
            <input type="number" name="deck_id" value="<?php echo h((string) $input['deck_id']); ?>">
        </label>
        <br>
        <label>
            Slot Number (1-8):
            <input type="number" name="slot_number" value="<?php echo h((string) $input['slot_number']); ?>">
        </label>
        <br>
        <label>
            Card ID:
            <input type="number" name="card_id" value="<?php echo h((string) $input['card_id']); ?>">
        </label>
        <br>
        <button type="submit">Run Procedure</button>
    </form>

    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
