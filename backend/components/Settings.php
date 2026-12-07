<?php

namespace app\components;

use app\modules\setting\models\Setting;
use Yii;
use yii\base\Component;

/**
 * Site-wide settings edited in the CMS (contacts, messengers, requisites...).
 * Usage: Yii::$app->settings->get('Phone').
 */
class Settings extends Component
{
    private const CACHE_KEY = 'settings.all';

    private ?array $values = null;

    public function get(string $key, string $default = ''): string
    {
        $value = $this->all()[$key] ?? null;
        return $value === null || $value === '' ? $default : $value;
    }

    public function all(): array
    {
        if ($this->values === null) {
            $this->values = Yii::$app->cache->getOrSet(self::CACHE_KEY, static function () {
                return Setting::find()->select(['Value', 'Key'])->indexBy('Key')->column();
            }, 3600);
        }
        return $this->values;
    }

    public function flush(): void
    {
        $this->values = null;
        Yii::$app->cache->delete(self::CACHE_KEY);
    }
}
