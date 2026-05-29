-- Inserts a match participation record for a player.
DELIMITER //
CREATE PROCEDURE RecordMatchResult(
    IN p_player_id CHAR(20),
    IN p_match_id INT,
    IN p_arena_id INT,
    IN p_trophies_awarded INT
)
BEGIN
    INSERT INTO PlayerMatch (player_id, match_id, arena_id, trophies_awarded)
    VALUES (p_player_id, p_match_id, p_arena_id, p_trophies_awarded);
END //
DELIMITER ;
