-- Upserts a player's card inventory; increases quantity and keeps the higher level.
DELIMITER //
CREATE PROCEDURE AddOrUpdatePlayerCard(
    IN p_player_id CHAR(20),
    IN p_card_id INT,
    IN p_quantity INT,
    IN p_level INT
)
BEGIN
    INSERT INTO PlayerCard (player_id, card_id, quantity_owned, level)
    VALUES (p_player_id, p_card_id, p_quantity, p_level)
    ON DUPLICATE KEY UPDATE
        quantity_owned = quantity_owned + p_quantity,
        level = CASE WHEN p_level > level THEN p_level ELSE level END;
END //
DELIMITER ;
