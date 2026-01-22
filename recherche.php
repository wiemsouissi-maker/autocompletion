<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - PokéSearch</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php
    require_once 'includes/config.php';

    // Initialiser la base de données
    initializeDatabase();

    include 'includes/header.php';

    // Récupérer le paramètre de recherche
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $pokemons = [];

    if (!empty($search)) {
        $pokemons = getPokemonsBySearch($search);
    }
    ?>

    <div class="container">
        <div class="search-results">
            <h2 class="results-title">
                Résultats pour "<span><?php echo htmlspecialchars($search); ?></span>"
            </h2>

            <?php if (!empty($pokemons)): ?>
                <div class="results-container">
                    <?php foreach ($pokemons as $pokemon): ?>
                        <a href="element.php?id=<?php echo $pokemon['id']; ?>" class="pokemon-card">
                            <div class="pokemon-card-image">
                                <img src="<?php echo htmlspecialchars($pokemon['image_url']); ?>" alt="<?php echo htmlspecialchars($pokemon['name']); ?>" onerror="this.style.display='none'">
                            </div>
                            <div class="pokemon-card-content">
                                <h3 class="pokemon-card-name"><?php echo htmlspecialchars($pokemon['name']); ?></h3>
                                <span class="pokemon-card-type"><?php echo htmlspecialchars($pokemon['type']); ?></span>
                                <p class="pokemon-card-description"><?php echo htmlspecialchars(substr($pokemon['description'], 0, 100)); ?>...</p>
                                <p class="pokemon-card-generation">Génération: <?php echo $pokemon['generation']; ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-results">
                    <h2>Aucun résultat trouvé</h2>
                    <p>Désolé, nous n'avons pas trouvé de Pokémon correspondant à votre recherche.</p>
                    <a href="index.php">Retourner à l'accueil</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="assets/js/autocomplete.js"></script>
</body>

</html>