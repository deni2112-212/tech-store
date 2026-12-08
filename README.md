# TechNova — лабораторна робота №3 (Frontend + PHP API)

Комплексний проєкт на основі лабораторної №2. Інтерфейс Vue 3 збережено; каталог тепер завантажується з PHP API, яке читає записи з SQLite.

## Структура

```text
tech-store/
├── backend/
│   ├── agent/
│   │   ├── catalog.json          # джерело даних для агента
│   │   └── catalog_agent.php     # агент перевірки та імпорту товарів у SQLite
│   ├── database/products.sqlite  # база даних
│   ├── public/api/products.php   # GET API endpoint
│   ├── config.php
│   └── seed.php                  # короткий запуск агента
├── src/                          # Vue frontend
├── package.json
└── vite.config.js
```

## Вимоги

- PHP 8+ з розширеннями `PDO` та `pdo_sqlite`;
- Node.js LTS та npm.

Перевірте PHP:

```powershell
C:\xampp\php\php.exe -v
C:\xampp\php\php.exe -m
```

У списку модулів мають бути `PDO` та `pdo_sqlite`. Якщо `pdo_sqlite` відсутній, увімкніть `extension=pdo_sqlite` у `C:\xampp\php\php.ini`, перезапустіть термінал і перевірте список модулів знову.

## 1. Наповнення бази даних агентом

Агент бере записи з `backend/agent/catalog.json`, перевіряє обов'язкові поля та коректність ID/ціни, створює таблицю `products` за потреби та додає/оновлює товари у SQLite. Повторний запуск не створює дублікатів.

Запуск із кореневої папки `tech-store` у PowerShell:

```powershell
C:\xampp\php\php.exe backend/agent/catalog_agent.php
```

Або скорочений сумісний запуск:

```powershell
C:\xampp\php\php.exe backend/seed.php
```

Очікуваний результат: агент повідомляє кількість оброблених записів і загальну кількість товарів у базі. У поточному каталозі підготовлено 10 демонстраційних товарів. Це автоматизований агент імпорту каталогу; він не використовує зовнішню AI-модель чи API-ключ.

## 2. Запуск PHP API

У першому терміналі з кореня `tech-store`:

```powershell
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t backend/public
```

Не закривайте цей термінал. API:

```text
http://127.0.0.1:8000/api/products.php
```

Endpoint підтримує:

- `GET /api/products.php` — весь каталог;
- `GET /api/products.php?category=Монітори` — категорія;
- `GET /api/products.php?q=Samsung` — пошук за назвою/описом.

Успішна відповідь — JSON-масив товарів.

## 3. Запуск Vue frontend

Відкрийте другий термінал у корені `tech-store`:

```powershell
npm install
npm run dev
```

Відкрийте адресу Vite, зазвичай `http://localhost:5173`.

У `package.json` явно додано `@vitejs/plugin-vue`, якого бракувало для імпорту в `vite.config.js`. Vite proxy передає локальні запити `/api/*` на PHP-сервер `http://127.0.0.1:8000`. Тому PHP-сервер має працювати паралельно з Vite.

## 4. Як працює зв'язок Frontend + Backend

1. Vue виконує `fetch('/api/products.php')` після завантаження сторінки.
2. Vite proxy пересилає запит на PHP API.
3. PHP читає товари з SQLite через PDO.
4. PHP повертає JSON.
5. Vue записує отриманий масив у реактивний стан і відображає картки товарів.

Пошук, фільтрація, сортування та кошик залишені у фронтенді, як у лабораторній №2.

## 5. Перевірка

1. Запустіть агента та переконайтеся, що він повідомив про 10 оброблених товарів.
2. Запустіть PHP-сервер і відкрийте `http://127.0.0.1:8000/api/products.php`. Має відобразитися JSON.
3. Запустіть Vue через `npm run dev` і відкрийте `http://localhost:5173`.
4. Переконайтеся, що картки завантажилися; перевірте пошук і фільтр категорій.

## 6. GitHub Pages

GitHub Pages не виконує PHP. Для локального захисту обидві частини працюють на комп'ютері. Щоб опублікований GitHub Pages сайт також отримував товари з API, PHP backend потрібно розмістити окремо на PHP-хостингу з SQLite, а `VITE_API_URL` під час production-збірки налаштувати на повну HTTPS-адресу endpoint. Після цього потрібно виконати `npm run build` і опублікувати вміст `dist`.

## 7. Склад лабораторної №3

- PHP API для отримання каталогу у JSON;
- SQLite база товарів;
- автоматизований агент імпорту та перевірки записів каталогу;
- Vue frontend, переключений з локального масиву на PHP API через `fetch()`;
- збережені інтерфейс і функції лабораторної №2.

Конспект лекцій за курс потрібно додати окремо, оскільки його матеріали не входили до ZIP лабораторної №2.


## 8. Публікація, щоб сайт працював на GitHub Pages

GitHub Pages є статичним хостингом і не виконує PHP. Тому неможливо зробити онлайн API лише завантаженням PHP-файлів у репозиторій. Потрібно розмістити папку `backend` на окремому PHP-хостингу з PHP 8+, PDO SQLite та HTTPS. Публічно доступним має бути endpoint `https://ВАШ-ДОМЕН/api/products.php`, а SQLite-файл і PHP API мають бути на цьому ж хостингу.

Після розміщення бекенду:

1. Перевірте endpoint у браузері — він має повертати JSON, а не HTML/404.
2. Скопіюйте `.env.production.example` у `.env.production`.
3. Замініть `https://CHANGE-ME.example/api/products.php` на фактичну HTTPS-адресу API.
4. Виконайте `npm run build`.
5. Опублікуйте вміст папки `dist` у GitHub Pages.

PHP API вже надсилає CORS-заголовки для запитів із GitHub Pages. Якщо хостинг додає власні обмеження, дозвольте origin `https://deni2112-212.github.io`. Не залишайте `CHANGE-ME.example`: без реальної адреси PHP-хостингу онлайн-каталог не завантажиться.

Для локального запуску використовуйте `.env.development`, Vite proxy та команди з розділів 2–3 вище.

## 9. Виправлена публікація на GitHub Pages

У репозиторії додано workflow `.github/workflows/deploy.yml`. Він збирає Vue через `npm run build` і публікує саме папку `dist`, а не вихідний `index.html` із посиланням на `/src/main.js`.

Для репозиторію `tech-store` у `vite.config.js` встановлено `base: '/tech-store/'`. У GitHub відкрийте **Settings → Pages → Build and deployment → Source** та виберіть **GitHub Actions**.

Якщо PHP API буде розміщено на окремому хостингу, додайте в GitHub **Settings → Secrets and variables → Actions → Variables** змінну `VITE_API_URL` зі значенням повної HTTPS-адреси, наприклад `https://your-host.example/api/products.php`, і повторно запустіть workflow. Без реального PHP-хостингу сайт опублікується, але каталог онлайн не завантажиться: GitHub Pages не виконує PHP.
