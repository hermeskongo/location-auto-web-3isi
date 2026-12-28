<?php
require __DIR__ . '/includes/securite.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && jeton_valide()) {
    $_SESSION = [];
    session_destroy();
}
header('Location: connexion.php');
