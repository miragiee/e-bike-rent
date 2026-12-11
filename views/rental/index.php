<?php

use app\models\Rental;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\RentalSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Rentals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crud-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Rental', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); 
    ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'user_id',
                'label' => 'Пользователь',
                'value' => function($model) {
                    return $model->user->email;
                }
            ],
            [
                'attribute' => 'bike_id',
                'label' => 'Велосипед',
                'value' => function ($model) {
                    return $model->bike->name;
                }
            ],
            'start_time',
            'end_time',
            [
                'attribute' => 'status_id',
                'label' => 'Статус',
                'value' => function($model) {
                    return $model->status->status;
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Rental $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>