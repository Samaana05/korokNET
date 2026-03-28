<?php
// views/site/applications.php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Мои заявки';
?>

<div>
    <h1><?= Html::encode($this->title) ?></h1>
    
    <div style="margin-bottom: 20px;">
        <?= Html::a('+ Создать новую заявку', ['create-application'], ['class' => 'btn btn-success']) ?>
    </div>
    
    <?php if (empty($applications)): ?>
        <div class="alert alert-info">
            У вас пока нет заявок. Создайте первую заявку на обучение!
        </div>
    <?php else: ?>
        <div class="applications-list">
            <?php foreach ($applications as $app): ?>
                <div class="card">
                    <div class="card-header">
                        <strong>Курс:</strong> <?= Html::encode($app->course_name) ?>
                        <span class="badge badge-<?= 
                            $app->status == 'Новая' ? 'warning' : 
                            ($app->status == 'Идет обучение' ? 'info' : 'success') 
                        ?>">
                            <?= Html::encode($app->status) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <p><strong>Дата начала:</strong> <?= Yii::$app->formatter->asDate($app->start_date) ?></p>
                        <p><strong>Способ оплаты:</strong> <?= Html::encode($app->payment_method) ?></p>
                        <p><strong>Дата подачи:</strong> <?= Yii::$app->formatter->asDatetime($app->created_at) ?></p>
                        
                        <?php if ($app->review): ?>
                            <div class="review">
                                <strong>Ваш отзыв:</strong>
                                <p><?= Html::encode($app->review->comment) ?></p>
                                <small>Оставлен: <?= Yii::$app->formatter->asDatetime($app->review->created_at) ?></small>
                            </div>
                        <?php elseif ($app->canAddReview()): ?>
                            <?= Html::a('Оставить отзыв', ['add-review', 'application_id' => $app->id], ['class' => 'btn btn-outline']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>