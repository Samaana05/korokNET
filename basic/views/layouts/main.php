<?php
// views/layouts/main.php

use yii\helpers\Html;
use yii\helpers\Url;

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=yes">
    <title><?= Html::encode($this->title) ?> | Корочки.есть</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php if (!Yii::$app->user->isGuest): ?>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="/">Корочки.есть</a>
            </div>
            <div class="nav-menu">
                <?php if (Yii::$app->user->identity->username == 'Admin'): ?>
                    <a href="<?= Url::to(['admin/applications']) ?>">Панель администратора</a>
                <?php else: ?>
                    <a href="<?= Url::to(['site/applications']) ?>">Мои заявки</a>
                    <a href="<?= Url::to(['site/create-application']) ?>">Новая заявка</a>
                <?php endif; ?>
                <a href="<?= Url::to(['site/logout']) ?>" class="btn-logout">Выйти</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <div class="container">
        <?php if (Yii::$app->session->hasFlash('success')): ?>
            <div class="alert alert-success">
                <?= Yii::$app->session->getFlash('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if (Yii::$app->session->hasFlash('error')): ?>
            <div class="alert alert-danger">
                <?= Yii::$app->session->getFlash('error') ?>
            </div>
        <?php endif; ?>
        
        <?= $content ?>
    </div>
    
    <script src="/js/main.js"></script>
</body>
</html>