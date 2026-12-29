<?php

namespace app\modules\blog\controllers;

use app\components\SiteController;
use app\modules\blog\models\Post;
use app\modules\page\models\Faq;
use app\modules\page\models\Page;
use Yii;
use yii\data\Pagination;
use yii\web\NotFoundHttpException;

/** Blog (news and events), the library of articles and a single post. */
class DefaultController extends SiteController
{
    private const PAGE_SIZE = 4;

    /** Blog: the latest news with the recent ones next to it, then a teaser of the articles. */
    public function actionBlog(): string
    {
        $page = $this->page('Blog');
        $news = Post::published(Post::TYPE_NEWS)->with(['cover', 'gallery.media'])->limit(9)->all();

        return $this->render('blog', [
            'page' => $page,
            'featured' => array_shift($news),
            'news' => $news,
            'articles' => Post::published(Post::TYPE_ARTICLE)->with('cover')->limit(3)->all(),
            'faq' => $this->faq(),
        ]);
    }

    /** Articles: list with a topic filter and a search by words. */
    public function actionArticles(string $topic = '', string $q = ''): string
    {
        $page = $this->page('Articles');
        $topic = trim($topic);
        $q = mb_substr(trim($q), 0, 80);

        $query = Post::published(Post::TYPE_ARTICLE);
        if ($topic !== '') {
            $query->andWhere(['Rubric' => $topic]);
        }
        if ($q !== '') {
            $query->andWhere(['or', ['like', 'Title', $q], ['like', 'Excerpt', $q], ['like', 'Content', $q]]);
        }
        $pagination = new Pagination([
            'totalCount' => $query->count(),
            'defaultPageSize' => self::PAGE_SIZE,
            'pageSizeParam' => false,
            'forcePageParam' => false,
            'route' => 'blog/default/articles',
            'params' => array_filter(
                ['topic' => $topic, 'q' => $q, 'page' => Yii::$app->request->get('page')],
                static fn ($value) => $value !== null && $value !== ''
            ),
        ]);

        return $this->render('articles', [
            'page' => $page,
            'topic' => $topic,
            'q' => $q,
            'topics' => $this->topics(),
            'pagination' => $pagination,
            'posts' => (clone $query)->with('cover')->offset($pagination->offset)->limit($pagination->limit)->all(),
            'featured' => Post::published(Post::TYPE_ARTICLE)->with('cover')->one(),
            'faq' => $this->faq(),
        ]);
    }

    public function actionNews(string $slug): string
    {
        return $this->post(Post::TYPE_NEWS, $slug);
    }

    public function actionArticle(string $slug): string
    {
        return $this->post(Post::TYPE_ARTICLE, $slug);
    }

    private function post(string $type, string $slug): string
    {
        $post = Post::published($type)->andWhere(['Slug' => $slug])->with(['cover', 'gallery.media'])->one();
        if ($post === null) {
            throw new NotFoundHttpException('Материал не найден.');
        }
        $this->applySeo(
            $post->SeoTitle ?: $post->Title,
            $post->SeoDescription ?: (string) $post->Excerpt,
            $post->cover?->getUrl()
        );
        $post->updateCounters(['Views' => 1]);

        return $this->render('view', [
            'post' => $post,
            'topics' => $this->topics(),
            'related' => Post::published(Post::TYPE_ARTICLE)
                ->andWhere(['<>', 'Id', $post->Id])->with('cover')->limit(3)->all(),
            'faq' => $this->faq(),
        ]);
    }

    private function page(string $code): Page
    {
        $page = Page::findOne(['Code' => $code, 'IsPublished' => 1]);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        $this->applyPageSeo($page);

        return $page;
    }

    /** @return string[] topics of the published articles */
    private function topics(): array
    {
        return Post::published(Post::TYPE_ARTICLE)
            ->select('Rubric')->distinct()->andWhere(['<>', 'Rubric', ''])
            ->orderBy('Rubric')->column();
    }

    /** @return Faq[] */
    private function faq(): array
    {
        return Faq::find()->where(['IsVisible' => 1, 'IsOnHome' => 1])->orderBy('SortOrder')->all();
    }
}
