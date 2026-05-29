-- When a card level increases, reduce quantity_owned by (new level * 10).
DELIMITER //
CREATE TRIGGER trg_player_card_level_up_quantity
BEFORE UPDATE ON PlayerCard
FOR EACH ROW
BEGIN
    IF NEW.level > OLD.level THEN
        SET NEW.quantity_owned = OLD.quantity_owned - (NEW.level * 10);
    END IF;
END //
DELIMITER ;
