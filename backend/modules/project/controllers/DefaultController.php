<?php

namespace app\modules\project\controllers;

use app\components\SiteController;
use app\modules\page\models\Faq;
use app\modules\page\models\Page;
use app\modules\project\models\Project;
use yii\data\Pagination;
use yii\web\NotFoundHttpException;

class DefaultController extends SiteController
{
    private const PAGE_SIZE = 4;

    /** List of completed projects. */
    public function actionIndex(): string
    {
        $page = Page::findOne(['Code' => 'Projects', 'IsPublished' => 1]);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        $this->applyPageSeo($page);

        $query = Project::find()->where(['IsPublished' => 1]);
        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'defaultPageSize' => self::PAGE_SIZE,
            'pageSizeParam' => false,
            'forcePageParam' => false,
            'route' => 'project/default/index',
        ]);

        return $this->render('index', [
            'page' => $page,
            'pagination' => $pagination,
            'projects' => $query->with('cover')->orderBy('SortOrder')
                ->offset($pagination->offset)->limit($pagination->limit)->all(),
            'faq' => Faq::find()
                ->where(['IsVisible' => 1, 'IsOnHome' => 1])->orderBy('SortOrder')->all(),
        ]);
    }

    /** Single project (case) page. */
    public function actionView(string $slug): string
    {
        $project = Project::find()->where(['Slug' => $slug, 'IsPublished' => 1])
            ->with(['cover', 'gallery' => static fn ($query) => $query->orderBy('SortOrder')->with('media')])->one();
        if ($project === null) {
            throw new NotFoundHttpException('Проект не найден.');
        }
        $this->applySeo(
            $project->SeoTitle ?: $project->Name,
            $project->SeoDescription ?: $project->ShortDescription,
            $project->cover?->getUrl()
        );

        return $this->render('view', [
            'project' => $project,
            'faq' => Faq::find()
                ->where(['IsVisible' => 1, 'IsOnHome' => 1])->orderBy('SortOrder')->all(),
        ]);
    }
}
