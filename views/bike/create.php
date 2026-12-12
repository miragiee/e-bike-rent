<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use app\models\BikeType;
use app\models\BikeStatus;

/** @var yii\web\View $this */
/** @var app\models\Bike $model */
/** @var array $types */
/** @var array $statuses */

$this->title = 'Добавить велосипед';
$this->params['breadcrumbs'][] = ['label' => 'Bikes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bike-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'types' => $types,
        'statuses' => $statuses,
    ]) ?>

</div>