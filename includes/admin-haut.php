<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($titre) ?> — Anfa Location</title>
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin">
  <header class="barre">
    <div class="cadre">
      <a class="marque" href="../index.php">anfa<span>location</span></a>
      <nav aria-label="Administration">
        <a href="index.php" <?= $titre === 'Réservations' ? 'aria-current="page"' : '' ?>>Réservations</a>
        <a href="vehicules.php" <?= $titre === 'Véhicules' ? 'aria-current="page"' : '' ?>>Véhicules</a>
        <form method="post" action="../deconnexion.php"><?= champ_jeton() ?><button type="submit">Se déconnecter</button></form>
      </nav>
    </div>
  </header>
  <main class="cadre">
    <h1><?= e($titre) ?></h1>
