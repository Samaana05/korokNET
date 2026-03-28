<?php
// views/site/create-application.php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Создание заявки';

$courses = [
    'Основы алгоритмизации и программирования' => 'Основы алгоритмизации и программирования',
    'Основы веб-дизайна' => 'Основы веб-дизайна',
    'Основы проектирования баз данных' => 'Основы проектирования баз данных',
];

$paymentMethods = [
    'наличными' => 'Наличными',
    'переводом по номеру телефона' => 'Переводом по номеру телефона',
];
?>

<div>
    <h1><?= Html::encode($this->title) ?></h1>
    
    <?php $form = ActiveForm::begin(); ?>
    
    <?= $form->field($model, 'course_name')->dropDownList($courses, ['prompt' => 'Выберите курс']) ?>
    
    <?= $form->field($model, 'start_date')->textInput(['placeholder' => 'ДД.ММ.ГГГГ', 'id' => 'start-date']) ?>
    
    <?= $form->field($model, 'payment_method')->dropDownList($paymentMethods, ['prompt' => 'Выберите способ оплаты']) ?>
    
    <div class="form-group">
        <?= Html::submitButton('Отправить заявку', ['class' => 'btn btn-primary']) ?>
    </div>
    
    <?php ActiveForm::end(); ?>
</div>

<?php
$this->registerJs("
    $('#start-date').on('change', function() {
        var value = $(this).val();
        var regex = /^(0[1-9]|[12][0-9]|3[01])\\.(0[1-9]|1[0-2])\\.(19|20)\\d{2}$/;
        if (!regex.test(value)) {
            alert('Дата должна быть в формате ДД.ММ.ГГГГ');
            $(this).val('');
        }
    });
");
?>