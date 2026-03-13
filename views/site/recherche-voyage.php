<?php
use yii\helpers\Html;
use yii\helpers\Url;

// Titre de la page
$this->title = 'Rechercher un voyage';
?>

<div class="recherche-voyage-page">

    <!-- Titre affiché-->
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Zone notification  -->
    <div id="notif" style="display:none; margin: 15px 0;"></div>
    <form id="form-recherchex" method="get" action="<?= Url::to(['site/recherche-voyage']) ?>">

        <!-- Champ ville de départ -->
        <p>
            <label>Ville de départ :</label><br>
            <?= Html::dropDownList('depart', $depart, $villesOptions, [
                'prompt' => 'Choisissez une ville de départ',
                'class' => 'form-control',
            ]) ?>
        </p>

        <!-- Champ ville d'arrivée -->
        <p>
            <label>Ville d'arrivée :</label><br>
            <?= Html::dropDownList('arrivee', $arrivee, $villesOptions, [
                'prompt' => 'Choisissez une ville d’arrivée',
                'class' => 'form-control',
            ]) ?>
        </p>

        <!-- Nombre de personnes -->
        <p>
            <label>Nombre de personnes :</label><br>
            <input type="number" name="nb_personnes" min="1" value="<?= (int)$nbPersonnes ?>">
        </p>

        <!-- Bouton recherche -->
        <p>
            <button type="submit">Rechercher</button>
        </p>
    </form>

    <hr>

    <!-- Zone qui sera remplacée par l’AJAX -->
    <div id="content-zone">

        <!-- VOYAGES DIRECTS -->
        <?php if (!empty($voyagesTrouves)): ?>

            <h2>Résultats</h2>

            <!-- Tableau responsive Bootstrap -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <tr>
                        <th>Ville départ</th>
                        <th>Ville arrivée</th>
                        <th>Distance (km)</th>
                        <th>Heure départ</th>
                        <th>Places disponible / total</th>
                        <th>Statut</th>
                        <th>Coût total (€)</th>

                        <th>Contraintes</th>
                        <th>Type véhicule</th>
                        <th>Marque</th>
                        <th>Conducteur</th>

                        <th>Action</th>
                    </tr>

                    <!-- On affiche chaque résultat -->
                    <?php foreach ($voyagesTrouves as $item): ?>
                        <?php
                            // On récupère l'objet Voyage et l'objet Trajet associés
                            $voyage = $item['voyage'];
                            $trajet  = $item['trajet'];

                            // Si "complet" est vrai => pas de place
                            $complet = !empty($item['complet']);

                            // Relations utiles pour afficher les infos 
                            $typeV = $voyage->typevehicule;
                            $marqueV = $voyage->marquevehicule;
                            $cond = $voyage->conducteur0;
                        ?>
                        <tr>
                            <!-- Infos de base du trajet -->
                            <td><?= Html::encode($trajet->depart) ?></td>
                            <td><?= Html::encode($trajet->arrivee) ?></td>
                            <td><?= Html::encode($trajet->distance) ?></td>

                            <!-- Heure de départ du voyage -->
                            <td><?= Html::encode($voyage->heuredepart) ?></td>

                            <!-- Places : disponibles / totales -->
                            <td>
                                <?= Html::encode($item['placesDisponibles']) ?> /
                                <?= Html::encode($item['placesTotales']) ?>
                            </td>

                            <!-- Statut -->
                            <td>
                                <?php if ($complet): ?>
                                    <span class="badge-full">Complet</span>
                                <?php else: ?>
                                    <span class="badge-ok">Disponible</span>
                                <?php endif; ?>
                            </td>

                            <!-- Coût total calculé côté PHP -->
                            <td><?= Html::encode(number_format($item['coutTotal'], 2, ',', ' ')) ?></td>

                            <!-- Contraintes  -->
                            <td><?= Html::encode($voyage->contraintes ?: '-') ?></td>

                            <!-- Type véhicule -->
                            <td><?= Html::encode($typeV ? $typeV->typev : '-') ?></td>

                            <!-- Marque -->
                            <td><?= Html::encode($marqueV ? ($marqueV->marquev ?? $marqueV->nom ?? '-') : '-') ?></td>

                            <!-- Nom/pseudo conducteur -->
                            <td><?= Html::encode($cond ? ($cond->nomprenom ?? $cond->pseudo ?? '-') : '-') ?></td>

                            <!-- Action : réserver -->
                            <td>
                                <!-- Si pas connecté : message -->
                                <?php if (Yii::$app->user->isGuest): ?>
                                    <span class="text-muted">Connectez-vous pour réserver</span>

                                <!-- Si connecté : bouton ou désactivé si complet -->
                                <?php else: ?>
                                    <?php if ($complet): ?>
                                        <button class="btn btn-secondary" disabled>Complet</button>
                                    <?php else: ?>
                                        <?= Html::a('Réserver', ['site/reserver', 'id' => $voyage->id], [
                                            'class' => 'btn btn-primary',
                                            'data' => [
                                                'confirm' => 'Voulez-vous vraiment réserver ce voyage ?',
                                                'method' => 'post',
                                            ],
                                        ]) ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>


        <!--  VOYAGES AVEC CORRESPONDANCE -->
        <?php if (!empty($correspondancesTrouvees)): ?>

            <h2>Résultats avec correspondance</h2>

            <table>
                <tr>
                    <th>Étape</th>
                    <th>Ville départ</th>
                    <th>Ville arrivée</th>
                    <th>Distance (km)</th>
                    <th>Heure départ</th>
                    <th>Places disponible / total</th>

                    <th>Coût (€)</th>
                    <th>Contraintes</th>
                    <th>Type véhicule</th>
                    <th>Marque</th>
                    <th>Conducteur</th>
                    <th>Statut</th>
                </tr>

                <!-- Chaque correspondance = 2 voyages -->
                <?php foreach ($correspondancesTrouvees as $corr): ?>
                    <?php
                        // Voyage et trajet de l'étape 1
                        $voyage1 = $corr['voyage1'];
                        $trajet1  = $corr['trajet1'];

                        // Voyage et trajet de l'étape 2
                        $voyage2 = $corr['voyage2'];
                        $trajet2  = $corr['trajet2'];

                        // Statut global
                        $completCorr = !empty($corr['complet']);

                        // Relations trajet 1
                        $type1 = $voyage1->typevehicule;
                        $marque1 = $voyage1->marquevehicule;
                        $cond1 = $voyage1->conducteur0;

                        // Relations trajet 2
                        $type2 = $voyage2->typevehicule;
                        $marque2 = $voyage2->marquevehicule;
                        $cond2 = $voyage2->conducteur0;

                        // Coût par étape (distance * tarif * nb personnes)
                        $cout1 = $trajet1->distance * $voyage1->tarif * $nbPersonnes;
                        $cout2 = $trajet2->distance * $voyage2->tarif * $nbPersonnes;
                    ?>

                    <!-- trajet1-->
                    <tr>
                        <td>1</td>
                        <td><?= Html::encode($trajet1->depart) ?></td>
                        <td><?= Html::encode($trajet1->arrivee) ?></td>
                        <td><?= Html::encode($trajet1->distance) ?></td>
                        <td><?= Html::encode($voyage1->heuredepart) ?></td>

                        <td>
                            <?= Html::encode($corr['placesDisponibles1']) ?> /
                            <?= Html::encode($corr['placesTotales1']) ?>
                        </td>

                        <td><?= Html::encode(number_format($cout1, 2, ',', ' ')) ?></td>

                        <td><?= Html::encode($voyage1->contraintes ?: '-') ?></td>
                        <td><?= Html::encode($type1 ? $type1->typev : '-') ?></td>
                        <td><?= Html::encode($marque1 ? ($marque1->marquev ?? $marque1->nom ?? '-') : '-') ?></td>
                        <td><?= Html::encode($cond1 ? ($cond1->nomprenom ?? $cond1->pseudo ?? '-') : '-') ?></td>

                        <td>
                            <?php if ($completCorr): ?>
                                <span class="badge-full">Complet</span>
                            <?php else: ?>
                                <span class="badge-ok">Disponible</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!--  trajet2 -->
                    <tr>
                        <td>2</td>
                        <td><?= Html::encode($trajet2->depart) ?></td>
                        <td><?= Html::encode($trajet2->arrivee) ?></td>
                        <td><?= Html::encode($trajet2->distance) ?></td>
                        <td><?= Html::encode($voyage2->heuredepart) ?></td>

                        <td>
                            <?= Html::encode($corr['placesDisponibles2']) ?> /
                            <?= Html::encode($corr['placesTotales2']) ?>
                        </td>

                        <td><?= Html::encode(number_format($cout2, 2, ',', ' ')) ?></td>

                        <td><?= Html::encode($voyage2->contraintes ?: '-') ?></td>
                        <td><?= Html::encode($type2 ? $type2->typev : '-') ?></td>
                        <td><?= Html::encode($marque2 ? ($marque2->marquev ?? $marque2->nom ?? '-') : '-') ?></td>
                        <td><?= Html::encode($cond2 ? ($cond2->nomprenom ?? $cond2->pseudo ?? '-') : '-') ?></td>

                        <td>
                            <?php if ($completCorr): ?>
                                <span class="badge-full">Complet</span>
                            <?php else: ?>
                                <span class="badge-ok">Disponible</span>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="12" style="padding:10px;">
                            <!-- Cout total des 2 étapes -->
                            <strong>Total :</strong>
                            <?= Html::encode(number_format((float)$corr['coutTotal'], 2, ',', ' ')) ?> €
                            &nbsp; | &nbsp;

                            <!-- Ville ou on change de voiture -->
                            <strong>Correspondance :</strong>
                            <?= Html::encode($corr['villeC']) ?>

                            <!-- Si le contrôleur calcule l’heure d’arrive à la villeC -->
                            <?php if (!empty($corr['heureArriveeC'])): ?>
                                &nbsp; | &nbsp;
                                <strong>Arrivée à <?= Html::encode($corr['villeC']) ?> :</strong>
                                <?= Html::encode($corr['heureArriveeC']) ?>
                            <?php endif; ?>

                            <!-- Attente estimée entre les 2 voyages -->
                            <?php if (!empty($corr['attenteEstimee'])): ?>
                                &nbsp; | &nbsp;
                                <strong>Attente estimée :</strong>
                                <?= Html::encode($corr['attenteEstimee']) ?>
                            <?php endif; ?>

                            <!-- Bouton réserver la correspondance -->
                            <div style="margin-top:10px;">
                                <?php if (Yii::$app->user->isGuest): ?>
                                    <span class="text-muted">Connectez-vous pour réserver</span>
                                <?php else: ?>
                                    <?= Html::a('Réserver la correspondance', [
                                        'site/reserver-correspondance',
                                        'id1' => $voyage1->id,
                                        'id2' => $voyage2->id,
                                        'nb'  => (int)$nbPersonnes,
                                    ], [
                                        'class' => 'btn btn-primary',
                                        'data' => [
                                            'confirm' => 'Voulez-vous réserver cette correspondance ?',
                                            'method' => 'post',
                                        ],
                                    ]) ?>
                                <?php endif; ?>
                            </div>

                            <hr>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </table>

        <?php endif; ?>


        <!--  Si aucun résultat  -->
        <?php if (empty($voyagesTrouves) && empty($correspondancesTrouvees) && ($depart !== '' || $arrivee !== '')): ?>
            <p><strong>Aucun voyage disponible</strong></p>
        <?php endif; ?>

    </div>

</div>
