<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

// On charge le CSS spécifique à la page d'inscription
$this->registerCssFile('@web/css/signup.css', [
    'depends' => [\app\assets\AppAsset::class]
]);

// Titre de la page
$this->title = 'Inscription';

$this->params['breadcrumbs'][] = $this->title;
?>

<div class="signup-page">

    <!-- Titre affiché  -->
    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Petit texte d'explication -->
    <p class="description">Veuillez remplir les champs suivants pour vous inscrire :</p>

    <!-- Ligne bootstrap centrée -->
    <div class="row justify-content-center">
        <div class="col-lg-6">

            <!-- Conteneur pour le design -->
            <div class="signup-container">

               
                <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                    <!-- Champ nom + prénom -->
                    <?= $form->field($model, 'nomprenom')
                        ->textInput(['autofocus' => true]) 
                        ->label('Nom et Prénom') ?>

                    <!-- Champ pseudo -->
                    <?= $form->field($model, 'pseudo')->textInput() ?>

                    <!-- Champ email  -->
                    <?= $form->field($model, 'mail')->input('email') ?>

                    <!-- Champ mot de passe -->
                    <?= $form->field($model, 'pass')
                        ->passwordInput()
                        ->label('Mot de passe') ?>

                    <!-- Champ permis (optionnel) -->
                    <?= $form->field($model, 'permis')
                        ->textInput()
                        ->label('Numéro de permis (Optionnel)') ?>
                    
                    <!-- Champ URL photo de profil (optionnel) -->
                    <?= $form->field($model, 'photoprofil')
                        ->textInput()
                        ->label('URL de la photo de profil (Optionnel)') ?>

                    <!-- Bouton envoyer -->
                    <div class="form-group">
                        <?= Html::submitButton(
                            'S\'inscrire',
                            [
                                'class' => 'btn btn-primary',
                                'name' => 'signup-button'
                            ]
                        ) ?>
                    </div>

                <!-- Fin du formulaire -->
                <?php ActiveForm::end(); ?>

            </div>
        </div>
    </div>
</div>
