-- Simple version: replace whatever is in the slot with the given card.
DELIMITER //
CREATE PROCEDURE SetDeckSlot(
    IN p_deck_id INT,
    IN p_slot_number INT,
    IN p_card_id INT
)
BEGIN
    REPLACE INTO DeckCard (deck_id, slot_number, card_id)
    VALUES (p_deck_id, p_slot_number, p_card_id);
END //
DELIMITER ;
