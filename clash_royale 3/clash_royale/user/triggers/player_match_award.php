<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$cases = [
    'award_small' => [
        'label' => 'Award 10 trophies to TestUser1',
        'player_id' => 'TestUser1',
        'arena_id' => 11,
        'trophies' => 10,
    ],
    'award_large' => [
        'label' => 'Award 50 trophies to TestUser2',
        'player_id' => 'TestUser2',
        'arena_id' => 12,
        'trophies' => 50,
    ],
];

function fetch_player_trophies(mysqli $db, string $playerId): ?int
{
    $stmt = $db->prepare('SELECT trophies FROM Player WHERE player_id = ?');
    $stmt->bind_param('s', $playerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row ? (int) $row['trophies'] : null;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caseKey = $_POST['case'] ?? '';

    if (!isset($cases[$caseKey])) {
        $error = 'Invalid case selected.';
    } else {
        $data = $cases[$caseKey];
        $db = null;

        try {
            $db = db_connect();
            $db->begin_transaction();

            $before = fetch_player_trophies($db, $data['player_id']);
            if ($before === null) {
                throw new RuntimeException('Player not found: ' . $data['player_id']);
            }

            $result = $db->query('SELECT COALESCE(MAX(match_id), 0) AS max_id FROM PlayerMatch');
            $row = $result->fetch_assoc();
            $matchId = (int) $row['max_id'] + 1;

            $stmt = $db->prepare(
                'INSERT INTO PlayerMatch (player_id, match_id, arena_id, trophies_awarded) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param('siii', $data['player_id'], $matchId, $data['arena_id'], $data['trophies']);
            $stmt->execute();
            $stmt->close();

            $after = fetch_player_trophies($db, $data['player_id']);
            $db->commit();

            $message = sprintf(
                'Inserted match %d for %s. Trophies: %d -> %d ( +%d ).',
                $matchId,
                $data['player_id'],
                $before,
                $after,
                $data['trophies']
            );
        } catch (Throwable $e) {
            if ($db instanceof mysqli) {
                $db->rollback();
            }
            $error = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Trigger - Player Match Award</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Trigger: trg_player_match_award</h1>
    <p>After inserting a PlayerMatch row, the player gains the awarded trophies.</p>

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

    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
