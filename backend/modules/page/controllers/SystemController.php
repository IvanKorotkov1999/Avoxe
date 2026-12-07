<?php

namespace app\modules\page\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class SystemController extends Controller
{
    // Called by the deploy workflow, not by a browser form.
    public $enableCsrfValidation = false;

    /**
     * POST /api/system/migrate — applies pending DB migrations.
     *
     * Shared hosting has no shell in the deploy pipeline, so the workflow calls this
     * address after uploading the files. It is protected by a secret token.
     */
    public function actionMigrate(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $expected = (string) (Yii::$app->params['deployToken'] ?? '');
        $given = (string) Yii::$app->request->headers->get('X-Deploy-Token', '');
        if ($expected === '' || !hash_equals($expected, $given)) {
            throw new \yii\web\ForbiddenHttpException('Forbidden.');
        }

        // The console controller prints to STDOUT, which does not exist under a web server.
        defined('STDOUT') or define('STDOUT', fopen('php://output', 'w'));
        defined('STDERR') or define('STDERR', fopen('php://output', 'w'));

        $controller = new \yii\console\controllers\MigrateController('migrate', Yii::$app, [
            'interactive' => false,
            'color' => false,
            'migrationPath' => '@app/migrations',
        ]);

        ob_start();
        try {
            $exitCode = $controller->runAction('up');
        } finally {
            $output = ob_get_clean();
        }
        Yii::$app->cache->flush();

        if ($exitCode !== 0) {
            Yii::$app->response->statusCode = 500;
        }

        return ['success' => $exitCode === 0, 'output' => $output];
    }

    /**
     * GET /api/health — confirms the backend runs and can reach the DB.
     */
    public function actionHealth(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $db = 'not configured';
        if (Yii::$app->has('db')) {
            try {
                Yii::$app->db->createCommand('SELECT 1')->queryScalar();
                $db = 'ok';
            } catch (\Throwable $e) {
                Yii::error($e->getMessage(), __METHOD__);
                $db = 'error';
            }
        }

        return ['status' => 'ok', 'php' => PHP_VERSION, 'db' => $db];
    }
}
