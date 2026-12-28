<?php
// Connexion à MySQL. Les valeurs par défaut sont celles d'une installation locale ;
// en ligne, définir les variables d'environnement DB_HOST, DB_NAME, DB_USER et DB_PASS.
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $hote = getenv('DB_HOST') ?: '127.0.0.1';
        $base = getenv('DB_NAME') ?: 'anfa_location';
        $pdo = new PDO(
            "mysql:host=$hote;dbname=$base;charset=utf8mb4",
            getenv('DB_USER') ?: 'root',
            getenv('DB_PASS') ?: '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return $pdo;
}

// Échappe un texte avant de l'écrire dans la page
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES, 'UTF-8');
}
