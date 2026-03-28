<?php
// views/site/add-review.php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Оставить отзыв';
?>

<div>
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div class="alert alert-info">
        <strong>Курс:</strong> <?= Html::encode($application->course_name) ?><br>
        <strong>Статус:</strong> <?= Html::encode($application->status) ?>
    </div>
    
    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($model, 'comment')->textarea(['rows' => 5, 'placeholder' => 'Поделитесь впечатлениями о курсе...']) ?>
    
    <div class="form-group">
        <?= Html::submitButton('Отправить отзыв', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Отмена', ['applications'], ['class' => 'btn btn-default']) ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>