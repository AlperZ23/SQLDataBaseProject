<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$playerId = 'TestUser2';
$cardId = 14;

$cases = [
    'level_up' => [
        'label' => 'Level up TestUser2 card 14',
        'mode' => 'level_up',
    ],
    'no_change' => [
        'label' => 'Update without level change (no quantity change)',
        'mode' => 'no_change',
    ],
];

function fetch_card_state(mysqli $db, string $playerId, int $cardId): ?array
{
    $stmt = $db->prepare(
        'SELECT level, quantity_owned FROM PlayerCard WHERE player_id = ? AND card_id = ?'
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
                'Level: %d -> %d | Quantity: %d -> %d',
                $before['level'],
                $after['level'],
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
    <title>Trigger - Player Card Level Up Quantity</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Trigger: trg_player_card_level_up_quantity</h1>
    <p>Before a card level increases, quantity is reduced by (new level * 10).</p>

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

    <p><em>Note:</em> If <code>trg_player_card_level_up_cost</code> is installed, gold also changes on level-up.</p>
    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
