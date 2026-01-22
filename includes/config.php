<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autocompletion');

// Connexion à la base de données
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8',
        DB_USER,
        DB_PASS,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données: ' . $e->getMessage());
}

// Fonction pour obtenir les suggestions d'autocomplétion
function getAutocompleteSuggestions($search, $limit = 10)
{
    global $pdo;

    if (strlen($search) < 1) {
        return [];
    }

    // Rechercher les pokémons qui commencent par la recherche (dans le nom)
    $stmt = $pdo->prepare("SELECT id, name, type FROM pokemons WHERE name LIKE :search1 ORDER BY name LIMIT :limit");
    $stmt->bindValue(':search1', $search . '%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $startsWith = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Rechercher les pokémons qui contiennent la recherche (nom, type ou description)
    $stmt = $pdo->prepare("SELECT id, name, type FROM pokemons WHERE (name LIKE :search2 OR type LIKE :search2 OR description LIKE :search2) AND name NOT LIKE :search1 ORDER BY name LIMIT :limit");
    $stmt->bindValue(':search1', $search . '%', PDO::PARAM_STR);
    $stmt->bindValue(':search2', '%' . $search . '%', PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $contains = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        'startsWith' => $startsWith,
        'contains' => $contains
    ];
}

// Fonction pour obtenir un pokémon par ID
function getPokemonById($id)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM pokemons WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir les pokémons par recherche
function getPokemonsBySearch($search)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM pokemons WHERE name LIKE :search OR type LIKE :search OR description LIKE :search ORDER BY name");
    $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour initialiser la base de données
function initializeDatabase()
{
    global $pdo;

    // Créer la table s'il elle n'existe pas
    $sql = "CREATE TABLE IF NOT EXISTS pokemons (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        type VARCHAR(50) NOT NULL,
        description TEXT,
        generation INT,
        image_url VARCHAR(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";

    $pdo->exec($sql);

    // Vérifier si la table contient des données
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM pokemons");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] == 0) {
        // Insérer les données initiales
        insertInitialData();
    }
}

// Fonction pour insérer les données initiales
function insertInitialData()
{
    global $pdo;

    $pokemons = [
        ['Pikachu', 'Électrique', 'Souris électrique avec des joues électrifiées', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png'],
        ['Charizard', 'Feu/Vol', 'Grand dragon avec des ailes majestueuses', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/6.png'],
        ['Blastoise', 'Eau', 'Tortue blindée avec des canons d\'eau', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/9.png'],
        ['Venusaur', 'Plante/Poison', 'Fleur géante enracinée sur le dos', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/3.png'],
        ['Arcanine', 'Feu', 'Cheval de feu majestueux et rapide', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/59.png'],
        ['Lapras', 'Eau/Glace', 'Créature maritime géante et pacifique', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/131.png'],
        ['Gyarados', 'Eau/Vol', 'Serpent aquatique féroce et puissant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/130.png'],
        ['Alakazam', 'Psy', 'Pokémon psychique avec une intelligence surhumaine', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/65.png'],
        ['Machamp', 'Combat', 'Créature musclée avec quatre bras', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/68.png'],
        ['Golem', 'Roche/Sol', 'Géant rocheux indestructible', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/76.png'],
        ['Arbok', 'Poison', 'Serpent royal avec motif sur le cou', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/24.png'],
        ['Dragonite', 'Dragon/Vol', 'Dragon volant puissant et sage', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/149.png'],
        ['Articuno', 'Glace/Vol', 'Oiseau légendaire des glaces', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/144.png'],
        ['Zapdos', 'Électrique/Vol', 'Oiseau légendaire électrique', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/145.png'],
        ['Moltres', 'Feu/Vol', 'Oiseau légendaire enflammé', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/146.png'],
        ['Mewtwo', 'Psy', 'Clone légendaire créé en laboratoire', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/150.png'],
        ['Mew', 'Psy', 'Pokémon légendaire ancestral et mystérieux', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/151.png'],
        ['Psyduck', 'Eau', 'Canard aquatique confus avec des pouvoirs psy', 2, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/54.png'],
        ['Raichu', 'Électrique', 'Évolution puissante de Pikachu', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/26.png'],
        ['Snorlax', 'Normal', 'Géant dormeur avec un appétit insatiable', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/143.png'],
        ['Onix', 'Roche/Sol', 'Serpent rocheux souterrain géant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/95.png'],
        ['Magnemite', 'Électrique/Acier', 'Aimant magnétique flottant', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/81.png'],
        ['Graveler', 'Roche/Sol', 'Créature rocheuse roulante', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/75.png'],
        ['Slowbro', 'Eau/Psy', 'Créature aquatique lente et mentale', 1, 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/80.png'],
    ];

    $stmt = $pdo->prepare("INSERT INTO pokemons (name, type, description, generation, image_url) VALUES (?, ?, ?, ?, ?)");

    foreach ($pokemons as $pokemon) {
        $stmt->execute($pokemon);
    }
}
