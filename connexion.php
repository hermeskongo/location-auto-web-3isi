<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/securite.php';

$erreur = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = champ('email');
    if (!jeton_valide()) {
        $erreur = 'La page a expiré. Recommencez.';
    } else {
        $requete = db()->prepare("SELECT id, mot_de_passe FROM clients WHERE email = ? AND role = 'admin'");
        $requete->execute([$email]);
        $compte = $requete->fetch();
        if ($compte && password_verify($_POST['mot_de_passe'] ?? '', $compte['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION = ['client_id' => $compte['id']];
            header('Location: admin/index.php');
            exit;
        }
        sleep(1); // ralentit les essais en série
        $erreur = 'E-mail ou mot de passe incorrect.';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Connexion — Anfa Location</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body class="connexion">
  <main class="carte">
    <a class="marque" href="index.php">anfa<span>location</span></a>
    <h1>Espace agence</h1>
    <?php if ($erreur): ?><p class="alerte" role="alert"><?= e($erreur) ?></p><?php endif; ?>
    <form method="post">
      <?= champ_jeton() ?>
      <label>E-mail<input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required></label>
      <label>Mot de passe<input type="password" name="mot_de_passe" autocomplete="current-password" required></label>
      <button class="bouton" type="submit">Se connecter</button>
    </form>
    <a href="index.php">Retour au site</a>
  </main>
</body>
</html>
