<?php

use yii\helpers\Html;

$this->title = 'Велосипеды';

?>

<div class="bikes">
    <?php for ($i = 1; $i <= 10; $i++): ?>
        <?= $this->render('../layouts/_bike', [
            'index' => $i,
        ]) ?>
    <?php endfor; ?>
</div>