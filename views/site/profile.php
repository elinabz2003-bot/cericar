<?php
use yii\helpers\Html;

$this->registerCssFile('@web/css/profile.css', ['depends' => [\app\assets\AppAsset::class]]);

$this->title = "Mes réservations";
?>

<div class="profile-page">
    <h1><?= Html::encode($this->title) ?></h1>


    <?php if (empty($reservations)): ?> <!-- Si aucune réservation dans le tableau $reservations -->
        <div class="empty-state">Aucune réservation pour le moment.</div>
    <?php else: ?> <!-- Sinon (il y a des réservations) -->
        <table>
            <thead>
                <tr>
                    <th>Départ</th>
                    <th>Arrivée</th>
                    <th>Heure</th>
                    <th>Places réservées</th>
                    <th>Coût estimé (€)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $r): ?> <!-- Boucle: pour chaque réservation $r -->
                    <?php
                        $voyage = $r->voyage0; // Récupère l’objet Voyage lié à cette réservation via la relation voyage0
                        $trajet = $voyage ? $voyage->trajet0 : null; // Si $voyage existe, récupère son trajet0, sinon null

                        $cout = 0;
                        if ($voyage && $trajet) {
                            $cout = $trajet->distance * $voyage->tarif * (int)$r->nbplaceresa; // Calcul coût = distance * tarif * nb places
                        }
                    ?>
                    <tr>
                        <td><?= Html::encode($trajet ? $trajet->depart : '-') ?></td> <!-- Affiche le départ si trajet existe, sinon '-' -->
                        <td><?= Html::encode($trajet ? $trajet->arrivee : '-') ?></td> <!-- Affiche l’arrivée si trajet existe, sinon '-' -->
                        <td><?= Html::encode($voyage ? $voyage->heuredepart : '-') ?></td> <!-- Affiche l’heure de départ si voyage existe, sinon '-' -->
                        <td><?= (int)$r->nbplaceresa ?></td>
                        <td><?= Html::encode(number_format($cout, 2, ',', ' ')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
