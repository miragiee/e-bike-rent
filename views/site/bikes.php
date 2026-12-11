<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Bike[] $bikes */

$this->title = 'Велосипеды';
?>

<div class="bikes">
    <?php foreach ($bikes as $index => $bike): ?>
        <?= $this->render('../layouts/_bike', [
            'model' => $bike,
            'index' => $index,
        ]) ?>
    <?php endforeach; ?>
</div>