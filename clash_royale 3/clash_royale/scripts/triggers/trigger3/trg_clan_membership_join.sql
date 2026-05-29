-- After a new clan membership, increase clan_score by the joining player's trophies.
DELIMITER //
CREATE TRIGGER trg_clan_membership_join
AFTER INSERT ON ClanMembership
FOR EACH ROW
BEGIN
    UPDATE Clan
    SET clan_score = clan_score + (SELECT trophies FROM Player WHERE player_id = NEW.player_id)
    WHERE clan_id = NEW.clan_id;
END //
DELIMITER ;
