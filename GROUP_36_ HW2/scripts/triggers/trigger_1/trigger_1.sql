CREATE DEFINER=`root`@`localhost` TRIGGER `playermatch_AFTER_INSERT` AFTER INSERT ON `playermatch` FOR EACH ROW BEGIN
  UPDATE Player
    SET trophies = trophies + NEW.trophies_awarded
    WHERE player_id = NEW.player_id;
END