<?php

namespace app\modules\page\controllers;

use app\components\SiteController;
use app\modules\page\models\Faq;
use app\modules\page\models\Page;
use app\modules\page\models\Review;
use app\modules\project\models\Project;
use app\modules\service\models\Service;
use Yii;
use yii\web\NotFoundHttpException;

class DefaultController extends SiteController
{
    public function actionHome(): string
    {
        $page = $this->findPage('');
        $this->applyPageSeo($page);

        return $this->render('home', [
            'page' => $page,
            'projects' => Project::find()
                ->where(['IsPublished' => 1, 'IsOnHome' => 1])
                ->with('cover')->orderBy('SortOrder')->limit(3)->all(),
            'services' => Service::find()
                ->where(['IsVisible' => 1])
                ->with(['image', 'page'])->orderBy('SortOrder')->limit(4)->all(),
            'reviews' => Review::find()
                ->where(['IsVisible' => 1])->with('scan')->orderBy('SortOrder')->all(),
            'faq' => Faq::find()
                ->where(['IsVisible' => 1, 'IsOnHome' => 1])->orderBy('SortOrder')->all(),
        ]);
    }

    /** Renders a CMS page with the view named after its template. */
    public function actionView(string $slug): string
    {
        $page = $this->findPage(trim($slug, '/'));
        $this->applyPageSeo($page);

        $view = $this->viewPath . '/' . $page->Template . '.php';

        return $this->render(is_file($view) ? $page->Template : 'stub', [
            'page' => $page,
            // The FAQ page lists every question, the other pages only the ones chosen for the short list.
            'faq' => Faq::find()->where(['IsVisible' => 1])
                ->andFilterWhere(['IsOnHome' => $page->Code === 'Faq' ? null : 1])
                ->orderBy('SortOrder')->all(),
        ]);
    }

    public function actionError(): string
    {
        $exception = Yii::$app->errorHandler->exception;
        $code = $exception instanceof \yii\web\HttpException ? $exception->statusCode : 500;
        $this->applySeo($code === 404 ? 'Страница не найдена' : 'Ошибка');

        return $this->render('error', ['code' => $code]);
    }

    private function findPage(string $slug): Page
    {
        $page = Page::findOne(['Slug' => $slug, 'IsPublished' => 1]);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        return $page;
    }
}
