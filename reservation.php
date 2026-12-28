<?php
// Enregistre une demande de réservation envoyée par la page d'accueil (réponse en JSON)
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/securite.php';
header('Content-Type: application/json; charset=utf-8');

function repondre(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function lire_date(string $texte): ?DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
    return $date && $date->format('Y-m-d') === $texte ? $date : null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') repondre(405, 'Méthode non autorisée.');
if (!jeton_valide()) repondre(403, 'La page a expiré. Rechargez-la puis recommencez.');

$vehiculeId = (int) champ('vehicule_id');
$nom        = champ('nom');
$telephone  = champ('tel');
$lieu       = champ('lieu');
$depart     = lire_date(champ('depart'));
$retour     = lire_date(champ('retour'));

if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100) repondre(422, 'Indiquez votre nom et votre prénom.');
if (!preg_match('/^\+?[0-9 .()-]{8,20}$/', $telephone)) repondre(422, 'Indiquez un numéro de téléphone valide.');
if (!in_array($lieu, ['aeroport', 'gare', 'agence'], true)) repondre(422, 'Choisissez un lieu de retrait.');
if (!$depart || !$retour) repondre(422, 'Indiquez les dates de départ et de retour.');
if ($depart < new DateTimeImmutable('today')) repondre(422, 'La date de départ est passée.');
if ($retour <= $depart) repondre(422, 'Le retour doit être après le départ.');
if ($depart->diff($retour)->days > 90) repondre(422, 'Au-delà de 90 jours, appelez l\'agence.');

try {
    $base = db();
    $base->beginTransaction();

    // FOR UPDATE : deux demandes simultanées pour la même voiture passent l'une après l'autre
    $requete = $base->prepare('SELECT prix_jour FROM vehicules WHERE id = ? AND disponible = TRUE FOR UPDATE');
    $requete->execute([$vehiculeId]);
    $prix = $requete->fetchColumn();
    if ($prix === false) {
        $base->rollBack();
        repondre(404, 'Ce véhicule n\'est plus proposé.');
    }

    $requete = $base->prepare(
        "SELECT COUNT(*) FROM reservations
         WHERE vehicule_id = ? AND statut IN ('en_attente', 'confirmee')
           AND date_depart < ? AND date_retour > ?
         FOR UPDATE"
    );
    $requete->execute([$vehiculeId, $retour->format('Y-m-d'), $depart->format('Y-m-d')]);
    if ($requete->fetchColumn() > 0) {
        $base->rollBack();
        repondre(409, 'Cette voiture est déjà réservée à ces dates. Choisissez d\'autres dates ou un autre modèle.');
    }

    $base->prepare(
        'INSERT INTO reservations (vehicule_id, nom, telephone, lieu, date_depart, date_retour, prix_jour)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    )->execute([$vehiculeId, $nom, $telephone, $lieu, $depart->format('Y-m-d'), $retour->format('Y-m-d'), $prix]);
    $numero = $base->lastInsertId();
    $base->commit();
} catch (PDOException $erreur) {
    error_log($erreur->getMessage());
    repondre(500, 'La demande n\'a pas pu être enregistrée. Réessayez dans quelques minutes.');
}

repondre(201, "Merci $nom. Votre demande n° $numero est enregistrée. L'agence vous appellera pour la confirmer.");
