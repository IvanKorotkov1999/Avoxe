<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\AdminController;
use app\modules\lead\models\Lead;

class DashboardController extends AdminController
{
    public function actionIndex(): string
    {
        $since = static fn (int $days) => date('Y-m-d H:i:s', time() - $days * 86400);

        return $this->render('index', [
            'byStatus' => Lead::find()->select('COUNT(*)')->groupBy('Status')->indexBy('Status')->column(),
            'week' => (int) Lead::find()->where(['>=', 'CreatedAt', $since(7)])->count(),
            'month' => (int) Lead::find()->where(['>=', 'CreatedAt', $since(30)])->count(),
            'recent' => Lead::find()->orderBy(['Id' => SORT_DESC])->limit(8)->all(),
        ]);
    }
}
