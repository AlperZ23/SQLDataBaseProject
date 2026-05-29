-- Simple version: when a player's card level increases, subtract a flat 500 gold.
DELIMITER //
CREATE TRIGGER trg_player_card_level_up_cost
AFTER UPDATE ON PlayerCard
FOR EACH ROW
BEGIN
    IF NEW.level > OLD.level THEN
        UPDATE Player
        SET gold = gold - 500
        WHERE player_id = NEW.player_id;
    END IF;
END //
DELIMITER ;
