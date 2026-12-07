<?php

namespace app\modules\lead\services;

use app\modules\lead\models\Lead;
use app\modules\lead\models\LeadFile;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * Validates and stores a lead together with its attachments.
 */
class LeadService
{
    public const MAX_FILES = 5;
    public const MAX_FILE_SIZE = 20 * 1024 * 1024;
    public const EXTENSIONS = ['pdf', 'dwg', 'jpg', 'jpeg', 'png'];

    /** Leads accepted from one IP address within the window below. */
    private const RATE_LIMIT = 5;
    private const RATE_WINDOW_MINUTES = 10;

    /**
     * @param UploadedFile[] $files
     * @return Lead the saved lead, or an unsaved one carrying validation errors
     */
    public function create(array $data, array $files, string $ip, string $userAgent): Lead
    {
        $lead = new Lead();
        $lead->load($data, '');
        $lead->Status = 'New';
        $lead->Ip = $ip;
        $lead->UserAgent = mb_substr($userAgent, 0, 500);
        [$lead->SourceType, $lead->SourceName] = LeadSource::classify(
            (string) $lead->UtmSource,
            (string) $lead->UtmMedium,
            (string) $lead->Referrer
        );

        if (!$lead->validate()) {
            return $lead;
        }
        if (($error = $this->validateFiles($files)) !== null) {
            $lead->addError('files', $error);
            return $lead;
        }
        if ($this->isRateLimited($ip)) {
            $lead->addError('rate', 'Слишком много заявок подряд. Попробуйте чуть позже или позвоните нам.');
            return $lead;
        }

        $transaction = Yii::$app->db->beginTransaction();
        $stored = [];
        try {
            $lead->save(false);
            foreach ($files as $file) {
                $stored[] = $this->storeFile($lead, $file);
            }
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            foreach ($stored as $path) {
                @unlink($path);
            }
            throw $e;
        }

        return $lead;
    }

    /** @param UploadedFile[] $files */
    private function validateFiles(array $files): ?string
    {
        if (count($files) > self::MAX_FILES) {
            return 'Можно прикрепить не более ' . self::MAX_FILES . ' файлов.';
        }
        foreach ($files as $file) {
            if ($file->error !== UPLOAD_ERR_OK || $file->size > self::MAX_FILE_SIZE) {
                return 'Размер файла — до 20 МБ.';
            }
            if (!in_array(strtolower($file->extension), self::EXTENSIONS, true)) {
                return 'Допустимые форматы: PDF, DWG, JPG, PNG.';
            }
        }
        return null;
    }

    /** Attachments are private, so they live outside the web root. */
    private function storeFile(Lead $lead, UploadedFile $file): string
    {
        $relative = date('Y/m') . '/' . Yii::$app->security->generateRandomString(24)
            . '.' . strtolower($file->extension);
        $absolute = Yii::getAlias('@app/storage/leads/' . $relative);
        FileHelper::createDirectory(dirname($absolute));

        if (!$file->saveAs($absolute)) {
            throw new \RuntimeException('Cannot store the uploaded file.');
        }

        $record = new LeadFile([
            'LeadId' => $lead->Id,
            'OriginalName' => mb_substr($file->name, 0, 255),
            'Path' => $relative,
            'MimeType' => (string) FileHelper::getMimeType($absolute),
            'Size' => $file->size,
            'CreatedAt' => date('Y-m-d H:i:s'),
        ]);
        $record->save(false);

        return $absolute;
    }

    private function isRateLimited(string $ip): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::RATE_WINDOW_MINUTES * 60);

        return Lead::find()->where(['Ip' => $ip])->andWhere(['>=', 'CreatedAt', $since])->count() >= self::RATE_LIMIT;
    }
}
