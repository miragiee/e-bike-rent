<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $roles */
?>

<div class="user-form">
    <?php $form = ActiveForm::begin(); ?>

    <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()): ?>
        <?= $form->field($model, 'role_id')->dropDownList($roles, ['prompt' => 'Выберите роль'])->label('Роль') ?>
    <?php endif; ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->label('Введите почту') ?>

    <?= $form->field($model, 'password')->textInput(['maxlength' => true])->label('Введите пароль') ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->label('Введите номер телефона') ?>

    <div class="form-group">
        <?= Html::submitButton('Создать аккаунт', ['class' => 'btn btn-orange']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>