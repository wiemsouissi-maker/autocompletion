<?php
// api-autocomplete.php - Endpoint API pour les suggestions d'autocomplétion

header('Content-Type: application/json; charset=utf-8');

require_once 'includes/config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (strlen($search) < 1) {
    echo json_encode([
        'startsWith' => [],
        'contains' => []
    ]);
    exit;
}

$suggestions = getAutocompleteSuggestions($search, 10);

echo json_encode($suggestions);
