<?php

namespace app\modules\admin\components;

use app\modules\media\models\Media;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * Stores images uploaded in the CMS into web/uploads and registers them in the Media table.
 * Photos are re-encoded to WebP and limited in size, so a 20 MB camera shot never reaches visitors.
 */
class Uploader
{
    public const MAX_SIZE = 15 * 1024 * 1024;
    private const MAX_SIDE = 2560;
    private const TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

    /** @throws \DomainException with a message for the editor */
    public static function image(UploadedFile $file, string $alt = ''): Media
    {
        if ($file->error !== UPLOAD_ERR_OK) {
            throw new \DomainException('Файл не загрузился. Возможно, он больше допустимого размера.');
        }
        if ($file->size > self::MAX_SIZE) {
            throw new \DomainException('Размер изображения — до 15 МБ.');
        }
        $info = @getimagesize($file->tempName);
        if ($info === false || !isset(self::TYPES[$info[2]])) {
            throw new \DomainException('Допустимые форматы изображений: JPG, PNG, WebP.');
        }
        [$width, $height, $type] = $info;

        $relative = '/uploads/' . date('Y/m') . '/' . Yii::$app->security->generateRandomString(20);
        $relative = strtr($relative, ['_' => 'a', '-' => 'b']);
        $directory = Yii::getAlias('@uploads') . '/' . date('Y/m');
        FileHelper::createDirectory($directory);
        $base = Yii::getAlias('@uploads') . substr($relative, strlen('/uploads'));

        $converted = self::toWebp($file->tempName, $type, $width, $height, $base . '.webp');
        if ($converted !== null) {
            [$width, $height] = $converted;
            $relative .= '.webp';
            $mime = 'image/webp';
        } else {
            $relative .= '.' . self::TYPES[$type];
            $mime = image_type_to_mime_type($type);
            if (!$file->saveAs($base . '.' . self::TYPES[$type])) {
                throw new \DomainException('Не удалось сохранить файл на сервере.');
            }
        }

        $media = new Media([
            'Type' => 'Image',
            'OriginalName' => mb_substr($file->name, 0, 255),
            'Path' => $relative,
            'MimeType' => $mime,
            'Size' => (int) filesize(Yii::getAlias('@uploads') . substr($relative, strlen('/uploads'))),
            'Width' => $width,
            'Height' => $height,
            'Alt' => mb_substr($alt, 0, 255),
            'CreatedAt' => date('Y-m-d H:i:s'),
        ]);
        $media->save(false);

        return $media;
    }

    /** @return int[]|null new [width, height], or null when GD cannot do the job */
    private static function toWebp(string $source, int $type, int $width, int $height, string $target): ?array
    {
        if (!function_exists('imagewebp')) {
            return null;
        }
        // Decoding needs ~5 bytes per pixel; skip huge pictures rather than run out of memory.
        if ($width * $height > 40_000_000) {
            return null;
        }
        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
            IMAGETYPE_PNG => @imagecreatefrompng($source),
            IMAGETYPE_WEBP => @imagecreatefromwebp($source),
            default => false,
        };
        if (!$image) {
            return null;
        }

        $scale = min(1, self::MAX_SIDE / max($width, $height));
        if ($scale < 1) {
            $newWidth = (int) round($width * $scale);
            $newHeight = (int) round($height * $scale);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
            [$width, $height] = [$newWidth, $newHeight];
        } else {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $ok = imagewebp($image, $target, 84);
        imagedestroy($image);

        return $ok ? [$width, $height] : null;
    }
}
