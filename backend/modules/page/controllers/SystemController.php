<?php

namespace app\modules\page\controllers;

use app\modules\blog\models\Post;
use app\modules\page\models\Page;
use app\modules\project\models\Project;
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

    /** GET /robots.txt — closes everything except the production host from indexing. */
    public function actionRobots(): string
    {
        $response = Yii::$app->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'text/plain; charset=UTF-8');

        if (!self::isIndexable()) {
            return "User-agent: *\nDisallow: /\n";
        }
        $host = Yii::$app->request->hostInfo;

        return "User-agent: *\nDisallow: /api/\nDisallow: /admin\nDisallow: /*?utm_\n\nSitemap: {$host}/sitemap.xml\n";
    }

    /** GET /sitemap.xml — published pages and projects. */
    public function actionSitemap(): string
    {
        $response = Yii::$app->response;
        $response->format = Response::FORMAT_RAW;
        $response->headers->set('Content-Type', 'application/xml; charset=UTF-8');

        $host = Yii::$app->request->hostInfo;
        $urls = [];
        foreach (Page::find()->where(['IsPublished' => 1])->orderBy('Id')->all() as $page) {
            $urls[] = [$host . '/' . $page->Slug, $page->UpdatedAt];
        }
        foreach (Project::find()->where(['IsPublished' => 1])->orderBy('SortOrder')->all() as $project) {
            $urls[] = [$host . '/projects/' . $project->Slug, $project->UpdatedAt];
        }

        foreach ([Post::TYPE_NEWS, Post::TYPE_ARTICLE] as $type) {
            foreach (Post::published($type)->all() as $post) {
                $urls[] = [$host . $post->getUrl(), $post->UpdatedAt];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$url, $updatedAt]) {
            $xml .= '  <url><loc>' . htmlspecialchars($url, ENT_XML1) . '</loc>'
                . ($updatedAt ? '<lastmod>' . date('Y-m-d', strtotime($updatedAt)) . '</lastmod>' : '')
                . "</url>\n";
        }

        return $xml . "</urlset>\n";
    }

    public static function isIndexable(): bool
    {
        $host = preg_replace('/^www\./', '', (string) Yii::$app->request->hostName);

        return $host === Yii::$app->params['productionHost'];
    }
}
