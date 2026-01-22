-- Créer la base de données
CREATE DATABASE IF NOT EXISTS autocompletion;

USE autocompletion;

-- Créer la table des Pokémons
CREATE TABLE IF NOT EXISTS pokemons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL,
    description TEXT,
    generation INT,
    image_url VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Insérer les données des Pokémons
INSERT INTO pokemons (name, type, description, generation, image_url) VALUES
('Pikachu', 'Électrique', 'Souris électrique avec des joues électrifiées', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png'),
('Charizard', 'Feu/Vol', 'Grand dragon avec des ailes majestueuses', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/6.png'),
('Blastoise', 'Eau', 'Tortue blindée avec des canons d\'eau', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/9.png'),
('Venusaur', 'Plante/Poison', 'Fleur géante enracinée sur le dos', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/3.png'),
('Arcanine', 'Feu', 'Cheval de feu majestueux et rapide', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/59.png'),
('Lapras', 'Eau/Glace', 'Créature maritime géante et pacifique', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/131.png'),
('Gyarados', 'Eau/Vol', 'Serpent aquatique féroce et puissant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/130.png'),
('Alakazam', 'Psy', 'Pokémon psychique avec une intelligence surhumaine', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/65.png'),
('Machamp', 'Combat', 'Créature musclée avec quatre bras', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/68.png'),
('Golem', 'Roche/Sol', 'Géant rocheux indestructible', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/76.png'),
('Arbok', 'Poison', 'Serpent royal avec motif sur le cou', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/24.png'),
('Dragonite', 'Dragon/Vol', 'Dragon volant puissant et sage', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/149.png'),
('Articuno', 'Glace/Vol', 'Oiseau légendaire des glaces', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/144.png'),
('Zapdos', 'Électrique/Vol', 'Oiseau légendaire électrique', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/145.png'),
('Moltres', 'Feu/Vol', 'Oiseau légendaire enflammé', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/146.png'),
('Mewtwo', 'Psy', 'Clone légendaire créé en laboratoire', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/150.png'),
('Mew', 'Psy', 'Pokémon légendaire ancestral et mystérieux', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/151.png'),
('Psyduck', 'Eau', 'Canard aquatique confus avec des pouvoirs psy', 2, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/54.png'),
('Raichu', 'Électrique', 'Évolution puissante de Pikachu', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/26.png'),
('Snorlax', 'Normal', 'Géant dormeur avec un appétit insatiable', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/143.png'),
('Onix', 'Roche/Sol', 'Serpent rocheux souterrain géant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/95.png'),
('Magnemite', 'Électrique/Acier', 'Aimant magnétique flottant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/81.png'),
('Graveler', 'Roche/Sol', 'Créature rocheuse roulante', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/75.png'),
('Slowbro', 'Eau/Psy', 'Créature aquatique lente et mentale', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/80.png');
