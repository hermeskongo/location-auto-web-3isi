<?php
// Session, jeton anti-CSRF et accès réservé à l'administrateur
date_default_timezone_set('Africa/Casablanca');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

function jeton(): string
{
    return $_SESSION['jeton'] ??= bin2hex(random_bytes(32));
}

function champ_jeton(): string
{
    return '<input type="hidden" name="jeton" value="' . jeton() . '">';
}

function jeton_valide(): bool
{
    return is_string($_POST['jeton'] ?? null) && hash_equals(jeton(), $_POST['jeton']);
}

// Lit un champ de formulaire comme texte (jamais un tableau)
function champ(string $nom): string
{
    return is_string($_POST[$nom] ?? null) ? trim($_POST[$nom]) : '';
}

// Le rôle est relu dans la base à chaque page
function exiger_admin(): array
{
    if (!empty($_SESSION['client_id'])) {
        $requete = db()->prepare("SELECT id, nom FROM clients WHERE id = ? AND role = 'admin'");
        $requete->execute([$_SESSION['client_id']]);
        if ($admin = $requete->fetch()) {
            return $admin;
        }
    }
    header('Location: ../connexion.php');
    exit;
}
