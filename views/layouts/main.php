<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100 app-body">
<?php $this->beginBody() ?>

<header id="header">
<?php
NavBar::begin([
    'brandLabel' => '<span class="brand-logo">CERIcar</span>',
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar navbar-expand-lg cericar-navbar fixed-top'],
    'containerOptions' => ['class' => 'container'],
    'collapseOptions' => ['class' => 'collapse navbar-collapse', 'id' => 'mainNavbar'],
    'togglerOptions' => ['class' => 'navbar-toggler', 'data-bs-target' => '#mainNavbar'],
]);

$items = [
    ['label' => 'Accueil', 'url' => ['/site/index']],
    ['label' => 'Recherche voyage', 'url' => ['/site/recherche-voyage']],
];

if (Yii::$app->user->isGuest) {
    $items[] = ['label' => 'Inscription', 'url' => ['/site/signup']];
    $items[] = ['label' => 'Connexion', 'url' => ['/site/login']];
} else {
    $items[] = ['label' => 'Proposer un voyage', 'url' => ['/site/proposer-voyage']];
    $items[] = ['label' => 'Profil', 'url' => ['/site/profil']];
    $items[] =
        '<li class="nav-item logout-item">'
        . Html::beginForm(['/site/logout'], 'post')
        . Html::submitButton(
            'Déconnexion (' . Html::encode(Yii::$app->user->identity->username) . ')',
            ['class' => 'nav-link btn btn-link logout-btn']
        )
        . Html::endForm()
        . '</li>';
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto align-items-lg-center'],
    'items' => $items,
    'encodeLabels' => false,
]);

NavBar::end();
?>
</header>

<main id="main" class="flex-shrink-0 main-content" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <div class="breadcrumbs-wrap">
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            </div>
        <?php endif; ?>

        <?= Alert::widget() ?>

        <div id="notif" class="alert" style="display:none;"></div>

        <div id="content-zone">
            <?= $content ?>
        </div>
    </div>
</main>

<footer id="footer" class="site-footer mt-auto">
    <div class="container">
        <div class="row align-items-center text-muted">
            <div class="col-md-6 text-center text-md-start">
                &copy; CERIcar <?= date('Y') ?>
            </div>
            <div class="col-md-6 text-center text-md-end">
                Plateforme de covoiturage universitaire
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>