<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Modal;

Modal::begin([
    'title' => '<h4>Авторизация</h4>',
    'id' => 'login-modal',
]);

?>

<p>Заполните форму, чтобы войти:</p>

<?php $form = ActiveForm::begin([
    'id' => 'login-form',
    'enableAjaxValidation' => true,
    'action' => ['site/ajax-login']
]);
echo $form->field($model, 'email')->textInput()->label("Почта");
echo $form->field($model, 'password')->passwordInput()->label("Пароль");
echo $form->field($model, 'rememberMe')->checkbox()->label("Запомнить меня");
?>

<div>
   Если вы забыли пароль, вы можете <?= Html::a('сбросить его', ['site/request-password-reset']) ?>.
</div>
<div>
    Если у вас нет аккаунта, вы можете <?= Html::a('зарегистрироваться', ['user/create']) ?>.
</div>
<div class="form-group">
    <div class="text-right">

        <?php
        echo Html::button('Отменить', ['class' => 'btn btn-secondary', 'data-dismiss' => 'modal']);
        echo Html::submitButton('Войти', ['class' => 'btn btn-orange', 'name' => 'login-button']);
        ?>

    </div>
</div>

<?php
ActiveForm::end();
Modal::end();
