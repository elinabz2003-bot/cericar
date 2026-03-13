<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'CERIcar';
?>

<div class="site-index cericar-home">

    <section class="hero-section">
        <div class="hero-card">
            <div class="hero-badge">Plateforme de covoiturage universitaire</div>

            <h1 class="hero-title">
                Bienvenue sur <span>CERIcar</span>
            </h1>

            <p class="hero-subtitle">
                Trouvez un trajet, proposez un voyage et simplifiez vos déplacements
                entre étudiants grâce à une plateforme claire, rapide et pratique.
            </p>

            <div class="hero-actions">
                <?= Html::a('Rechercher un voyage', ['/site/recherche-voyage'], ['class' => 'btn btn-primary hero-btn']) ?>

                <?php if (Yii::$app->user->isGuest): ?>
                    <?= Html::a('Créer un compte', ['/site/signup'], ['class' => 'btn btn-outline-primary hero-btn-outline']) ?>
                <?php else: ?>
                    <?= Html::a('Proposer un voyage', ['/site/proposer-voyage'], ['class' => 'btn btn-outline-primary hero-btn-outline']) ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="home-features">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">🚗</div>
                    <h2>Rechercher un trajet</h2>
                    <p>
                        Consultez rapidement les voyages disponibles selon votre ville de départ,
                        votre destination et le nombre de places souhaitées.
                    </p>
                    <?= Html::a('Voir les trajets', ['/site/recherche-voyage'], ['class' => 'feature-link']) ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">🧑‍🤝‍🧑</div>
                    <h2>Partager ses déplacements</h2>
                    <p>
                        Les conducteurs peuvent publier un voyage, préciser les contraintes,
                        les places disponibles, le tarif et les informations du véhicule.
                    </p>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('S’inscrire', ['/site/signup'], ['class' => 'feature-link']) ?>
                    <?php else: ?>
                        <?= Html::a('Publier un voyage', ['/site/proposer-voyage'], ['class' => 'feature-link']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">📍</div>
                    <h2>Gérer ses réservations</h2>
                    <p>
                        Retrouvez facilement vos réservations, consultez vos trajets
                        et suivez vos déplacements depuis votre espace personnel.
                    </p>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('Se connecter', ['/site/login'], ['class' => 'feature-link']) ?>
                    <?php else: ?>
                        <?= Html::a('Voir mon profil', ['/site/profil'], ['class' => 'feature-link']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-info">
        <div class="info-card">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2>Une application pensée pour le covoiturage étudiant</h2>
                    <p>
                        CERIcar a pour objectif de rendre les trajets plus simples, plus économiques
                        et plus accessibles. L’application permet de mettre en relation des conducteurs
                        et des passagers autour d’un système clair de recherche, de réservation
                        et de proposition de voyages.
                    </p>
                    <p>
                        L’interface a été conçue pour rester lisible, moderne et agréable à utiliser,
                        aussi bien sur ordinateur que sur mobile.
                    </p>
                </div>

                <div class="col-lg-5">
                    <div class="mini-stats">
                        <div class="mini-stat">
                            <span class="mini-stat-number">Simple</span>
                            <span class="mini-stat-label">Recherche rapide</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-number">Pratique</span>
                            <span class="mini-stat-label">Réservation fluide</span>
                        </div>
                        <div class="mini-stat">
                            <span class="mini-stat-number">Étudiant</span>
                            <span class="mini-stat-label">Pensé pour le campus</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>