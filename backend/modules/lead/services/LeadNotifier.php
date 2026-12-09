<?php

namespace app\modules\lead\services;

use app\modules\lead\models\Lead;
use Yii;

/**
 * Tells the managers about a new lead: e-mail, Telegram bot and Max bot.
 *
 * Recipients and bot tokens are site settings (group "Notifications"). A channel
 * without settings is skipped; a failing channel never breaks the lead itself.
 */
class LeadNotifier
{
    private const TIMEOUT = 5;

    private const FORM_LABELS = [
        'Callback' => 'Обратный звонок',
        'Estimate' => 'Предрасчёт проекта',
        'Quote' => 'Коммерческое предложение',
        'Service' => 'Заявка на услугу',
        'Product' => 'Заявка на модель',
        'Partnership' => 'Сотрудничество',
        'Showroom' => 'Визит в шоурум',
        'Feedback' => 'Обратная связь',
    ];
    private const SOURCE_LABELS = [
        'Ads' => 'реклама',
        'Search' => 'поиск',
        'Referral' => 'переход с сайта',
        'Direct' => 'прямой заход',
    ];

    public function notify(Lead $lead): void
    {
        $settings = Yii::$app->settings;
        $subject = 'Заявка №' . $lead->Id . ': ' . (self::FORM_LABELS[$lead->FormType] ?? $lead->FormType);
        $text = $this->buildText($lead);

        $channels = [
            'email' => fn () => $this->sendEmail($this->list($settings->get('LeadEmails')), $subject, $text),
            'telegram' => fn () => $this->sendTelegram(
                $settings->get('TelegramBotToken'),
                $this->list($settings->get('TelegramChatIds')),
                $subject . "\n\n" . $text
            ),
            'max' => fn () => $this->sendMax(
                $settings->get('MaxBotToken'),
                $this->list($settings->get('MaxChatIds')),
                $subject . "\n\n" . $text
            ),
        ];
        foreach ($channels as $name => $send) {
            try {
                $send();
            } catch (\Throwable $e) {
                Yii::error("Lead {$lead->Id}: {$name} notification failed: {$e->getMessage()}", __METHOD__);
            }
        }
    }

    private function buildText(Lead $lead): string
    {
        $source = self::SOURCE_LABELS[$lead->SourceType] ?? $lead->SourceType;
        if ($lead->SourceName !== '') {
            $source .= ' (' . $lead->SourceName . ')';
        }
        $files = (int) $lead->getFiles()->count();

        $rows = [
            'Имя' => $lead->Name,
            'Телефон' => $lead->Phone,
            'E-mail' => $lead->Email,
            'Компания' => $lead->Company,
            'Направление' => $lead->Direction,
            'Сообщение' => $lead->Message,
            'Файлы' => $files > 0 ? $files . ' шт., доступны в админ-панели' : '',
            'Страница' => $lead->PageUrl,
            'Источник' => $source,
            'Кампания' => $lead->UtmCampaign,
        ];
        $lines = [];
        foreach ($rows as $label => $value) {
            if ((string) $value !== '') {
                $lines[] = $label . ': ' . $value;
            }
        }
        return implode("\n", $lines);
    }

    /** @param string[] $recipients */
    private function sendEmail(array $recipients, string $subject, string $text): void
    {
        $recipients = array_filter($recipients, static fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL));
        if (!$recipients) {
            return;
        }
        $host = preg_replace('/^www\./', '', (string) Yii::$app->request->hostName);
        $headers = [
            'From' => '=?UTF-8?B?' . base64_encode(Yii::$app->settings->get('SiteName', 'AVOXE CINEMA')) . "?= <noreply@{$host}>",
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
        ];
        $sent = mail(
            implode(', ', $recipients),
            '=?UTF-8?B?' . base64_encode($subject) . '?=',
            chunk_split(base64_encode($text)),
            $headers
        );
        if (!$sent) {
            throw new \RuntimeException('mail() returned false');
        }
    }

    /** @param string[] $chatIds */
    private function sendTelegram(string $token, array $chatIds, string $text): void
    {
        if ($token === '') {
            return;
        }
        foreach ($chatIds as $chatId) {
            $this->postJson("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => mb_substr($text, 0, 4000),
                'disable_web_page_preview' => true,
            ]);
        }
    }

    /** @param string[] $chatIds */
    private function sendMax(string $token, array $chatIds, string $text): void
    {
        if ($token === '') {
            return;
        }
        foreach ($chatIds as $chatId) {
            $this->postJson(
                'https://platform-api.max.ru/messages?chat_id=' . rawurlencode($chatId),
                ['text' => mb_substr($text, 0, 4000)],
                ['Authorization: ' . $token]
            );
        }
    }

    private function postJson(string $url, array $body, array $headers = []): void
    {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE),
            CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $headers),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => self::TIMEOUT,
            CURLOPT_TIMEOUT => self::TIMEOUT,
        ]);
        $response = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($response === false || $status >= 400) {
            // The URL may contain the bot token, so only the host is logged.
            throw new \RuntimeException(parse_url($url, PHP_URL_HOST) . " answered {$status} {$error}");
        }
    }

    /** @return string[] */
    private function list(string $value): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $value)), 'strlen'));
    }
}
