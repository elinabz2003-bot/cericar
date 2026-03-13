<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */

// On charge le fichier CSS spécifique à cette page 
$this->registerCssFile('@web/css/proposer-voyage.css', [
    'depends' => [\app\assets\AppAsset::class]
]);

// On charge le fichier JS qui gère l'AJAX 
$this->registerJsFile('@web/js/recherche-voyage.js', [
    'depends' => [\app\assets\AppAsset::class]
]);

// Titre de la page
$this->title = 'Proposer un voyage';
?>

<div class="proposer-voyage-page">
    <!-- Titre affiché sur la page  -->
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Zone de notification  -->
    <div id="notif" class="alert" style="display:none;"></div>

    <p>Remplissez ce formulaire pour proposer un nouveau trajet.</p>

    <!-- Début du formulaire Yii  -->
    <?php $form = ActiveForm::begin(['id' => 'form-proposer-voyage']); ?>

    <div class="form-container">

        <!-- Infos du trajet -->
        <h3>Le Trajet</h3>

        <div class="row">
            <!-- Ville de départ -->
            <div class="col-md-4">
                <div class="form-group">
                    <label>Ville de départ</label>
                    <input type="text" name="depart" class="form-control" required>
                </div>
            </div>

            <!-- Ville d'arrivée -->
            <div class="col-md-4">
                <div class="form-group">
                    <label>Ville d'arrivée</label>
                    <input type="text" name="arrivee" class="form-control" required>
                </div>
            </div>

            <!-- Distance (sert à vérifier/chercher le trajet en base) -->
            <div class="col-md-4">
                <div class="form-group">
                    <label>Distance (km)</label>
                    <input type="number" name="distance" class="form-control" required min="1">
                </div>
            </div>
        </div>

        <hr>

        <!-- Infos du voyage-->
        <h3>Informations du voyage</h3>

        <div class="row">
            <!-- Heure départ -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Heure de départ (0-23)</label>
                    <input type="number" name="heuredepart" class="form-control" required min="0" max="23">
                </div>
            </div>

            <!-- Places disponibles -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre de places disponibles</label>
                    <input type="number" name="nbplacedispo" class="form-control" required min="1">
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tarif au km -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Tarif par km (€)</label>
                    <input type="number" step="0.01" name="tarif" class="form-control" required>
                </div>
            </div>

            <!-- Nombre de bagages -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nombre de bagages autorisés</label>
                    <input type="number" name="nbbagage" class="form-control" required min="0">
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Type de véhicule -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Type de véhicule</label>
                    <select name="idtypev" class="form-control">
                        <option value="1">Citadine</option>
                        <option value="2">Berline compacte</option>
                        <option value="3">Break</option>
                        <option value="4">Routière</option>
                        <option value="5">Monospace</option>
                        <option value="6">SUV</option>
                    </select>
                </div>
            </div>

            <!-- Marque du véhicule -->
            <div class="col-md-6">
                <div class="form-group">
                    <label>Marque</label>
                    <select name="idmarquev" class="form-control">
                        <option value="1">Peugeot</option>
                        <option value="2">Renault</option>
                        <option value="3">BMW</option>
                        <option value="4">Audi</option>
                        <option value="5">Volvo</option>
                        <option value="6">Citroën</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Contraintes  -->
        <div class="form-group">
            <label>Contraintes / Commentaires (Animaux, Fumeur, etc.)</label>
            <textarea name="contraintes" class="form-control"></textarea>
        </div>

        <br>

        <!-- Bouton de validation du formulaire -->
        <div class="form-group">
            <?= Html::submitButton('Publier le voyage', ['class' => 'btn btn-success']) ?>
        </div>

    </div>

    <!-- Fin du formulaire -->
    <?php ActiveForm::end(); ?>
</div>
