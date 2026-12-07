<?php

namespace app\modules\admin\components;

use app\modules\media\models\Media;
use yii\helpers\Html;

/**
 * Renders form fields of the CMS from a short declarative description:
 *
 *   'Name' => ['label' => 'Название', 'type' => 'text', 'required' => true, 'max' => 190, 'hint' => '...']
 *
 * Types: text, textarea, number, bool, select (with 'options'), date, image, password.
 */
class Form
{
    public static function field(string $attribute, array $def, mixed $value, ?string $error = null): string
    {
        $type = $def['type'] ?? 'text';
        $name = "F[$attribute]";
        $id = 'f-' . strtolower($attribute);
        $label = Html::encode($def['label'] ?? $attribute) . (!empty($def['required']) ? ' <i>*</i>' : '');
        $hint = isset($def['hint']) ? '<p class="hint">' . Html::encode($def['hint']) . '</p>' : '';
        $errorHtml = $error ? '<p class="error">' . Html::encode($error) . '</p>' : '';
        $class = 'field' . ($error ? ' field--error' : '') . (!empty($def['wide']) ? ' field--wide' : '');

        if ($type === 'bool') {
            return '<div class="' . $class . ' field--check"><label>'
                . Html::hiddenInput($name, '0')
                . Html::checkbox($name, (bool) $value, ['value' => '1', 'id' => $id])
                . ' <span>' . Html::encode($def['label'] ?? $attribute) . '</span></label>' . $hint . $errorHtml . '</div>';
        }

        $options = ['id' => $id, 'class' => 'input'];
        if (isset($def['max'])) {
            $options['maxlength'] = $def['max'];
        }
        if (isset($def['placeholder'])) {
            $options['placeholder'] = $def['placeholder'];
        }

        $control = match ($type) {
            'textarea' => Html::textarea($name, (string) $value, $options + ['rows' => $def['rows'] ?? 4]),
            'number' => Html::input('number', $name, $value, $options),
            'date' => Html::input('date', $name, $value ? substr((string) $value, 0, 10) : '', $options),
            'select' => Html::dropDownList($name, $value, $def['options'] ?? [], $options),
            'password' => Html::passwordInput($name, '', $options + ['autocomplete' => 'new-password']),
            'image' => self::image($attribute, $value, $id),
            default => Html::textInput($name, (string) $value, $options),
        };

        return '<div class="' . $class . '"><label for="' . $id . '">' . $label . '</label>'
            . $control . $hint . $errorHtml . '</div>';
    }

    private static function image(string $attribute, mixed $mediaId, string $id): string
    {
        $media = $mediaId ? Media::findOne((int) $mediaId) : null;
        $html = '<div class="image-field">';
        if ($media) {
            $html .= '<a href="' . Html::encode($media->getUrl()) . '" target="_blank" rel="noopener">'
                . '<img src="' . Html::encode($media->getUrl()) . '" alt=""></a>';
        }
        $html .= '<div>' . Html::fileInput("F_$attribute", null, ['id' => $id, 'accept' => 'image/jpeg,image/png,image/webp']);
        if ($media) {
            $html .= '<label class="inline">' . Html::checkbox("Remove[$attribute]", false, ['value' => '1'])
                . ' убрать изображение</label>';
        }

        return $html . '</div></div>';
    }
}
