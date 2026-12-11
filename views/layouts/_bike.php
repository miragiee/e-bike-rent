<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var app\models\Bike $model */
?>

<div class="card" style="width: 21rem;">
    <img class="card-img-top" src="<?= Url::to($model->image ?: 'images/hero.png') ?>" alt="<?= Html::encode($model->name) ?>">
    <div class="card-body">
        <h5 class="card-title"><?= Html::encode($model->name) ?></h5>
        <p class="card-text">
        <div class="bike-type">
            <span>Тип велосипеда:</span>
            <span><?= Html::encode($model->type->type ?? 'Не указан') ?></span>
        </div>
        <div class="bike-status">
            <span>Статус велосипеда:</span>
            <span><?= Html::encode($model->status->status ?? 'Не указан') ?></span>
        </div>
        </p>
        <?= Html::a('Арендовать', ['/rental/create', 'bike_id' => $model->id], ['class' => 'btn btn-orange']) ?>
    </div>
</div>