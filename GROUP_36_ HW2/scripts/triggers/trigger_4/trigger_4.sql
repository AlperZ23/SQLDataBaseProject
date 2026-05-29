CREATE DEFINER=`root`@`localhost` TRIGGER `clanmembership_AFTER_INSERT` AFTER INSERT ON `clanmembership` FOR EACH ROW BEGIN
 UPDATE Clan
    SET clan_score = clan_score + (SELECT trophies FROM Player WHERE player_id = NEW.player_id)
    WHERE clan_id = NEW.clan_id;
END