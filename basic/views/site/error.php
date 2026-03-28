<?php
// views/site/error.php

use yii\helpers\Html;

$this->title = 'Ошибка';
?>

<div class="site-error">
    <h1>Ошибка <?= Html::encode($exception->statusCode) ?></h1>
    
    <div class="alert alert-danger">
        <?= nl2br(Html::encode($message)) ?>
    </div>
    
    <p>
        Произошла ошибка при обработке вашего запроса.
    </p>
    <p>
        Пожалуйста, вернитесь на <a href="/">главную страницу</a>.
    </p>
</div>