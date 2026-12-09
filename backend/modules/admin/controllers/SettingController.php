<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\AdminController;
use app\modules\setting\models\Setting;
use Yii;
use yii\web\Response;

class SettingController extends AdminController
{
    protected bool $adminOnly = true;

    public const GROUPS = [
        'Contacts' => 'Контакты и мессенджеры',
        'Footer' => 'Подвал сайта',
        'Notifications' => 'Уведомления о заявках',
        'Analytics' => 'Аналитика и вебмастера',
    ];

    public function actionIndex(): string|Response
    {
        $settings = Setting::find()->orderBy('Id')->all();

        if (Yii::$app->request->isPost) {
            $values = (array) Yii::$app->request->post('S', []);
            $now = date('Y-m-d H:i:s');
            foreach ($settings as $setting) {
                if (!array_key_exists($setting->Key, $values) || !is_string($values[$setting->Key])) {
                    continue;
                }
                $value = mb_substr(trim(str_replace("\r\n", "\n", $values[$setting->Key])), 0, 20000);
                if ($value !== (string) $setting->Value) {
                    $setting->updateAttributes(['Value' => $value, 'UpdatedAt' => $now]);
                }
            }
            Yii::$app->settings->flush();
            Yii::$app->cache->flush();
            $this->flash('Настройки сохранены.');

            return $this->redirect(['index']);
        }

        $groups = [];
        foreach ($settings as $setting) {
            $groups[$setting->Group][] = $setting;
        }

        return $this->render('index', ['groups' => $groups]);
    }
}
