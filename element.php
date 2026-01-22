<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail Pokémon - PokéSearch</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php
    require_once 'includes/config.php';

    // Initialiser la base de données
    initializeDatabase();

    include 'includes/header.php';

    // Récupérer l'ID du Pokémon
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $pokemon = null;

    if ($id > 0) {
        $pokemon = getPokemonById($id);
    }

    // Si le Pokémon n'existe pas, rediriger
    if (!$pokemon) {
        header('HTTP/1.0 404 Not Found');
    ?>
        <!DOCTYPE html>
        <html lang="fr">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Pokémon non trouvé - PokéSearch</title>
            <link rel="stylesheet" href="assets/css/style.css">
        </head>

        <body>
            <?php include 'includes/header.php'; ?>
            <div class="no-results">
                <h2>Pokémon non trouvé</h2>
                <p>Désolé, le Pokémon que vous cherchez n'existe pas.</p>
                <a href="index.php">Retourner à l'accueil</a>
            </div>
            <script src="assets/js/autocomplete.js"></script>
        </body>

        </html>
    <?php
        exit;
    }
    ?>

    <div class="container">
        <a href="javascript:history.back()" class="back-link">← Retour</a>

        <div class="pokemon-detail">
            <div class="pokemon-detail-header">
                <div class="pokemon-detail-image">
                    <img src="<?php echo htmlspecialchars($pokemon['image_url']); ?>" alt="<?php echo htmlspecialchars($pokemon['name']); ?>" onerror="this.style.display='none'">
                </div>
                <h1 class="pokemon-detail-title"><?php echo htmlspecialchars($pokemon['name']); ?></h1>
                <div class="pokemon-detail-type"><?php echo htmlspecialchars($pokemon['type']); ?></div>
            </div>

            <div class="pokemon-detail-content">
                <div class="detail-section">
                    <h3>Description</h3>
                    <p><?php echo htmlspecialchars($pokemon['description']); ?></p>
                </div>

                <div class="detail-section">
                    <h3>Génération</h3>
                    <p><?php echo $pokemon['generation']; ?></p>
                </div>

                <div class="detail-section">
                    <h3>Type</h3>
                    <p><?php echo htmlspecialchars($pokemon['type']); ?></p>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/autocomplete.js"></script>
</body>

</html>