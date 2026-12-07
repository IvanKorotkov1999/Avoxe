# Avoxe

Сайт AVOXE CINEMA (avoxecinema.ru).

- `backend/` — PHP 8.1+, Yii2. Рендерит HTML публичных страниц, API и CMS.
- `frontend/` — TypeScript, Vue 3, SCSS (Vite). Стили и интерактив, собирается в `backend/web/dist`.
- `.github/workflows/deploy.yml` — сборка на каждый пуш, выкладка на рег.ру при пуше в `main`.

## Структура бэкенда

```
backend/
  config/         common.php (общее), web.php, console.php, local.php (секреты, не в git)
  components/     SiteController (база публичных контроллеров), Content (блоки страниц), Settings, Vite
  helpers/        Ui — хелперы разметки
  migrations/     схема БД и стартовое наполнение
  modules/        page, project, service, catalog, blog, lead, media, user, setting
                  в каждом: Module.php, controllers/, models/, services/, views/
  views/          layouts/, partials/ (шапка, подвал), sections/ (общие секции), icons/
  storage/        приватные файлы (вложения заявок), закрыто от веба
  web/            index.php, dist/ (сборка фронтенда), uploads/ (медиа из CMS)
```

Таблицы и поля БД названы в PascalCase (`Project.CoverId`, `Lead.UtmSource`).
Служебная таблица Yii `migration` — исключение, её имена задаёт фреймворк.

Тексты блоков страниц заданы во view как значения по умолчанию через `Content::block()`;
после правки блока в CMS (таблица `PageBlock`) берётся сохранённое значение.

## Локальный запуск

```bash
cd backend && composer install
cp config/local.example.php config/local.php      # доступы к MySQL/MariaDB
php yii migrate                                    # схема и стартовые данные
YII_DEBUG=1 php -S localhost:8080 -t web

cd frontend && npm install
npm run dev                                        # пересборка в backend/web/dist при изменениях
```

## Деплой на рег.ру

В GitHub: Settings → Secrets and variables → Actions.

| Secret | Значение |
| --- | --- |
| `FTP_SERVER` | FTP-хост из панели хостинга |
| `FTP_USERNAME` | FTP-логин |
| `FTP_PASSWORD` | FTP-пароль |
| `FTP_SERVER_DIR` | каталог сайта со слэшем на конце, например `www/avoxecinema.ru/` |
| `COOKIE_VALIDATION_KEY` | длинная случайная строка |
| `DEPLOY_TOKEN` | длинная случайная строка — защищает запуск миграций |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD` | база MySQL, созданная в панели хостинга |

| Variable | Значение |
| --- | --- |
| `SITE_URL` | адрес сайта, например `https://avoxecinema.ru`; после выкладки по нему применяются миграции |
| `DEPLOY_BRANCH` | необязательно: ветка, пуш в которую выкладывает сайт (по умолчанию `main`) |
| `DB_HOST` | необязательно, по умолчанию `localhost` |
| `FTP_PROTOCOL` | необязательно, по умолчанию `ftps`; при ошибке TLS — `ftp` |

На хостинге для домена нужен PHP 8.1 или новее. Проверка после выкладки: `https://<домен>/api/health`.
