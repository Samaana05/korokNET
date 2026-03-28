<?php
// models/User.php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public function rules()
{
    return [
        [['username', 'password', 'full_name', 'phone', 'email'], 'required'],
        ['username', 'match', 'pattern' => '/^[a-zA-Z0-9]{6,}$/', 'message' => 'Логин должен содержать минимум 6 символов латиницы и цифр'],
        ['password', 'string', 'min' => 8],
        ['full_name', 'string', 'min' => 2, 'max' => 255, 'message' => 'ФИО должно содержать от 2 до 255 символов'],
        ['phone', 'match', 'pattern' => '/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', 'message' => 'Телефон должен быть в формате 8(XXX)XXX-XX-XX'],
        ['email', 'email'],
        ['username', 'unique'],
        ['email', 'unique'],
    ];
}

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return false;
    }

    public function validatePassword($password)
    {
        return \Yii::$app->security->validatePassword($password, $this->password);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord) {
                $this->password = \Yii::$app->security->generatePasswordHash($this->password);
            }
            return true;
        }
        return false;
    }
    
    public function getApplications()
    {
        return $this->hasMany(Application::className(), ['user_id' => 'id']);
    }
}