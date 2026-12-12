<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use app\widgets\LoginFormWidget;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column">
    <?php $this->beginBody() ?>
    <?= (Yii::$app->user->isGuest ? LoginFormWidget::widget([]) : ''); ?>
    <header>
        <?php
        NavBar::begin([
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => [
                'class' => 'navbar navbar-expand-xl navbar-light fixed-top header',
            ],
        ]);

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav mx-auto w-60 justify-content-around'],
            'items' => [
                ['label' => 'Главная', 'url' => ['/site/index']],
                ['label' => 'Каталог велосипедов', 'url' => ['/site/bikes']],
                ['label' => 'Заявки', 'url' => ['/rental']]
            ],
        ]);

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav'],
            'items' => !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin() ? [
                [
                    'label' => 'Админ-панель',
                    'url' => ['/admin/index'], 
                ]
            ]
            : []

        ]);

        echo Nav::widget([
            'options' => ['class' => 'navbar-nav'],
            'items' => Yii::$app->user->isGuest
                ? [
                    [
                        'label' => 'Войти',
                        'url' => '#',
                        'linkOptions' => [
                            'class' => 'btn btn-orange',
                            'data-toggle' => 'modal',
                            'data-target' => '#login-modal',
                        ],
                    ],
                ]
                : [
                    [
                        'label' => 'Выбрать велосипед',
                        'url' => ['/site/bikes'],
                        'linkOptions' => [
                            'class' => 'btn btn-orange',
                        ],
                    ],
                    '<li class="nav-item">'
                        . Html::beginForm(['/site/logout'], 'post')
                        . Html::submitButton(
                            'Выйти',
                            ['class' => 'btn btn-logout']
                        )
                        . Html::endForm()
                        . '</li>',
                ],
        ]);


        NavBar::end();
        ?>
    </header>

    <main role="main" class="flex-shrink-0">
        <div class="container">
            <?= Alert::widget() ?>
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
                        <?= Html::encode($message) ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?= $content ?>
        </div>
    </main>

    <footer class="footer py-3 text-muted">
        <div class="container">
            <p class="float-left">
                &copy; Электровелик <?= date('Y') ?>
                <br>100% не скаммерский сайт!!! Без вирусов и регистрации!!!!!!!!!!!!!!
            </p>
            <p class="float-right"><?= Yii::powered() ?></p>
        </div>
    </footer>

    <?php $this->endBody() ?>

    <?php if (Yii::$app->session->hasFlash('showLoginModal')): ?>
        <?php $this->registerJs("$('#login-modal').modal('show');"); ?>
    <?php endif; ?>

</body>

</html>
<?php $this->endPage() ?>