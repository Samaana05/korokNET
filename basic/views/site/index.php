<?php
// views/site/index.php

use yii\helpers\Url;

$this->title = 'Главная';
?>

<div>
    <h1>Добро пожаловать на портал "Корочки.есть"!</h1>
    <p>Информационная система для записи на онлайн курсы дополнительного профессионального образования.</p>
    
    <!-- Слайдер -->
    <div class="slider-container">
        <div class="slider">
            <div class="slider-images">
                <img src="/basic/web/images/slide1.jpg" alt="Слайд 1">
                <img src="/basic/web/images/slide2.jpg" alt="Слайд 2">
                <img src="/basic/web/images/slide3.jpg" alt="Слайд 3">
                <img src="/basic/web/images/slide4.jpg" alt="Слайд 4">
            </div>
            <button class="slider-btn prev">‹</button>
            <button class="slider-btn next">›</button>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        <?php if (Yii::$app->user->isGuest): ?>
            <a href="<?= Url::to(['login']) ?>" class="btn btn-primary">Войти в систему</a>
            <a href="<?= Url::to(['register']) ?>" class="btn btn-success">Зарегистрироваться</a>
        <?php else: ?>
            <a href="<?= Url::to(['applications']) ?>" class="btn btn-primary">Мои заявки</a>
            <a href="<?= Url::to(['create-application']) ?>" class="btn btn-success">Создать заявку</a>
        <?php endif; ?>
    </div>
</div>