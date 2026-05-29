-- Schema and seed data derived from CS306-Project Phase 1

CREATE TABLE Player (
    player_id CHAR(20),
    king_level INTEGER,
    trophies INTEGER,
    gold INTEGER,
    gems INTEGER,
    PRIMARY KEY (player_id)
);

CREATE TABLE Card (
    card_id INTEGER,
    name CHAR(20),
    rarity CHAR(20),
    elixir_cost INTEGER,
    PRIMARY KEY (card_id)
);

CREATE TABLE PlayerCard (
    player_id CHAR(20),
    card_id INTEGER,
    quantity_owned INTEGER,
    level INTEGER,
    PRIMARY KEY (player_id, card_id),
    FOREIGN KEY (player_id) REFERENCES Player(player_id),
    FOREIGN  KEY (card_id) REFERENCES Card(card_id)
);

CREATE TABLE Deck (
    deck_id INTEGER,
    player_id CHAR(20),
    deck_name VARCHAR(20),
    PRIMARY KEY (deck_id),
    FOREIGN KEY (player_id) REFERENCES Player(player_id)
);

CREATE TABLE DeckCard (
    deck_id INTEGER,
    slot_number INTEGER,
    card_id INTEGER,
    PRIMARY KEY (deck_id, slot_number),
    CHECK (slot_number BETWEEN 1 AND 8),
    FOREIGN KEY (deck_id) REFERENCES Deck(deck_id) ON DELETE CASCADE,
    FOREIGN KEY (card_id) REFERENCES Card(card_id)
);

CREATE TABLE Clan (
    clan_id INTEGER,
    clan_name VARCHAR(50),
    creation_date DATETIME NOT NULL,
    clan_score INTEGER,
    PRIMARY KEY (clan_id)
);

CREATE TABLE ClanMembership (
    clan_id INTEGER,
    player_id CHAR(20),
    join_date DATETIME NOT NULL,
    PRIMARY KEY (clan_id, player_id),
    FOREIGN KEY (clan_id) REFERENCES Clan(clan_id) ON DELETE CASCADE,
    FOREIGN KEY (player_id) REFERENCES Player(player_id),
    UNIQUE (player_id)
);

CREATE TABLE SeasonPass (
    player_id CHAR(20),
    season_id INTEGER,
    price INTEGER,
    PRIMARY KEY (season_id, player_id),
    FOREIGN KEY (player_id) REFERENCES Player(player_id)
);

CREATE TABLE PlayerMatch (
    player_id CHAR(20),
    match_id INTEGER,
    arena_id INTEGER,
    trophies_awarded INTEGER,
    PRIMARY KEY (match_id, player_id),
    FOREIGN KEY (player_id) REFERENCES Player(player_id)
);

CREATE TABLE CardRequest (
    request_id INTEGER,
    player_id CHAR(20),
    card_id INTEGER,
    quantity_requested INTEGER,
    PRIMARY KEY (request_id, card_id, player_id),
    FOREIGN KEY (player_id) REFERENCES Player(player_id),
    FOREIGN KEY (card_id) REFERENCES Card(card_id)
);

INSERT INTO Player (player_id, king_level, trophies, gold, gems) VALUES
    ('Dominik', 15, 3080, 150000, 500),
    ('Furina❤G.E.M.', 15, 3071, 200000, 750),
    ('Asafy☔', 15, 3052, 120000, 300),
    ('SK Morten', 15, 3040, 250000, 900),
    ('Sosaa✨杰克', 15, 3032, 175000, 600),
    ('discord.gg/xbow', 15, 3024, 100000, 200),
    ('VF丨evolve✨律师', 15, 3019, 300000, 1000),
    ('AgonyKing', 15, 3017, 90000, 150),
    ('Sofiane', 15, 3008, 220000, 800),
    ('YT PedroTm CR', 15, 3000, 140000, 450);

-- Additional mock players (ASCII-only names for easier form input)
INSERT INTO Player (player_id, king_level, trophies, gold, gems) VALUES
    ('TestUser1', 12, 1200, 5000, 50),
    ('TestUser2', 11, 900, 2500, 20),
    ('TestUser3', 10, 700, 1800, 10);

INSERT INTO Card (card_id, name, rarity, elixir_cost) VALUES
    (1, 'Knight', 'Common', 3),
    (2, 'Archers', 'Common', 3),
    (3, 'Giant', 'Rare', 5),
    (4, 'Mini P.E.K.K.A', 'Rare', 4),
    (5, 'Witch', 'Epic', 5),
    (6, 'Prince', 'Epic', 5),
    (7, 'Fireball', 'Rare', 4),
    (8, 'Barbarians', 'Common', 5),
    (9, 'Wizard', 'Epic', 5),
    (10, 'Goblin Hut', 'Rare', 5);

-- Additional mock cards
INSERT INTO Card (card_id, name, rarity, elixir_cost) VALUES
    (11, 'Skeletons', 'Common', 1),
    (12, 'Hog Rider', 'Rare', 4),
    (13, 'Baby Dragon', 'Epic', 4),
    (14, 'Musketeer', 'Rare', 4),
    (15, 'Rocket', 'Rare', 6);

INSERT INTO PlayerCard (player_id, card_id, quantity_owned, level) VALUES
    ('Dominik', 1, 200, 10),
    ('Furina❤G.E.M.', 2, 150, 9),
    ('Asafy☔', 3, 100, 8),
    ('SK Morten', 4, 80, 7),
    ('Sosaa✨杰克', 5, 60, 6),
    ('discord.gg/xbow', 6, 40, 5),
    ('VF丨evolve✨律师', 7, 120, 9),
    ('AgonyKing', 8, 90, 7),
    ('Sofiane', 9, 70, 6),
    ('YT PedroTm CR', 10, 50, 5);

-- Additional mock player cards for testing level-up triggers
INSERT INTO PlayerCard (player_id, card_id, quantity_owned, level) VALUES
    ('TestUser1', 11, 200, 5),
    ('TestUser1', 12, 80, 3),
    ('TestUser2', 13, 120, 2),
    ('TestUser2', 14, 120, 4),
    ('TestUser3', 15, 60, 1);

INSERT INTO Deck (deck_id, player_id, deck_name) VALUES
    (1, 'Dominik', 'Deck One'),
    (2, 'Furina❤G.E.M.', 'Deck Two'),
    (3, 'Asafy☔', 'Deck Three'),
    (4, 'SK Morten', 'Deck Four'),
    (5, 'Sosaa✨杰克', 'Deck Five'),
    (6, 'discord.gg/xbow', 'Deck Six'),
    (7, 'VF丨evolve✨律师', 'Deck Seven'),
    (8, 'AgonyKing', 'Deck Eight'),
    (9, 'Sofiane', 'Deck Nine'),
    (10, 'YT PedroTm CR', 'Deck Ten');

-- Additional mock decks
INSERT INTO Deck (deck_id, player_id, deck_name) VALUES
    (11, 'TestUser1', 'Test Deck A'),
    (12, 'TestUser2', 'Test Deck B'),
    (13, 'TestUser3', 'Test Deck C');

INSERT INTO DeckCard (deck_id, slot_number, card_id) VALUES
    (1, 1, 1),
    (2, 1, 2),
    (3, 1, 3),
    (4, 1, 4),
    (5, 1, 5),
    (6, 1, 6),
    (7, 1, 7),
    (8, 1, 8),
    (9, 1, 9),
    (10, 1, 10);

-- Additional mock deck slots
INSERT INTO DeckCard (deck_id, slot_number, card_id) VALUES
    (11, 1, 11),
    (11, 2, 12),
    (12, 1, 13),
    (12, 2, 14),
    (13, 1, 15);

INSERT INTO Clan (clan_id, clan_name, creation_date, clan_score) VALUES
    (1, 'Alpha Warriors', '2024-01-10 12:00:00', 12000),
    (2, 'Beta Knights', '2024-02-15 13:30:00', 15000),
    (3, 'Gamma Guardians', '2024-03-20 15:00:00', 11000),
    (4, 'Delta Dragons', '2024-04-25 16:45:00', 17000),
    (5, 'Epsilon Elites', '2024-05-05 18:20:00', 14000),
    (6, 'Zeta Zealots', '2024-06-10 19:10:00', 13000),
    (7, 'Eta Enigmas', '2024-07-15 20:00:00', 12500),
    (8, 'Theta Titans', '2024-08-20 21:30:00', 16000),
    (9, 'Iota Invaders', '2024-09-25 22:15:00', 13500),
    (10, 'Kappa Kings', '2024-10-30 23:55:00', 14500);

INSERT INTO ClanMembership (clan_id, player_id, join_date) VALUES
    (1, 'Dominik', '2024-02-01 09:00:00'),
    (2, 'Furina❤G.E.M.', '2024-03-01 10:00:00'),
    (3, 'Asafy☔', '2024-04-01 11:00:00'),
    (4, 'SK Morten', '2024-05-01 12:00:00'),
    (5, 'Sosaa✨杰克', '2024-06-01 13:00:00'),
    (6, 'discord.gg/xbow', '2024-07-01 14:00:00'),
    (7, 'VF丨evolve✨律师', '2024-08-01 15:00:00'),
    (8, 'AgonyKing', '2024-09-01 16:00:00'),
    (9, 'Sofiane', '2024-10-01 17:00:00'),
    (10, 'YT PedroTm CR', '2024-11-01 18:00:00');

INSERT INTO SeasonPass (player_id, season_id, price) VALUES
    ('Dominik', 1, 500),
    ('Furina❤G.E.M.', 2, 550),
    ('Asafy☔', 3, 525),
    ('SK Morten', 4, 575),
    ('Sosaa✨杰克', 5, 500),
    ('discord.gg/xbow', 6, 480),
    ('VF丨evolve✨律师', 7, 600),
    ('AgonyKing', 8, 450),
    ('Sofiane', 9, 520),
    ('YT PedroTm CR', 10, 550);

-- Additional mock season passes
INSERT INTO SeasonPass (player_id, season_id, price) VALUES
    ('TestUser1', 11, 500),
    ('TestUser2', 12, 520),
    ('TestUser3', 13, 480);

INSERT INTO PlayerMatch (player_id, match_id, arena_id, trophies_awarded) VALUES
    ('Dominik', 101, 12, 30),
    ('Furina❤G.E.M.', 102, 13, 35),
    ('Asafy☔', 103, 11, 25),
    ('SK Morten', 104, 14, 40),
    ('Sosaa✨杰克', 105, 10, 20),
    ('discord.gg/xbow', 106, 9, 15),
    ('VF丨evolve✨律师', 107, 15, 45),
    ('AgonyKing', 108, 8, 10),
    ('Sofiane', 109, 13, 35),
    ('YT PedroTm CR', 110, 12, 30);

-- Additional mock matches
INSERT INTO PlayerMatch (player_id, match_id, arena_id, trophies_awarded) VALUES
    ('TestUser1', 111, 11, 28),
    ('TestUser2', 112, 12, 22),
    ('TestUser3', 113, 10, 18);

INSERT INTO CardRequest (request_id, player_id, card_id, quantity_requested) VALUES
    (201, 'Dominik', 1, 5),
    (202, 'Furina❤G.E.M.', 2, 4),
    (203, 'Asafy☔', 3, 3),
    (204, 'SK Morten', 4, 2),
    (205, 'Sosaa✨杰克', 5, 1),
    (206, 'discord.gg/xbow', 6, 2),
    (207, 'VF丨evolve✨律师', 7, 3),
    (208, 'AgonyKing', 8, 4),
    (209, 'Sofiane', 9, 5),
    (210, 'YT PedroTm CR', 10, 1);

-- Additional mock card requests
INSERT INTO CardRequest (request_id, player_id, card_id, quantity_requested) VALUES
    (211, 'TestUser1', 11, 2),
    (212, 'TestUser2', 12, 3),
    (213, 'TestUser3', 15, 1);
