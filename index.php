<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/securite.php';

$libelles = ['citadine' => 'Citadine', 'berline' => 'Berline', 'suv' => 'SUV'];
try {
    $vehicules = db()->query('SELECT * FROM vehicules WHERE disponible = TRUE ORDER BY categorie, prix_jour')->fetchAll();
} catch (PDOException $erreur) {
    error_log($erreur->getMessage());
    $vehicules = [];
}
$prixMin = $vehicules ? (int) min(array_column($vehicules, 'prix_jour')) : null;
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Anfa Location — Location de voitures à Casablanca</title>
  <meta name="description" content="Citadines, berlines et SUV à louer à Casablanca<?= $prixMin ? ", dès $prixMin DH par jour" : '' ?>. Retrait à l'aéroport Mohammed V, à Casa-Voyageurs ou en agence.">
  <meta name="theme-color" content="#8C2318">
  <link rel="preload" href="fonts/el-messiri.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="fonts/schibsted-grotesk.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a class="evitement" href="#contenu">Aller au contenu</a>

  <header class="entete">
    <div class="cadre entete__rang">
      <a class="marque" href="index.php">anfa<span>location</span></a>
      <button class="menu-bouton" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
      <nav id="menu" class="menu" aria-label="Navigation principale">
        <a href="#vehicules">Véhicules</a>
        <a href="#route">Destinations</a>
        <a href="#conditions">Conditions</a>
        <a href="#agence">Agence</a>
      </nav>
    </div>
  </header>

  <main id="contenu">
    <section class="ouverture">
      <div class="cadre ouverture__grille">
        <div class="ouverture__texte">
          <h1>Le Maroc commence au bout de vos clés.</h1>
          <p>Citadines, berlines et SUV à louer à Casablanca<?= $prixMin ? ", dès $prixMin DH par jour" : '' ?>.</p>
          <a class="bouton bouton--safran" href="#vehicules">Choisir ma voiture</a>
        </div>
        <div class="ouverture__tableau">
          <div class="arche"><img src="img/kasbah.webp" alt="Les kasbahs ocre d'Aït Benhaddou sous un ciel bleu" fetchpriority="high"></div>
          <img class="ouverture__voiture" src="img/cars/duster.webp" alt="Dacia Duster orange">
        </div>
      </div>
    </section>

    <div class="cadre">
      <form class="recherche" id="recherche" novalidate>
        <label class="champ champ--lieu">
          <span>Lieu de retrait</span>
          <select name="lieu">
            <option value="aeroport">Aéroport Mohammed V</option>
            <option value="gare">Gare Casa-Voyageurs</option>
            <option value="agence">Agence, boulevard d'Anfa</option>
          </select>
        </label>
        <label class="champ">
          <span>Départ</span>
          <input type="date" name="depart" required>
        </label>
        <label class="champ">
          <span>Retour</span>
          <input type="date" name="retour" required>
        </label>
        <button class="bouton" type="submit">Voir les prix</button>
        <p class="recherche__message" role="status"></p>
      </form>
    </div>

    <section class="section cadre" id="vehicules">
      <div class="section__tete">
        <h2>Nos véhicules</h2>
        <div class="filtres" role="group" aria-label="Filtrer par catégorie">
          <button type="button" data-filtre="tous" aria-pressed="true">Tous</button>
          <button type="button" data-filtre="citadine" aria-pressed="false">Citadines</button>
          <button type="button" data-filtre="berline" aria-pressed="false">Berlines</button>
          <button type="button" data-filtre="suv" aria-pressed="false">SUV</button>
        </div>
      </div>
      <div class="flotte">
<?php foreach ($vehicules as $v): ?>
        <article class="voiture" data-id="<?= (int) $v['id'] ?>" data-categorie="<?= e($v['categorie']) ?>" data-prix="<?= (float) $v['prix_jour'] ?>" data-nom="<?= e($v['nom']) ?>">
          <div class="voiture__scene"><img src="<?= e($v['image']) ?>" alt="<?= e($v['nom']) ?>" loading="lazy"></div>
          <div class="voiture__tete">
            <h3><?= e($v['nom']) ?></h3>
            <p class="prix"><strong><?= (float) $v['prix_jour'] ?></strong> DH <span>/ jour</span></p>
          </div>
          <p class="voiture__specs"><?= $libelles[$v['categorie']] ?> · <?= (int) $v['places'] ?> places · <?= e(ucfirst($v['boite'])) ?> · <?= e(ucfirst($v['carburant'])) ?></p>
          <div class="voiture__pied">
            <p class="total" hidden></p>
            <button type="button" class="choisir">Réserver</button>
          </div>
        </article>
<?php endforeach; ?>
<?php if (!$vehicules): ?>
        <p>Le catalogue est momentanément indisponible. Réessayez dans quelques minutes.</p>
<?php endif; ?>
      </div>
    </section>

    <section class="section cadre etapes" aria-labelledby="etapes-titre">
      <h2 id="etapes-titre">Réserver en trois gestes</h2>
      <ol>
        <li><h3>Vos dates</h3><p>Indiquez le lieu de retrait, le départ et le retour.</p></li>
        <li><h3>Votre voiture</h3><p>Le prix total s'affiche sur chaque modèle, avant de choisir.</p></li>
        <li><h3>Vos clés</h3><p>Présentez votre pièce d'identité et votre permis, puis partez.</p></li>
      </ol>
    </section>

    <div class="frise" aria-hidden="true"></div>

    <section class="route" id="route" aria-labelledby="route-titre">
      <div class="cadre">
        <h2 id="route-titre">Depuis Casablanca</h2>
        <p class="route__intro">Choisissez une ville pour voir la distance et le temps de route.</p>
        <ol class="route__ligne">
          <li style="--km:0" class="route__depart"><span>Casablanca</span></li>
          <li style="--km:90"><button type="button" aria-pressed="false" data-km="90" data-duree="1 h 15" data-conseil="Une citadine suffit pour l'aller-retour dans la journée.">Rabat</button></li>
          <li style="--km:240"><button type="button" aria-pressed="true" data-km="240" data-duree="2 h 45" data-conseil="Une berline pour rouler à l'aise sur l'autoroute.">Marrakech</button></li>
          <li style="--km:295"><button type="button" aria-pressed="false" data-km="295" data-duree="3 h 15" data-conseil="Une berline diesel, sobre sur les longs trajets.">Fès</button></li>
          <li style="--km:340"><button type="button" aria-pressed="false" data-km="340" data-duree="3 h 45" data-conseil="Une berline diesel, avec un grand coffre.">Tanger</button></li>
          <li style="--km:460"><button type="button" aria-pressed="false" data-km="460" data-duree="5 h" data-conseil="Un SUV, surtout si vous continuez vers la montagne ou le sud.">Agadir</button></li>
        </ol>
        <div class="route__detail" aria-live="polite">
          <p class="route__chiffre"><strong id="route-km">240</strong> km</p>
          <p class="route__chiffre"><strong id="route-duree">2 h 45</strong> de route</p>
          <p id="route-conseil">Une berline pour rouler à l'aise sur l'autoroute.</p>
        </div>
        <p class="route__note">Distances et durées approximatives, par la route.</p>
      </div>
    </section>

    <section class="section cadre conditions" id="conditions">
      <h2>Avant de réserver</h2>
      <dl>
        <div><dt>Qui peut louer</dt><dd>Toute personne de 21 ans ou plus, avec un permis de conduire depuis au moins un an.</dd></div>
        <div><dt>Documents à présenter</dt><dd>Carte nationale ou passeport, et permis de conduire.</dd></div>
        <div><dt>Ce qui est compris</dt><dd>Kilométrage illimité, assurance et assistance en cas de panne.</dd></div>
        <div><dt>Annulation</dt><dd>Gratuite jusqu'à 48 heures avant le départ.</dd></div>
      </dl>
    </section>

    <section class="section cadre agence" id="agence">
      <h2>Passez nous voir</h2>
      <div class="agence__grille">
        <div><h3>Adresse</h3><p>Boulevard d'Anfa<br>Casablanca</p></div>
        <div><h3>Horaires</h3><p>Du lundi au samedi, de 8 h à 20 h<br>Dimanche, de 9 h à 13 h</p></div>
        <div><h3>Téléphone</h3><p>05 22 00 00 00<br>Numéro fictif, projet d'étude</p></div>
      </div>
    </section>
  </main>

  <footer class="pied">
    <div class="cadre pied__rang">
      <p class="marque">anfa<span>location</span></p>
      <p>Projet d'étude. Agence, prix et coordonnées fictifs.</p>
      <a href="credits.html">Crédits photos</a>
      <a href="connexion.php">Espace agence</a>
    </div>
  </footer>

  <dialog id="reservation" aria-labelledby="reservation-titre">
    <button type="button" class="fermer" aria-label="Fermer">×</button>
    <div class="dialogue__scene"><img id="res-image" src="img/cars/sandero.webp" alt=""></div>
    <div class="dialogue__corps">
      <h2 id="reservation-titre">Réserver</h2>
      <dl class="recap">
        <div><dt>Retrait</dt><dd id="res-lieu"></dd></div>
        <div><dt>Dates</dt><dd id="res-dates"></dd></div>
        <div><dt>Total</dt><dd id="res-total"></dd></div>
      </dl>
      <form id="demande">
        <?= champ_jeton() ?>
        <input type="hidden" name="vehicule_id">
        <label>Nom et prénom<input name="nom" autocomplete="name" maxlength="100" required></label>
        <label>Téléphone<input name="tel" type="tel" autocomplete="tel" required></label>
        <button class="bouton" type="submit">Envoyer la demande</button>
      </form>
      <p class="confirmation" role="status" hidden></p>
    </div>
  </dialog>

  <script src="js/main.js" defer></script>
</body>
</html>
