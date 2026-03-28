<?php
// controllers/AdminController.php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\data\Pagination;
use app\models\Application;
use app\models\User;

class AdminController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity->username === 'Admin';
                        }
                    ],
                ],
            ],
        ];
    }

    public function actionApplications()
    {
        $query = Application::find()->with('user');
        
        // Фильтрация по статусу
        $statusFilter = Yii::$app->request->get('status');
        if ($statusFilter && $statusFilter != 'all') {
            $query->where(['status' => $statusFilter]);
        }
        
        // Фильтрация по пользователю
        $userFilter = Yii::$app->request->get('user_id');
        if ($userFilter) {
            $query->andWhere(['user_id' => $userFilter]);
        }
        
        // Пагинация
        $pagination = new Pagination([
            'defaultPageSize' => 10,
            'totalCount' => $query->count(),
        ]);
        
        $applications = $query->orderBy(['created_at' => SORT_DESC])
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();
        
        // Получаем всех пользователей для фильтра
        $users = User::find()->where(['!=', 'username', 'Admin'])->all();

        // Обновление статуса
        if (Yii::$app->request->post('Application')) {
            $postData = Yii::$app->request->post('Application');
            $app = Application::findOne($postData['id']);
            if ($app && in_array($postData['status'], ['Новая', 'Идет обучение', 'Обучение завершено'])) {
                $app->status = $postData['status'];
                if ($app->save()) {
                    Yii::$app->session->setFlash('success', 'Статус заявки #' . $app->id . ' обновлен на "' . $app->status . '"');
                }
            }
        }

        return $this->render('applications', [
            'applications' => $applications,
            'pagination' => $pagination,
            'users' => $users,
            'statusFilter' => $statusFilter,
            'userFilter' => $userFilter,
        ]);
    }
}