-- Simple version: inserts a card request with no extra validation.
DELIMITER //
CREATE PROCEDURE SubmitCardRequest(
    IN p_request_id INT,
    IN p_player_id CHAR(20),
    IN p_card_id INT,
    IN p_quantity INT
)
BEGIN
    INSERT INTO CardRequest (request_id, player_id, card_id, quantity_requested)
    VALUES (p_request_id, p_player_id, p_card_id, p_quantity);
END //
DELIMITER ;
