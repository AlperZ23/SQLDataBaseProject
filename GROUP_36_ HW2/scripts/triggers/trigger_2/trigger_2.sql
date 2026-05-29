CREATE DEFINER=`root`@`localhost` TRIGGER `playercard_BEFORE_UPDATE` BEFORE UPDATE ON `playercard` FOR EACH ROW BEGIN
IF NEW.level > OLD.level THEN
        SET NEW.quantity_owned = OLD.quantity_owned - (NEW.level * 10);
    END IF;
END