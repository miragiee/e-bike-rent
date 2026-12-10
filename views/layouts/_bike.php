<?php
use yii\helpers\Url;
?>

<div class="card" style="width: 21rem;">
    <img class="card-img-top" src="<?= Url::to('@web/images/hero.png') ?>" alt="Card image cap">
    <div class="card-body">
        <h5 class="card-title">Название велика</h5>
        <p class="card-text">
        <div class="bike-type">
            <span>Тип велосипеда:</span>
            <span>type</span>
        </div>
        <div class="bike-status">
            <span>Статус велосипеда:</span>
            <span>status</span>
        </div>
        </p>
        <a href="#" class="btn btn-orange">Подробнее</a>
    </div>
</div>