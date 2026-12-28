<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/securite.php';
exiger_admin();

$categories = ['citadine' => 'Citadine', 'berline' => 'Berline', 'suv' => 'SUV'];
$boites     = ['manuelle' => 'Manuelle', 'automatique' => 'Automatique'];
$carburants = ['essence' => 'Essence', 'diesel' => 'Diesel', 'hybride' => 'Hybride'];
$erreur = '';

// Vérifie la photo envoyée et la range dans img/cars sous un nom tiré au hasard
function ranger_photo(array $fichier): ?string
{
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (($fichier['error'] ?? null) !== UPLOAD_ERR_OK || $fichier['size'] > 2 * 1024 * 1024) return null;
    $infos = @getimagesize($fichier['tmp_name']);
    if (!$infos || !isset($types[$infos['mime']])) return null;
    $chemin = 'img/cars/' . bin2hex(random_bytes(8)) . '.' . $types[$infos['mime']];
    return move_uploaded_file($fichier['tmp_name'], __DIR__ . '/../' . $chemin) ? $chemin : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = champ('action');
    $prix = filter_var(champ('prix'), FILTER_VALIDATE_FLOAT, ['options' => ['min_range' => 1, 'max_range' => 100000]]);

    if (!jeton_valide()) {
        $erreur = 'La page a expiré, ou la photo est trop lourde. Recommencez.';
    } elseif ($action === 'retirer' || $action === 'remettre') {
        db()->prepare('UPDATE vehicules SET disponible = ? WHERE id = ?')->execute([(int) ($action === 'remettre'), (int) champ('id')]);
    } elseif ($prix === false) {
        $erreur = 'Indiquez un prix par jour valide.';
    } elseif ($action === 'prix') {
        db()->prepare('UPDATE vehicules SET prix_jour = ? WHERE id = ?')->execute([$prix, (int) champ('id')]);
    } elseif ($action === 'ajouter') {
        $nom = champ('nom');
        $existe = db()->prepare('SELECT COUNT(*) FROM vehicules WHERE nom = ?');
        $existe->execute([$nom]);
        if ($nom === '' || mb_strlen($nom) > 80 || !isset($categories[champ('categorie')], $boites[champ('boite')], $carburants[champ('carburant')])) {
            $erreur = 'Remplissez tous les champs.';
        } elseif ($existe->fetchColumn() > 0) {
            $erreur = 'Un véhicule porte déjà ce nom.';
        } elseif (!($image = ranger_photo($_FILES['photo'] ?? []))) {
            $erreur = 'La photo doit être au format JPG, PNG ou WebP, et peser moins de 2 Mo.';
        } else {
            db()->prepare('INSERT INTO vehicules (nom, categorie, boite, carburant, prix_jour, image) VALUES (?, ?, ?, ?, ?, ?)')
                ->execute([$nom, champ('categorie'), champ('boite'), champ('carburant'), $prix, $image]);
        }
    }
    if (!$erreur) {
        header('Location: vehicules.php');
        exit;
    }
}

$vehicules = db()->query('SELECT * FROM vehicules ORDER BY categorie, prix_jour')->fetchAll();
$titre = 'Véhicules';
require __DIR__ . '/../includes/admin-haut.php';
?>
    <?php if ($erreur): ?><p class="alerte" role="alert"><?= e($erreur) ?></p><?php endif; ?>
    <ul class="liste">
<?php foreach ($vehicules as $v): ?>
      <li class="ligne ligne--vehicule<?= $v['disponible'] ? '' : ' retire' ?>">
        <img src="../<?= e($v['image']) ?>" alt="">
        <div><strong><?= e($v['nom']) ?></strong><span><?= $categories[$v['categorie']] ?> · <?= $boites[$v['boite']] ?> · <?= $carburants[$v['carburant']] ?><?= $v['disponible'] ? '' : ' · retiré du site' ?></span></div>
        <form method="post" class="tarif"><?= champ_jeton() ?><input type="hidden" name="action" value="prix"><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
          <label>DH / jour<input type="number" name="prix" min="1" step="any" value="<?= (float) $v['prix_jour'] ?>" required></label><button>Enregistrer</button></form>
        <form method="post" class="actions"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
          <button name="action" value="<?= $v['disponible'] ? 'retirer' : 'remettre' ?>"><?= $v['disponible'] ? 'Retirer du site' : 'Remettre' ?></button></form>
      </li>
<?php endforeach; ?>
    </ul>

    <h2>Ajouter un véhicule</h2>
    <form method="post" enctype="multipart/form-data" class="ajout">
      <?= champ_jeton() ?><input type="hidden" name="action" value="ajouter">
      <label>Modèle<input name="nom" maxlength="80" required></label>
      <?php foreach (['categorie' => ['Catégorie', $categories], 'boite' => ['Boîte', $boites], 'carburant' => ['Carburant', $carburants]] as $champNom => [$libelle, $choix]): ?>
      <label><?= $libelle ?><select name="<?= $champNom ?>"><?php foreach ($choix as $valeur => $texte): ?><option value="<?= $valeur ?>"><?= $texte ?></option><?php endforeach; ?></select></label>
      <?php endforeach; ?>
      <label>Prix par jour (DH)<input type="number" name="prix" min="1" step="any" required></label>
      <label>Photo (de préférence détourée, 2 Mo au plus)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required></label>
      <button class="bouton">Ajouter le véhicule</button>
    </form>
  </main>
</body>
</html>
