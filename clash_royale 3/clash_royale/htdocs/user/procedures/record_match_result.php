<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$defaultMatchId = 1000;
$defaultMatchError = '';

try {
    $db = db_connect();
    $result = $db->query('SELECT COALESCE(MAX(match_id), 0) + 1 AS next_id FROM PlayerMatch');
    $row = $result ? $result->fetch_assoc() : null;
    if ($row) {
        $defaultMatchId = (int) $row['next_id'];
    }
    $db->close();
} catch (Throwable $e) {
    $defaultMatchError = 'Could not load next match id. Using default.';
}

$input = [
    'player_id' => trim((string) ($_POST['player_id'] ?? 'TestUser1')),
    'match_id' => (int) ($_POST['match_id'] ?? $defaultMatchId),
    'arena_id' => (int) ($_POST['arena_id'] ?? 11),
    'trophies_awarded' => (int) ($_POST['trophies_awarded'] ?? 20),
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
    if ($input['player_id'] === '') {
        $error = 'Player id is required.';
    } elseif ($input['match_id'] <= 0) {
        $error = 'Match id must be a positive integer.';
    } elseif ($input['arena_id'] <= 0) {
        $error = 'Arena id must be a positive integer.';
    } else {
        try {
            $db = db_connect();
            $before = fetch_player_trophies($db, $input['player_id']);
            if ($before === null) {
                throw new RuntimeException('Player not found: ' . $input['player_id']);
            }

            $stmt = $db->prepare('CALL RecordMatchResult(?, ?, ?, ?)');
            $stmt->bind_param(
                'siii',
                $input['player_id'],
                $input['match_id'],
                $input['arena_id'],
                $input['trophies_awarded']
            );
            $stmt->execute();
            $stmt->close();
            clear_db_results($db);

            $after = fetch_player_trophies($db, $input['player_id']);

            $message = sprintf(
                'Inserted match %d for %s. Trophies: %d -> %d',
                $input['match_id'],
                $input['player_id'],
                $before,
                $after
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
    <title>Procedure - RecordMatchResult</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Stored Procedure: RecordMatchResult</h1>
    <p>Inserts a match participation row for a player.</p>

    <?php if ($defaultMatchError): ?>
        <p><em><?php echo h($defaultMatchError); ?></em></p>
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
            Player ID:
            <input type="text" name="player_id" value="<?php echo h($input['player_id']); ?>">
        </label>
        <br>
        <label>
            Match ID:
            <input type="number" name="match_id" value="<?php echo h((string) $input['match_id']); ?>">
        </label>
        <br>
        <label>
            Arena ID:
            <input type="number" name="arena_id" value="<?php echo h((string) $input['arena_id']); ?>">
        </label>
        <br>
        <label>
            Trophies Awarded:
            <input type="number" name="trophies_awarded" value="<?php echo h((string) $input['trophies_awarded']); ?>">
        </label>
        <br>
        <button type="submit">Run Procedure</button>
    </form>

    <p><a href="../index.php">Back to homepage</a></p>
</body>
</html>
