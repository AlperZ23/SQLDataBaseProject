CREATE DEFINER=`root`@`localhost` PROCEDURE `SubmitCardRequest`(
    IN p_request_id INT,
    IN p_player_id CHAR(20),
    IN p_card_id INT,
    IN p_quantity INT
)
BEGIN
    IF p_quantity <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'quantity_requested must be positive';
    END IF;

    INSERT INTO CardRequest (request_id, player_id, card_id, quantity_requested)
    VALUES (p_request_id, p_player_id, p_card_id, p_quantity);
END