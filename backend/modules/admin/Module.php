<?php

namespace app\modules\admin;

/**
 * CMS of the site: /admin.
 */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\admin\controllers';
    public $defaultRoute = 'dashboard';
}
