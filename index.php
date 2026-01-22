<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéSearch - Moteur de recherche Pokémon</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <div class="homepage">
        <h1>PokéSearch</h1>
        <p>Découvrez vos Pokémons préférés avec notre moteur de recherche intelligent</p>

        <div class="homepage-search">
            <input type="text" placeholder="Cherchez un Pokémon..." aria-label="Barre de recherche principale">
            <div class="homepage-suggestions-dropdown"></div>
        </div>
    </div>

    <script src="assets/js/autocomplete.js"></script>
</body>

</html>