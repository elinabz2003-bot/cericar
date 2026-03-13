<?php
/** @var \app\models\Internaute|null $user */
?>

<h1>Informations de l'internaute</h1>

<?php if ($user === null): ?>

    <p>Aucun internaute trouvé avec ce pseudo.</p>

<?php else: ?>

    <pre>
Pseudo  : <?= htmlspecialchars($user->pseudo) ?>

Nom     : <?= htmlspecialchars($user->nom) ?>

Prénom  : <?= htmlspecialchars($user->prenom) ?>

Mail    : <?= htmlspecialchars($user->mail) ?>

Permis  : <?= $user->permis ? htmlspecialchars($user->permis) : 'Aucun' ?>


Photo  :
    </pre>

    <img src="<?= htmlspecialchars($user->photo) ?>"
         alt="Photo de profil"
         style="max-width:400px; border-radius:10px; margin:10px 0 30px 0;">

    <?php if ($user->hasPermis() && $user->voyagesProposes): ?>
        <h2>Voyages proposés</h2>

        <?php foreach ($user->voyagesProposes as $voyage): ?> 
            <?php
                // Relations hasone unique 
                $trajet = $voyage->trajet0;          // relation vers Trajet
                $marque = $voyage->marquevehicule;  // relation vers MarqueVehicule
                $type   = $voyage->typevehicule;    // relation vers TypeVehicule

                // Préparation des textes 
                if (is_object($trajet)) {
                    $txtDepart   = $trajet->depart;
                    $txtArrivee  = $trajet->arrivee;
                    $txtDistance = $trajet->distance . ' km';
                } else {
                    $txtDepart   = 'non défini';
                    $txtArrivee  = 'non définie';
                    $txtDistance = 'non définie';
                }

                $txtType   = is_object($type)   ? $type->typev     : 'non défini';
                $txtMarque = is_object($marque) ? $marque->marquev : 'non définie';
            ?>

<pre>
Voyage #<?= $voyage->id ?>


Trajet :
    Départ     : <?= htmlspecialchars($txtDepart) ?>

    Arrivée    : <?= htmlspecialchars($txtArrivee) ?>

    Distance   : <?= htmlspecialchars($txtDistance) ?>


Véhicule :
    Type       : <?= htmlspecialchars($txtType) ?>

    Marque     : <?= htmlspecialchars($txtMarque) ?>


Informations :
    Tarif      : <?= htmlspecialchars($voyage->tarif) ?> €/km/personne

    Places     : <?= htmlspecialchars($voyage->nbplacedispo) ?>

    Bagages    : <?= htmlspecialchars($voyage->nbbagage) ?> / personne

    Départ     : <?= htmlspecialchars($voyage->heuredepart) ?> h

    Contraintes: <?= htmlspecialchars($voyage->contraintes) ?>

    tarif :  <?= htmlspecialchars($voyage->tarif * $trajet->distance) ?> €/km/personne



</pre>

        <?php endforeach; ?>

    <?php endif; ?>


    <?php if ($user->reservations): ?>

        <h2>Réservations effectuées</h2>

        <?php foreach ($user->reservations as $reservation): ?>
            <?php
                // Voyage lié à la réservation (relation voyage0 dans Reservation)
                $voyage = $reservation->voyage0;
                $trajet = $voyage ? $voyage->trajet0 : null;
                $conducteurnom = $voyage ? $voyage->conducteur0->nom : null;
                if (is_object($voyage) && is_object($trajet)) {
                    $rTrajet   = $trajet->depart . ' → ' . $trajet->arrivee;
                    $rDistance = $trajet->distance . ' km';
                    $rTarif    = $voyage->tarif . ' €/km/personne';
                    $rHeure    = $voyage->heuredepart . ' h';
                } else {
                    $rTrajet   = 'trajet non défini';
                    $rDistance = 'non définie';
                    $rTarif    = 'non défini';
                    $rHeure    = 'non défini';
                }
            ?>

<pre>
Réservation #<?= $reservation->id ?>


Places réservées :
    <?= htmlspecialchars($reservation->nbplaceresa) ?>

Voyage réservé :
    Trajet     : <?= htmlspecialchars($rTrajet) ?>

    Distance   : <?= htmlspecialchars($rDistance) ?>
    Tarif      : <?= htmlspecialchars($rTarif) ?>

    Départ     : <?= htmlspecialchars($rHeure) ?>

    nom : <?= htmlspecialchars($conducteurnom) ?>


</pre>

        <?php endforeach; ?>

    <?php endif; ?>

<?php endif; ?>
