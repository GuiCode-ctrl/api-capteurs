<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false;
}

$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

header('Content-Type: application/json; charset=utf-8');
$methode = $_SERVER['REQUEST_METHOD'];

// GET /capteurs : renvoie la liste de tous les capteurs
if ($methode === 'GET' && $chemin === 'capteurs') {
    echo json_encode($capteurs, JSON_UNESCAPED_UNICODE);
    exit;
}

// GET /capteurs/{id} : renvoie un capteur précis ou une erreur 404
if ($methode === 'GET' && preg_match('#^capteurs/(\d+)$#', $chemin, $matches)) {
    $id = (int) $matches[1];
    foreach ($capteurs as $capteur) {
        if ($capteur['id'] === $id) {
            echo json_encode($capteur, JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erreur' => "Capteur $id introuvable"], JSON_UNESCAPED_UNICODE);
    exit;
}

// Route inconnue
http_response_code(404);
echo json_encode(['erreur' => 'Route introuvable'], JSON_UNESCAPED_UNICODE);