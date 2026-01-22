# PokéSearch - Moteur de Recherche Pokémon avec Autocomplétion

## Description du projet

PokéSearch est un moteur de recherche intelligent pour découvrir des Pokémons avec un système d'autocomplétion avancé. Le projet propose une expérience utilisateur fluide avec une barre de recherche qui suggère des résultats en temps réel.

## Caractéristiques

✨ **Autocomplétion intelligente**

- Les suggestions sont divisées en deux catégories :
  - Résultats qui **commencent** par la recherche (affichés en premier)
  - Résultats qui **contiennent** la recherche (affichés après une séparation)
- Recherche en temps réel avec debounce pour optimiser les performances

🎨 **Interface moderne**

- Design attractif avec gradient de couleurs
- Responsive design (mobile, tablette, desktop)
- Animation fluide et navigation intuitive

📱 **Pages principales**

- **index.php** : Page d'accueil style moteur de recherche
- **recherche.php** : Affichage des résultats de recherche
- **element.php** : Page détail d'un Pokémon
- **api-autocomplete.php** : API JSON pour les suggestions

## Installation

### 1. Prérequis

- PHP 7.4+
- MySQL/MariaDB
- Laragon (ou un serveur web local)

### 2. Créer la base de données

**Option 1 : Exécution du fichier SQL**

```bash
mysql -u root -p < database.sql
```

**Option 2 : Via phpMyAdmin**

1. Ouvrir phpMyAdmin
2. Créer une base de données nommée `autocompletion`
3. Importer le fichier `database.sql`

**Option 3 : Automatique au premier accès**
La base de données sera créée automatiquement au premier accès de la page si le dossier de l'application a les droits appropriés.

### 3. Configuration

Éditer le fichier `includes/config.php` si nécessaire pour adapter les identifiants MySQL :

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'autocompletion');
```

### 4. Accéder à l'application

Si vous utilisez Laragon :

```
http://localhost/autocompletion
```

Ou selon votre configuration locale :

```
http://votre-domaine-local/autocompletion
```

## Structure du projet

```
autocompletion/
├── index.php              # Page d'accueil
├── recherche.php          # Page des résultats de recherche
├── element.php            # Page détail d'un Pokémon
├── api-autocomplete.php   # API JSON pour l'autocomplétion
├── database.sql           # Script d'initialisation MySQL
├── includes/
│   ├── config.php         # Configuration BD et fonctions PHP
│   └── header.php         # Header réutilisable avec barre de recherche
└── assets/
    ├── css/
    │   └── style.css      # Styles CSS
    └── js/
        └── autocomplete.js # Logique JavaScript de l'autocomplétion
```

## Fonctionnalités détaillées

### Autocomplétion

L'autocomplétion fonctionne selon ce principe :

1. **À la saisie** : Le JavaScript capture chaque caractère tapé
2. **Debounce** : Attente de 300ms avant d'envoyer la requête (évite surcharge serveur)
3. **Requête AJAX** : Appel à `api-autocomplete.php?search=...`
4. **Tri intelligent** :
   - Les Pokémons qui **commencent** par la recherche s'affichent en premier
   - Séparation avec "Autres résultats"
   - Les Pokémons qui **contiennent** la recherche s'affichent après

### Pages

#### Index.php

- Page d'accueil avec un design épuré
- Barre de recherche principale (similar aux moteurs de recherche)
- Autocomplétion intégrée
- Recherche au clic d'une suggestion ou appui sur Entrée

#### Recherche.php

- Affiche les résultats selon le paramètre GET `?search=`
- Grille responsive de cartes Pokémon
- Chaque carte affiche :
  - Image du Pokémon
  - Nom
  - Type
  - Description courte
  - Génération
- Clic sur une carte pour voir les détails

#### Element.php

- Page détail pour chaque Pokémon
- Affichage complet des informations depuis la base de données
- Image grande du Pokémon
- Description complète
- Type et génération
- Bouton retour

## Base de données

### Table : `pokemons`

| Colonne       | Type         | Description               |
| ------------- | ------------ | ------------------------- |
| `id`          | INT (PK)     | Identifiant unique        |
| `name`        | VARCHAR(100) | Nom du Pokémon (unique)   |
| `type`        | VARCHAR(50)  | Type(s) du Pokémon        |
| `description` | TEXT         | Description détaillée     |
| `generation`  | INT          | Numéro de génération      |
| `image_url`   | VARCHAR(255) | URL de l'image du Pokémon |

**Nombre de Pokémons** : 24 Pokémons pré-insérés (bien plus que les 20 requis)

## Améliorations possibles

- [ ] Pagination des résultats de recherche
- [ ] Filtrage par type de Pokémon
- [ ] Favoris/Bookmarks
- [ ] Historique de recherche
- [ ] Statistiques des Pokémons (attaque, défense, vitesse, etc.)
- [ ] Évolutions des Pokémons
- [ ] Recherche par type/génération
- [ ] Mode sombre

## Navigation au clavier

- **Entrée** : Effectuer la recherche
- **Échap** : Fermer les suggestions (si implémenté)
- **Tab** : Navigation entre les suggestions

## Performance

- **Debounce** : 300ms de délai avant d'envoyer chaque requête AJAX
- **Limite de résultats** : Maximum 10 suggestions affichées
- **Requêtes SQL optimisées** : Utilisation de LIMIT et index sur la colonne `name`

## Support navigateur

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Mobile (iOS Safari, Chrome Android)

## Licence

Ce projet est un exercice pédagogique.

## Auteur

Créé pour l'exercice d'autocomplétion.
