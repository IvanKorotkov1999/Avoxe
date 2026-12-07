<?php

namespace app\modules\lead\controllers;

use app\modules\lead\services\LeadNotifier;
use app\modules\lead\services\LeadService;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UploadedFile;

class ApiController extends Controller
{
    public function beforeAction($action): bool
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    /**
     * POST /api/lead — accepts a request from any site form.
     */
    public function actionCreate(): array
    {
        $request = Yii::$app->request;

        // Honeypot: the field is invisible to people, so a filled value means a bot.
        // Answer as if everything went fine to give the bot nothing to adapt to.
        if ($request->post('Website', '') !== '') {
            return ['success' => true];
        }

        $lead = (new LeadService())->create(
            $request->post(),
            UploadedFile::getInstancesByName('Files'),
            (string) $request->userIP,
            (string) $request->userAgent
        );

        if ($lead->hasErrors()) {
            Yii::$app->response->statusCode = $lead->hasErrors('rate') ? 429 : 422;
            $errors = [];
            foreach ($lead->getFirstErrors() as $attribute => $message) {
                $errors[$attribute === 'IsConsentGiven' ? 'consent' : lcfirst($attribute)] = $message;
            }
            return [
                'success' => false,
                'message' => $lead->getFirstError('rate') ?? 'Проверьте заполнение полей.',
                'errors' => $errors,
            ];
        }

        (new LeadNotifier())->notify($lead);

        return ['success' => true];
    }
}
