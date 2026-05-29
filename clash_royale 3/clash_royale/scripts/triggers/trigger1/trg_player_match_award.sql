-- After inserting a PlayerMatch row, add awarded trophies to the player.
DELIMITER //
CREATE TRIGGER trg_player_match_award
AFTER INSERT ON PlayerMatch
FOR EACH ROW
BEGIN
    UPDATE Player
    SET trophies = trophies + NEW.trophies_awarded
    WHERE player_id = NEW.player_id;
END //
DELIMITER ;
