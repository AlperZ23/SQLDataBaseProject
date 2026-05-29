CREATE DEFINER=`root`@`localhost` TRIGGER `playercard_AFTER_UPDATE` AFTER UPDATE ON `playercard` FOR EACH ROW BEGIN
 IF NEW.level > OLD.level THEN
        UPDATE Player
        SET gold = gold - 500
        WHERE player_id = NEW.player_id;
    END IF;
END