<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/helpers.php';

$triggers = [
    [
        'title' => 'Player Match Award',
        'trigger' => 'trg_player_match_award',
        'description' => 'After inserting a PlayerMatch row, add awarded trophies to the player.',
        'owner' => 'TODO: Your Name',
        'link' => 'triggers/player_match_award.php',
    ],
    [
        'title' => 'Player Card Level Up Cost',
        'trigger' => 'trg_player_card_level_up_cost',
        'description' => 'When a card level increases, subtract 500 gold from the player.',
        'owner' => 'TODO: Your Name',
        'link' => 'triggers/player_card_level_up_cost.php',
    ],
    [
        'title' => 'Clan Membership Join',
        'trigger' => 'trg_clan_membership_join',
        'description' => 'After a clan membership insert, increase clan_score by the joining player trophies.',
        'owner' => 'TODO: Your Name',
        'link' => 'triggers/clan_membership_join.php',
    ],
    [
        'title' => 'Player Card Level Up Quantity',
        'trigger' => 'trg_player_card_level_up_quantity',
        'description' => 'Before a card level-up update, reduce quantity by (new level * 10).',
        'owner' => 'TODO: Your Name',
        'link' => 'triggers/player_card_level_up_quantity.php',
    ],
];

$procedures = [
    [
        'title' => 'Add or Update Player Card',
        'procedure' => 'AddOrUpdatePlayerCard',
        'description' => 'Upserts a player card, increasing quantity and keeping the higher level.',
        'owner' => 'TODO: Your Name',
        'link' => 'procedures/add_or_update_player_card.php',
    ],
    [
        'title' => 'Record Match Result',
        'procedure' => 'RecordMatchResult',
        'description' => 'Inserts a PlayerMatch row for a player.',
        'owner' => 'TODO: Your Name',
        'link' => 'procedures/record_match_result.php',
    ],
    [
        'title' => 'Set Deck Slot',
        'procedure' => 'SetDeckSlot',
        'description' => 'Replaces the card in a specific deck slot.',
        'owner' => 'TODO: Your Name',
        'link' => 'procedures/set_deck_slot.php',
    ],
    [
        'title' => 'Submit Card Request',
        'procedure' => 'SubmitCardRequest',
        'description' => 'Inserts a card request for a player.',
        'owner' => 'TODO: Your Name',
        'link' => 'procedures/submit_card_request.php',
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CS306 - User Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <h1>Trigger List</h1>
    <p>Select a trigger to view details and run test cases.</p>

    <ul>
        <?php foreach ($triggers as $trigger): ?>
            <li>
                <strong><?php echo h($trigger['title']); ?></strong>
                (<?php echo h($trigger['trigger']); ?>)
                <div><?php echo h($trigger['description']); ?></div>
                <div>Responsible: <?php echo h($trigger['owner']); ?></div>
                <div><a href="<?php echo h($trigger['link']); ?>">Open trigger page</a></div>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>

    <h1>Stored Procedure List</h1>
    <p>Select a stored procedure to open its form.</p>

    <ul>
        <?php foreach ($procedures as $procedure): ?>
            <li>
                <strong><?php echo h($procedure['title']); ?></strong>
                (<?php echo h($procedure['procedure']); ?>)
                <div><?php echo h($procedure['description']); ?></div>
                <div>Responsible: <?php echo h($procedure['owner']); ?></div>
                <div><a href="<?php echo h($procedure['link']); ?>">Open procedure page</a></div>
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>

    <h1>Support Tickets</h1>
    <p><a href="support/index.php">Go to support ticket system</a></p>
</body>
</html>
