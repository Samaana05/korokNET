<?php
// controllers/SiteController.php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\User;
use app\models\Application;
use app\models\LoginForm;
use app\models\Review;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['applications', 'create-application', 'logout', 'add-review'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
      // if (Yii::$app->user->isGuest) {
       //     return $this->redirect(['login']);
       // }
        return $this->render('index');
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        //$model->scenario = 'login';

        if ($model->load(Yii::$app->request->post())) {
            $user = User::findOne(['username' => $model->username]);
            if ($user && $user->validatePassword($model->password)) {
                Yii::$app->user->login($user);
                return $this->goBack();
            } else {
                Yii::$app->session->setFlash('error', 'Неверный логин или пароль');
            }
        }

        return $this->render('login', ['model' => $model]);
    }

    public function actionRegister()
    {
        $model = new User();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Регистрация успешна. Теперь войдите.');
            return $this->redirect(['login']);
        }

        return $this->render('register', ['model' => $model]);
    }

    public function actionApplications()
    {
        $applications = Application::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
            
        return $this->render('applications', ['applications' => $applications]);
    }

    public function actionCreateApplication()
    {
        $model = new Application();
        $model->user_id = Yii::$app->user->id;
        $model->status = 'Новая';

        if ($model->load(Yii::$app->request->post())) {
            // Преобразуем дату из формата ДД.ММ.ГГГГ в Y-m-d
            $date = \DateTime::createFromFormat('d.m.Y', $model->start_date);
            if ($date) {
                $model->start_date = $date->format('Y-m-d');
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Заявка успешно отправлена администратору');
                return $this->redirect(['applications']);
            }
        }

        return $this->render('create-application', ['model' => $model]);
    }

    public function actionAddReview($application_id)
    {
        $application = Application::findOne($application_id);
        
        if (!$application || $application->user_id != Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'Доступ запрещен');
            return $this->redirect(['applications']);
        }

        if (!$application->canAddReview()) {
            Yii::$app->session->setFlash('error', 'Отзыв можно оставить только после завершения обучения');
            return $this->redirect(['applications']);
        }

        $review = new Review();
        $review->application_id = $application_id;
        $review->user_id = Yii::$app->user->id;

        if ($review->load(Yii::$app->request->post()) && $review->save()) {
            $application->review_id = $review->id;
            $application->save();
            Yii::$app->session->setFlash('success', 'Спасибо за отзыв!');
            return $this->redirect(['applications']);
        }

        return $this->render('add-review', ['model' => $review, 'application' => $application]);
    }

    public function actionError()
    {
        $exception = Yii::$app->errorHandler->exception;
        if ($exception !== null) {
            return $this->render('error', ['exception' => $exception]);
        }
        return $this->render('error');
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['login']);
    }
}