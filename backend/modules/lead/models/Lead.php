<?php

namespace app\modules\lead\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * A request sent from one of the site forms.
 */
class Lead extends ActiveRecord
{
    public const FORM_TYPES = ['Callback', 'Estimate', 'Quote', 'Service', 'Product', 'Partnership', 'Showroom', 'Feedback'];
    public const STATUSES = ['New', 'InProgress', 'Done', 'Cancelled'];

    public static function tableName(): string
    {
        return 'Lead';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'CreatedAt',
                'updatedAtAttribute' => 'UpdatedAt',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['Name', 'Phone', 'Email', 'Company', 'Direction', 'Message', 'PageUrl', 'PageTitle',
                'UtmSource', 'UtmMedium', 'UtmCampaign', 'UtmTerm', 'UtmContent', 'Referrer'], 'trim'],
            [['FormType', 'Name', 'Phone'], 'required', 'message' => 'Заполните поле.'],
            ['FormType', 'in', 'range' => self::FORM_TYPES],
            ['Name', 'string', 'min' => 2, 'max' => 190, 'tooShort' => 'Укажите, как к вам обращаться.'],
            ['Phone', 'match', 'pattern' => '/^\+7 \d{3} \d{3}-\d{2}-\d{2}$/', 'message' => 'Введите номер телефона полностью.'],
            ['Email', 'email', 'message' => 'Проверьте адрес электронной почты.'],
            [['Email', 'Company', 'Direction', 'UtmSource', 'UtmMedium', 'UtmCampaign', 'UtmTerm', 'UtmContent'], 'string', 'max' => 190],
            ['PageTitle', 'string', 'max' => 255],
            [['PageUrl', 'Referrer'], 'string', 'max' => 500],
            ['Message', 'string', 'max' => 5000],
            [['ServiceId', 'ProductId', 'ProductFinishId'], 'integer'],
            ['IsConsentGiven', 'compare', 'compareValue' => 1, 'operator' => '==',
                'message' => 'Нужно согласие на обработку персональных данных.'],
        ];
    }

    public function getFiles(): \yii\db\ActiveQuery
    {
        return $this->hasMany(LeadFile::class, ['LeadId' => 'Id']);
    }
}
