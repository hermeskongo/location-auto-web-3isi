<?php
// Crée le compte administrateur (ou change son mot de passe).
// Dans le terminal, depuis le dossier du projet : php outils/creer-admin.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../includes/db.php';

function demander(string $question, bool $cache = false): string
{
    echo $question;
    if ($cache) shell_exec('stty -echo');
    $reponse = trim((string) fgets(STDIN));
    if ($cache) { shell_exec('stty echo'); echo PHP_EOL; }
    return $reponse;
}

$nom = demander('Votre nom : ');
$email = demander('Votre e-mail : ');
$motDePasse = demander('Mot de passe (8 caractères au moins, rien ne s\'affiche) : ', true);

if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($motDePasse) < 8) {
    exit("Nom, e-mail ou mot de passe non valide. Rien n'a été enregistré.\n");
}

db()->prepare(
    "INSERT INTO clients (nom, email, telephone, mot_de_passe, role) VALUES (?, ?, '', ?, 'admin') AS n
     ON DUPLICATE KEY UPDATE nom = n.nom, mot_de_passe = n.mot_de_passe, role = 'admin'"
)->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);

echo "Compte prêt. Connectez-vous sur la page connexion.php\n";
