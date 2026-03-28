<?php
// models/Application.php

namespace app\models;

use yii\db\ActiveRecord;

class Application extends ActiveRecord
{
    public static function tableName()
    {
        return 'application';
    }

    public function rules()
    {
        return [
            [['user_id', 'course_name', 'start_date', 'payment_method'], 'required'],
            ['start_date', 'date', 'format' => 'php:Y-m-d'],
            ['status', 'in', 'range' => ['Новая', 'Идет обучение', 'Обучение завершено']],
            [['course_name'], 'string', 'max' => 255],
            [['payment_method'], 'string', 'max' => 50],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
    
    public function getReview()
    {
        return $this->hasOne(Review::className(), ['id' => 'review_id']);
    }
    
    public function canAddReview()
    {
        return $this->status === 'Обучение завершено' && $this->review_id === null;
    }
}