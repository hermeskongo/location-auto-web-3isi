<?php
require __DIR__ . '/../includes/db.php';
require __DIR__ . '/../includes/securite.php';
exiger_admin();

// Changements de statut autorisés
$suites = [
    'en_attente' => ['confirmee' => 'Confirmer', 'annulee' => 'Annuler'],
    'confirmee'  => ['terminee' => 'Terminer', 'annulee' => 'Annuler'],
];
$statuts = ['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'terminee' => 'Terminée', 'annulee' => 'Annulée'];
$lieux = ['aeroport' => 'Aéroport Mohammed V', 'gare' => 'Gare Casa-Voyageurs', 'agence' => "Agence, boulevard d'Anfa"];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && jeton_valide()) {
    $id = (int) champ('id');
    $nouveau = champ('statut');
    foreach ($suites as $actuel => $choix) {
        if (isset($choix[$nouveau])) {
            db()->prepare('UPDATE reservations SET statut = ? WHERE id = ? AND statut = ?')->execute([$nouveau, $id, $actuel]);
        }
    }
    header('Location: index.php');
    exit;
}

$reservations = db()->query(
    "SELECT r.*, v.nom AS vehicule FROM reservations r
     JOIN vehicules v ON v.id = r.vehicule_id
     ORDER BY FIELD(r.statut, 'en_attente', 'confirmee', 'terminee', 'annulee'), r.date_depart, r.id"
)->fetchAll();

$titre = 'Réservations';
require __DIR__ . '/../includes/admin-haut.php';
?>
    <?php if (!$reservations): ?><p class="vide">Aucune réservation pour le moment. Les demandes faites sur le site apparaîtront ici.</p><?php endif; ?>
    <ul class="liste">
<?php foreach ($reservations as $r): ?>
      <li class="ligne">
        <div><strong><?= e($r['nom']) ?></strong><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $r['telephone'])) ?>"><?= e($r['telephone']) ?></a></div>
        <div><strong><?= e($r['vehicule']) ?></strong><span><?= $lieux[$r['lieu']] ?></span></div>
        <div><strong><?= date('d/m/Y', strtotime($r['date_depart'])) ?> → <?= date('d/m/Y', strtotime($r['date_retour'])) ?></strong><span><?= number_format((float) $r['total'], 0, ',', ' ') ?> DH · n° <?= (int) $r['id'] ?></span></div>
        <div class="actions">
          <span class="statut statut--<?= $r['statut'] ?>"><?= $statuts[$r['statut']] ?></span>
          <?php foreach ($suites[$r['statut']] ?? [] as $valeur => $libelle): ?>
          <form method="post"><?= champ_jeton() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button name="statut" value="<?= $valeur ?>"><?= $libelle ?></button></form>
          <?php endforeach; ?>
        </div>
      </li>
<?php endforeach; ?>
    </ul>
  </main>
</body>
</html>
