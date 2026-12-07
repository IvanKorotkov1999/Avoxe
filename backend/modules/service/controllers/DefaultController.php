<?php

namespace app\modules\service\controllers;

use app\components\SiteController;
use app\modules\page\models\Faq;
use app\modules\page\models\Page;
use app\modules\project\models\Project;
use app\modules\service\models\Service;
use yii\web\NotFoundHttpException;

class DefaultController extends SiteController
{
    /** All services. */
    public function actionIndex(): string
    {
        $page = $this->findPage('services');

        return $this->render('index', [
            'page' => $page,
            'services' => $this->services(),
            'faq' => $this->faq(),
        ]);
    }

    /** One service: the view is chosen by the page template. */
    public function actionView(string $slug): string
    {
        $page = $this->findPage('services/' . $slug);
        $view = $this->viewPath . '/' . $page->Template . '.php';
        if (!is_file($view)) {
            return $this->render('@app/modules/page/views/default/stub', ['page' => $page]);
        }

        return $this->render($page->Template, [
            'page' => $page,
            'service' => Service::findOne(['PageId' => $page->Id]),
            'projects' => Project::find()->where(['IsPublished' => 1])
                ->with('cover')->orderBy('SortOrder')->limit(4)->all(),
            'faq' => $this->faq(),
        ]);
    }

    private function findPage(string $slug): Page
    {
        $page = Page::findOne(['Slug' => $slug, 'IsPublished' => 1]);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        $this->applyPageSeo($page);

        return $page;
    }

    /** @return Service[] */
    private function services(): array
    {
        return Service::find()->where(['IsVisible' => 1])
            ->with(['cover', 'image', 'page'])->orderBy('SortOrder')->all();
    }

    /** @return Faq[] */
    private function faq(): array
    {
        return Faq::find()->where(['IsVisible' => 1, 'IsOnHome' => 1])->orderBy('SortOrder')->all();
    }
}
