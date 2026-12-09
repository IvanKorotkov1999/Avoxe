<?php

namespace app\modules\admin\components;

use Yii;
use yii\data\Pagination;
use yii\db\ActiveRecord;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * List / create / edit / delete for a simple table, described by the subclass.
 */
abstract class CrudController extends AdminController
{
    protected bool $canCreate = true;
    protected bool $canDelete = true;
    protected int $pageSize = 50;

    /** @return class-string<ActiveRecord> */
    abstract protected function modelClass(): string;

    /** Section name in the plural, e.g. "Проекты". */
    abstract protected function title(): string;

    /** @return array<string, array> attribute => field description (see Form) */
    abstract protected function fields(ActiveRecord $model): array;

    /** @return array<string, string> attribute => column title of the list */
    abstract protected function columns(): array;

    protected function orderBy(): array
    {
        return ['SortOrder' => SORT_ASC, 'Id' => SORT_ASC];
    }

    /** Name of the record shown in headings and messages. */
    protected function recordName(ActiveRecord $model): string
    {
        return (string) ($model->getAttribute('Name') ?? $model->getAttribute('Title') ?? ('№ ' . $model->Id));
    }

    /** Extra checks and derived values before saving. @return array<string, string> attribute => error */
    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        return [];
    }

    /** Runs right before a new record is stored, once everything has been validated. */
    protected function beforeInsert(ActiveRecord $model, array $data): void
    {
    }

    protected function afterSave(ActiveRecord $model, bool $isNew): void
    {
    }

    protected function performDelete(ActiveRecord $model): void
    {
        $model->delete();
    }

    /** @return string|null reason why the record cannot be deleted */
    protected function deleteGuard(ActiveRecord $model): ?string
    {
        return null;
    }

    /** Optional partial rendered under the form fields (receives $model). */
    protected function extraView(): ?string
    {
        return null;
    }

    /** Address of the record on the public site, if it has one. */
    protected function publicUrl(ActiveRecord $model): ?string
    {
        return null;
    }

    public function actionIndex(): string
    {
        $query = ($this->modelClass())::find()->orderBy($this->orderBy());
        $pagination = new Pagination(['totalCount' => (clone $query)->count(), 'pageSize' => $this->pageSize]);

        return $this->render('@app/modules/admin/views/crud/index', [
            'title' => $this->title(),
            'columns' => $this->columns(),
            'rows' => $query->offset($pagination->offset)->limit($pagination->limit)->all(),
            'pagination' => $pagination,
            'fields' => $this->fields(new ($this->modelClass())()),
            'canCreate' => $this->canCreate,
            'name' => fn (ActiveRecord $model) => $this->recordName($model),
        ]);
    }

    public function actionCreate(): string|Response
    {
        if (!$this->canCreate) {
            throw new NotFoundHttpException();
        }
        $class = $this->modelClass();

        return $this->edit(new $class(), true);
    }

    public function actionUpdate(int $id): string|Response
    {
        return $this->edit($this->find($id), false);
    }

    public function actionDelete(int $id): Response
    {
        $this->requirePost();
        $model = $this->find($id);
        $reason = $this->canDelete ? $this->deleteGuard($model) : 'Удаление в этом разделе отключено.';
        if ($reason !== null) {
            $this->flash($reason, 'error');
            return $this->redirect(['update', 'id' => $id]);
        }
        $this->performDelete($model);
        Yii::$app->cache->flush();
        $this->flash('Запись удалена.');

        return $this->redirect(['index']);
    }

    private function edit(ActiveRecord $model, bool $isNew): string|Response
    {
        $fields = $this->fields($model);
        $errors = [];

        if ($isNew) {
            foreach ($fields as $attribute => $def) {
                if (array_key_exists('default', $def)) {
                    $model->$attribute = $def['default'];
                }
            }
        }

        if (Yii::$app->request->isPost) {
            $data = (array) Yii::$app->request->post('F', []);
            $errors = $this->fill($model, $fields, $data);
            $errors += $this->beforeSave($model, $data, $isNew);

            if (!$errors) {
                $now = date('Y-m-d H:i:s');
                if ($isNew) {
                    $this->beforeInsert($model, $data);
                }
                if ($isNew && $model->hasAttribute('CreatedAt')) {
                    $model->CreatedAt = $now;
                }
                if ($model->hasAttribute('UpdatedAt')) {
                    $model->UpdatedAt = $now;
                }
                $model->save(false);
                $this->afterSave($model, $isNew);
                Yii::$app->cache->flush();
                $this->flash('Изменения сохранены.');

                return $this->redirect(['update', 'id' => $model->Id]);
            }
            $this->flash('Проверьте отмеченные поля.', 'error');
        }

        return $this->render('@app/modules/admin/views/crud/form', [
            'title' => $this->title(),
            'model' => $model,
            'isNew' => $isNew,
            'fields' => $fields,
            'errors' => $errors,
            'canDelete' => $this->canDelete && !$isNew,
            'recordName' => $isNew ? 'Новая запись' : $this->recordName($model),
            'extraView' => $this->extraView(),
            'publicUrl' => $isNew ? null : $this->publicUrl($model),
        ]);
    }

    /** Copies submitted values into the model. @return array<string, string> attribute => error */
    private function fill(ActiveRecord $model, array $fields, array $data): array
    {
        $errors = [];
        foreach ($fields as $attribute => $def) {
            $type = $def['type'] ?? 'text';
            $raw = $data[$attribute] ?? '';
            $raw = is_string($raw) ? trim(str_replace("\r\n", "\n", $raw)) : '';

            // Virtual fields are not columns of the table: the subclass reads them from $data itself.
            if ($type === 'password' || !empty($def['readonly']) || !empty($def['virtual'])) {
                continue;
            }
            if ($type === 'image') {
                $file = UploadedFile::getInstanceByName("F_$attribute");
                if ($file !== null) {
                    try {
                        $model->$attribute = Uploader::image($file)->Id;
                    } catch (\DomainException $e) {
                        $errors[$attribute] = $e->getMessage();
                    }
                } elseif (!empty(Yii::$app->request->post('Remove')[$attribute] ?? null)) {
                    $model->$attribute = null;
                }
                continue;
            }
            if ($type === 'bool') {
                $model->$attribute = $raw === '1' ? 1 : 0;
                continue;
            }
            if (!empty($def['required']) && $raw === '') {
                $errors[$attribute] = 'Заполните поле.';
                continue;
            }
            if ($type === 'number') {
                if ($raw !== '' && !preg_match('/^-?\d+$/', $raw)) {
                    $errors[$attribute] = 'Введите целое число.';
                    continue;
                }
                $model->$attribute = $raw === '' ? (!empty($def['nullable']) ? null : 0) : (int) $raw;
                continue;
            }
            if ($type === 'date') {
                if ($raw !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
                    $errors[$attribute] = 'Укажите дату.';
                    continue;
                }
                $model->$attribute = $raw === '' ? null : $raw;
                continue;
            }
            if ($type === 'select' && !array_key_exists($raw, $def['options'] ?? [])) {
                $errors[$attribute] = 'Выберите значение из списка.';
                continue;
            }
            if (isset($def['max']) && mb_strlen($raw) > $def['max']) {
                $errors[$attribute] = 'Не длиннее ' . $def['max'] . ' символов.';
                continue;
            }
            $model->$attribute = $raw;
        }

        return $errors;
    }

    protected function find(int $id): ActiveRecord
    {
        $model = ($this->modelClass())::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Запись не найдена.');
        }
        return $model;
    }
}
