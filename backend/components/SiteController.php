<?php

namespace app\components;

use app\modules\page\models\MenuItem;
use app\modules\page\models\Page;
use app\modules\service\models\Service;
use Yii;
use yii\web\Controller;

/**
 * Base controller of the public site: shared layout data and SEO tags.
 */
abstract class SiteController extends Controller
{
    public $layout = '@app/views/layouts/main';

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $params = &$this->view->params;
        $params['headerMenu'] = $this->menu('Header');
        $params['footerMenu'] = $this->menu('Footer');
        $params['directions'] = Service::find()
            ->select('Name')->where(['IsVisible' => 1])->orderBy('SortOrder')->column();

        return true;
    }

    /** Registers Title / Description / canonical / Open Graph for the current page. */
    protected function applySeo(string $title, string $description = '', ?string $image = null): void
    {
        $view = $this->view;
        $request = Yii::$app->request;
        $canonical = $request->hostInfo . '/' . ltrim($request->pathInfo, '/');
        $siteName = Yii::$app->settings->get('SiteName', 'AVOXE CINEMA');

        $view->title = $title;
        $view->registerLinkTag(['rel' => 'canonical', 'href' => $canonical]);
        $view->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
        $view->registerMetaTag(['property' => 'og:site_name', 'content' => $siteName]);
        $view->registerMetaTag(['property' => 'og:locale', 'content' => 'ru_RU']);
        $view->registerMetaTag(['property' => 'og:title', 'content' => $title]);
        $view->registerMetaTag(['property' => 'og:url', 'content' => $canonical]);
        if ($description !== '') {
            $view->registerMetaTag(['name' => 'description', 'content' => $description]);
            $view->registerMetaTag(['property' => 'og:description', 'content' => $description]);
        }
        if ($image) {
            $view->registerMetaTag(['property' => 'og:image', 'content' => $request->hostInfo . $image]);
        }
    }

    protected function applyPageSeo(Page $page): void
    {
        $this->applySeo(
            $page->SeoTitle ?: $page->Name,
            $page->SeoDescription,
            $page->ogImage?->getUrl()
        );
    }

    /** @return MenuItem[] top-level items with visible children */
    private function menu(string $menu): array
    {
        return MenuItem::find()
            ->where(['Menu' => $menu, 'ParentId' => null, 'IsVisible' => 1])
            ->with(['children' => fn ($q) => $q->andWhere(['IsVisible' => 1])->orderBy('SortOrder')])
            ->orderBy('SortOrder')
            ->all();
    }
}
