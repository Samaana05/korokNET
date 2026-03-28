<?php
// views/admin/applications.php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

$this->title = 'Панель администратора';
?>

<div>
    <h1><?= Html::encode($this->title) ?></h1>
    
    <!-- Фильтры -->
    <div class="filters">
        <form method="get" class="filter-form">
            <div class="filter-group">
                <label>Статус:</label>
                <select name="status">
                    <option value="all">Все</option>
                    <option value="Новая" <?= $statusFilter == 'Новая' ? 'selected' : '' ?>>Новая</option>
                    <option value="Идет обучение" <?= $statusFilter == 'Идет обучение' ? 'selected' : '' ?>>Идет обучение</option>
                    <option value="Обучение завершено" <?= $statusFilter == 'Обучение завершено' ? 'selected' : '' ?>>Обучение завершено</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Пользователь:</label>
                <select name="user_id">
                    <option value="">Все</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user->id ?>" <?= $userFilter == $user->id ? 'selected' : '' ?>>
                            <?= Html::encode($user->full_name) ?> (<?= Html::encode($user->username) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Применить</button>
        </form>
    </div>
    
    <!-- Список заявок -->
    <div class="applications-list">
        <?php foreach ($applications as $app): ?>
            <div class="card admin-card">
                <div class="card-header">
                    Заявка #<?= $app->id ?> от <?= Html::encode($app->user->full_name) ?>
                    (<?= Html::encode($app->user->username) ?>)
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <p><strong>Курс:</strong> <?= Html::encode($app->course_name) ?></p>
                            <p><strong>Дата начала:</strong> <?= Yii::$app->formatter->asDate($app->start_date) ?></p>
                            <p><strong>Способ оплаты:</strong> <?= Html::encode($app->payment_method) ?></p>
                            <p><strong>Телефон:</strong> <?= Html::encode($app->user->phone) ?></p>
                            <p><strong>Email:</strong> <?= Html::encode($app->user->email) ?></p>
                            <p><strong>Дата подачи:</strong> <?= Yii::$app->formatter->asDatetime($app->created_at) ?></p>
                            
                            <?php if ($app->review): ?>
                                <div class="review">
                                    <strong>Отзыв пользователя:</strong>
                                    <p><?= Html::encode($app->review->comment) ?></p>
                                    <small>Оставлен: <?= Yii::$app->formatter->asDatetime($app->review->created_at) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-4">
                            <?php $form = ActiveForm::begin(['action' => ['admin/applications']]); ?>
                            <input type="hidden" name="Application[id]" value="<?= $app->id ?>">
                            <div class="form-group">
                                <label>Изменить статус:</label>
                                <select name="Application[status]" class="form-control">
                                    <option value="Новая" <?= $app->status == 'Новая' ? 'selected' : '' ?>>Новая</option>
                                    <option value="Идет обучение" <?= $app->status == 'Идет обучение' ? 'selected' : '' ?>>Идет обучение</option>
                                    <option value="Обучение завершено" <?= $app->status == 'Обучение завершено' ? 'selected' : '' ?>>Обучение завершено</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">Обновить статус</button>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Пагинация -->
    <?= LinkPager::widget(['pagination' => $pagination]) ?>
</div>