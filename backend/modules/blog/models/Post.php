<?php

namespace app\modules\blog\models;

use app\modules\media\models\Media;
use yii\db\ActiveRecord;

class Post extends ActiveRecord
{
    public const TYPE_NEWS = 'News';
    public const TYPE_ARTICLE = 'Article';

    public static function tableName(): string
    {
        return 'Post';
    }

    /** Published posts of one type, newest first. */
    public static function published(string $type): \yii\db\ActiveQuery
    {
        return static::find()
            ->where(['Type' => $type, 'IsPublished' => 1])
            ->andWhere(['or', ['PublishedAt' => null], ['<=', 'PublishedAt', date('Y-m-d H:i:s')]])
            ->orderBy(['PublishedAt' => SORT_DESC, 'Id' => SORT_DESC]);
    }

    public function getCover(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'CoverId']);
    }

    public function getGallery(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PostMedia::class, ['PostId' => 'Id'])->orderBy('SortOrder');
    }

    public function getUrl(): string
    {
        return ($this->Type === self::TYPE_ARTICLE ? '/articles/' : '/blog/') . $this->Slug;
    }

    /** "Опубликовано 08.12.2026 | 12 просмотров" */
    public function getMeta(): array
    {
        $views = (int) $this->Views;
        $mod10 = $views % 10;
        $mod100 = $views % 100;
        $word = $mod10 === 1 && $mod100 !== 11 ? 'просмотр'
            : ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14) ? 'просмотра' : 'просмотров');

        return [
            'Опубликовано ' . date('d.m.Y', strtotime((string) ($this->PublishedAt ?: $this->CreatedAt))),
            $views . ' ' . $word,
        ];
    }

    /** Cover first, then the gallery: [[url, alt], ...]. */
    public function getPhotos(): array
    {
        $photos = [];
        if ($this->cover) {
            $photos[] = [$this->cover->getUrl(), $this->cover->Alt ?: $this->Title];
        }
        foreach ($this->gallery as $item) {
            if ($item->media && (int) $item->MediaId !== (int) $this->CoverId) {
                $photos[] = [$item->media->getUrl(), $item->media->Alt ?: $this->Title];
            }
        }

        return $photos;
    }
}
