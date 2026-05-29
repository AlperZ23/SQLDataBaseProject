<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$playerId = 'TestUser1';
$cardId = 11;

$cases = [
    'level_up' => [
        'label' => 'Level up TestUser1 card 11',
        'mode' => 'level_up',
    ],
    'no_change' => [
        'label' => 'Update without level change (no gold cost)',
        'mode' => 'no_change',
    ],
];

function fetch_card_state(mysqli $db, string $playerId, int $cardId): ?array
{
    $stmt = $db->prepare(
        'SELECT pc.level, pc.quantity_owned, p.gold FROM PlayerCard pc ' .
        'JOIN Player p ON p.player_id = pc.player_id ' .
        'WHERE pc.player_id = ? AND pc.card_id = ?'
    );
    $stmt->bind_param('si', $playerId, $cardId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        return null;
    }

    return [
        'level' => (int) $row['level'],
        'quantity' => (int) $row['quantity_owned'],
        'gold' => (int) $row['gold'],
    ];
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caseKey = $_POST['case'] ?? '';

    if (!isset($cases[$caseKey])) {
        $error = 'Invalid case selected.';
    } else {
        $db = null;

        try {
            $db = db_connect();
            $before = fetch_card_state($db, $playerId, $cardId);
            if ($before === null) {
                throw new RuntimeException('PlayerCard not found for the test user.');
            }

            $newLevel = $before['level'];
            if ($cases[$caseKey]['mode'] === 'level_up') {
                $newLevel = $before['level'] + 1;
            }

            $stmt = $db->prepare('UPDATE PlayerCard SET level = ? WHERE player_id = ? AND card_id = ?');
            $stmt->bind_param('isi', $newLevel, $playerId, $cardId);
            $stmt->execute();
            $stmt->close();

            $after = fetch_card_state($db, $playerId, $cardId);

            $message = sprintf(
                'Level: %d -> %d | Gold: %d -> %d | Quantity: %d -> %d',
                $before['level'],
                $after['level'],
                $before['gold'],
                $after['gold'],
                $before['quantity'],
                $after['quantity']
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
    <title>Trigger - Player Card Level Up Cost</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Trigger: trg_player_card_level_up_cost</h1>
    <p>When a card level increases, 500 gold is subtracted from the player.</p>

    <p><strong>Test target:</strong> player <code><?php echo h($playerId); ?></code>, card <code><?php echo h((string) $cardId); ?></code></p>

    <?php if ($message): ?>
        <p><strong>Result:</strong> <?php echo h($message); ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><strong>Error:</strong> <?php echo h($error); ?></p>
    <?php endif; ?>

    <h2>Test Cases</h2>
    <?php foreach ($cases as $key => $case): ?>
        <form method="post" style="margin-bottom: 10px;">
            <input type="hidden" name="case" value="<?php echo h($key); ?>">
            <button type="submit"><?php echo h($case['label']); ?></button>
        </form>
    <?php endforeach; ?>

    <p><em>Note:</em> If <code>trg_player_card_level_up_quantity</code> is installed, quantity also changes on level-up.</p>
    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
