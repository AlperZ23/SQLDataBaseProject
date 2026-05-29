<?php
declare(strict_types=1);

require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/../lib/helpers.php';

$cases = [
    'join_alpha' => [
        'label' => 'Add TestUser1 to Clan 1 (Alpha Warriors)',
        'player_id' => 'TestUser1',
        'clan_id' => 1,
    ],
    'join_beta' => [
        'label' => 'Add TestUser2 to Clan 2 (Beta Knights)',
        'player_id' => 'TestUser2',
        'clan_id' => 2,
    ],
];

function fetch_clan_score(mysqli $db, int $clanId): ?int
{
    $stmt = $db->prepare('SELECT clan_score FROM Clan WHERE clan_id = ?');
    $stmt->bind_param('i', $clanId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();

    return $row ? (int) $row['clan_score'] : null;
}

function membership_exists(mysqli $db, string $playerId): bool
{
    $stmt = $db->prepare('SELECT 1 FROM ClanMembership WHERE player_id = ?');
    $stmt->bind_param('s', $playerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = (bool) $result->fetch_assoc();
    $stmt->close();

    return $exists;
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

            if (membership_exists($db, $data['player_id'])) {
                throw new RuntimeException('Player already has a clan membership. Reset DB to test again.');
            }

            $before = fetch_clan_score($db, $data['clan_id']);
            if ($before === null) {
                throw new RuntimeException('Clan not found: ' . $data['clan_id']);
            }

            $stmt = $db->prepare(
                'INSERT INTO ClanMembership (clan_id, player_id, join_date) VALUES (?, ?, NOW())'
            );
            $stmt->bind_param('is', $data['clan_id'], $data['player_id']);
            $stmt->execute();
            $stmt->close();

            $after = fetch_clan_score($db, $data['clan_id']);

            $message = sprintf(
                'Player %s joined clan %d. Clan score: %d -> %d',
                $data['player_id'],
                $data['clan_id'],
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
    <title>Trigger - Clan Membership Join</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Trigger: trg_clan_membership_join</h1>
    <p>After a new clan membership is inserted, the clan score increases by the player's trophies.</p>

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
