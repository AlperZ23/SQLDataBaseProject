CREATE DEFINER=`root`@`localhost` PROCEDURE `SetDeckSlot`(
    IN p_deck_id INT,
    IN p_slot_number INT,
    IN p_card_id INT
)
BEGIN
    IF p_slot_number < 1 OR p_slot_number > 8 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'slot_number must be between 1 and 8';
    END IF;

    INSERT INTO DeckCard (deck_id, slot_number, card_id)
    VALUES (p_deck_id, p_slot_number, p_card_id)
    ON DUPLICATE KEY UPDATE
        card_id = p_card_id;
END