<?php
// views/site/register.php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>

<div class="auth-form">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($model, 'username')->textInput(['maxlength' => true])->hint('Только латиница и цифры, не менее 6 символов') ?>
    
    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true])->hint('Не менее 8 символов') ?>
    
    <?= $form->field($model, 'full_name')->textInput(['maxlength' => true])->hint('Только кириллица и пробелы') ?>
    
    <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->hint('Формат: 8(XXX)XXX-XX-XX') ?>
    
    <?= $form->field($model, 'email')->textInput(['maxlength' => true])->hint('Пример: user@example.com') ?>
    
    <div class="form-group">
        <?= Html::submitButton('Создать пользователя', ['class' => 'btn btn-success']) ?>
    </div>
    
    <p>Уже зарегистрированы? <?= Html::a('Войти', ['login']) ?></p>
    
    <?php ActiveForm::end(); ?>
</div>