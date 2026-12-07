<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\AdminController;
use app\modules\lead\models\Lead;
use app\modules\lead\models\LeadFile;
use Yii;
use yii\data\Pagination;
use yii\db\ActiveQuery;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LeadController extends AdminController
{
    public const STATUSES = ['New' => 'Новая', 'InProgress' => 'В работе', 'Done' => 'Завершена', 'Cancelled' => 'Отменена'];
    public const FORM_TYPES = [
        'Callback' => 'Обратный звонок', 'Estimate' => 'Предрасчёт', 'Quote' => 'Запрос КП', 'Service' => 'Услуга',
        'Product' => 'Товар', 'Partnership' => 'Сотрудничество', 'Showroom' => 'Шоурум', 'Feedback' => 'Обратная связь',
    ];
    public const SOURCES = ['Ads' => 'Реклама', 'Search' => 'Поиск', 'Referral' => 'Переход с сайта', 'Direct' => 'Прямой заход'];

    public function actionIndex(): string
    {
        $filter = $this->filter();
        $query = $this->query($filter);
        $pagination = new Pagination(['totalCount' => (clone $query)->count(), 'pageSize' => 30]);

        return $this->render('index', [
            'filter' => $filter,
            'leads' => $query->offset($pagination->offset)->limit($pagination->limit)->all(),
            'pagination' => $pagination,
        ]);
    }

    /** CSV for Excel: UTF-8 with BOM, semicolon as the separator. */
    public function actionExport(): Response
    {
        $columns = [
            'Id' => '№', 'CreatedAt' => 'Дата', 'Status' => 'Статус', 'FormType' => 'Форма', 'Name' => 'Имя',
            'Phone' => 'Телефон', 'Email' => 'E-mail', 'Company' => 'Компания', 'Direction' => 'Направление',
            'Message' => 'Сообщение', 'PageUrl' => 'Страница', 'SourceType' => 'Тип источника', 'SourceName' => 'Источник',
            'UtmSource' => 'utm_source', 'UtmMedium' => 'utm_medium', 'UtmCampaign' => 'utm_campaign',
            'UtmTerm' => 'utm_term', 'UtmContent' => 'utm_content', 'Referrer' => 'Реферер', 'ManagerComment' => 'Комментарий',
        ];
        $labels = ['Status' => self::STATUSES, 'FormType' => self::FORM_TYPES, 'SourceType' => self::SOURCES];

        $stream = fopen('php://temp', 'w+');
        fwrite($stream, "\xEF\xBB\xBF");
        fputcsv($stream, array_values($columns), ';');
        foreach ($this->query($this->filter())->each(200) as $lead) {
            $row = [];
            foreach ($columns as $attribute => $_) {
                $value = (string) $lead->$attribute;
                $value = $labels[$attribute][$value] ?? $value;
                // Keeps spreadsheet programs from running a cell that starts like a formula.
                $row[] = preg_match('/^([=@\t\r]|[+\-](?!\d))/', $value) ? "'" . $value : $value;
            }
            fputcsv($stream, $row, ';');
        }
        rewind($stream);

        return Yii::$app->response->sendStreamAsFile($stream, 'leads-' . date('Y-m-d') . '.csv', ['mimeType' => 'text/csv']);
    }

    public function actionView(int $id): string|Response
    {
        $lead = $this->find($id);

        if (Yii::$app->request->isPost) {
            $status = (string) Yii::$app->request->post('Status');
            if (isset(self::STATUSES[$status])) {
                $lead->updateAttributes([
                    'Status' => $status,
                    'ManagerComment' => mb_substr(trim((string) Yii::$app->request->post('ManagerComment', '')), 0, 5000),
                    'UpdatedAt' => date('Y-m-d H:i:s'),
                ]);
                $this->flash('Заявка обновлена.');
            }

            return $this->redirect(['view', 'id' => $id]);
        }

        return $this->render('view', ['lead' => $lead]);
    }

    /** Attachments are stored outside the web root and are given out only to signed-in users. */
    public function actionFile(int $id): Response
    {
        $file = LeadFile::findOne($id);
        $path = $file ? Yii::getAlias('@app/storage/leads/' . $file->Path) : null;
        if ($path === null || !is_file($path)) {
            throw new NotFoundHttpException('Файл не найден.');
        }

        return Yii::$app->response->sendFile($path, $file->OriginalName, ['mimeType' => 'application/octet-stream']);
    }

    public function actionDelete(int $id): Response
    {
        $this->requirePost();
        if (!$this->currentUser()->isAdmin()) {
            throw new \yii\web\ForbiddenHttpException('Удалять заявки может только администратор.');
        }
        $lead = $this->find($id);
        foreach ($lead->files as $file) {
            @unlink(Yii::getAlias('@app/storage/leads/' . $file->Path));
        }
        $lead->delete();
        $this->flash('Заявка удалена.');

        return $this->redirect(['index']);
    }

    private function filter(): array
    {
        $request = Yii::$app->request;
        $date = static fn (string $key) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $request->get($key)) ? $request->get($key) : '';

        return [
            'status' => isset(self::STATUSES[$request->get('status')]) ? $request->get('status') : '',
            'type' => isset(self::FORM_TYPES[$request->get('type')]) ? $request->get('type') : '',
            'q' => mb_substr(trim((string) $request->get('q', '')), 0, 100),
            'from' => $date('from'),
            'to' => $date('to'),
        ];
    }

    private function query(array $filter): ActiveQuery
    {
        $query = Lead::find()->orderBy(['Id' => SORT_DESC]);
        $query->andFilterWhere(['Status' => $filter['status'], 'FormType' => $filter['type']]);
        if ($filter['from'] !== '') {
            $query->andWhere(['>=', 'CreatedAt', $filter['from'] . ' 00:00:00']);
        }
        if ($filter['to'] !== '') {
            $query->andWhere(['<=', 'CreatedAt', $filter['to'] . ' 23:59:59']);
        }
        if ($filter['q'] !== '') {
            $query->andWhere(['or',
                ['like', 'Name', $filter['q']], ['like', 'Phone', $filter['q']],
                ['like', 'Email', $filter['q']], ['like', 'Company', $filter['q']],
            ]);
        }

        return $query;
    }

    private function find(int $id): Lead
    {
        $lead = Lead::find()->where(['Id' => $id])->with('files')->one();
        if ($lead === null) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }
        return $lead;
    }
}
