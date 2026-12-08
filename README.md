# TechNova — лабораторна робота №3

Комплексний проєкт Vue 3 + PHP API + SQLite.

## Як працює
- **GitHub Pages:** Vue завантажує каталог із `public/catalog.json`, оскільки GitHub Pages не виконує PHP.
- **Локально:** Vue отримує товари з PHP API `/api/products.php` через Vite proxy.
- **PHP API:** читає товари з SQLite.
- **Агент:** імпортує записи з `backend/agent/catalog.json` у SQLite.

## Локальний запуск у VS Code
Потрібні Node.js та PHP з розширенням `pdo_sqlite`.

1. У першому терміналі з папки проєкту виконайте:
```powershell
C:\xampp\php\php.exe backend/agent/catalog_agent.php
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t backend/public
```
Залиште сервер запущеним.
2. У другому терміналі виконайте:
```powershell
npm install
npm run dev
```
3. Відкрийте адресу Vite, зазвичай `http://localhost:5173`.
4. API напряму: `http://127.0.0.1:8000/api/products.php`.

## Публікація на GitHub Pages
1. Завантажте вміст папки `tech-store` у репозиторій `deni2112-212/tech-store`.
2. У **Settings → Pages → Build and deployment → Source** виберіть **GitHub Actions**.
3. Workflow `.github/workflows/deploy.yml` збирає Vue та публікує `dist`.
4. Після успішного workflow відкрийте `https://deni2112-212.github.io/tech-store/`.

Онлайн-каталог використовує JSON-файл, сформований із того самого каталогу товарів. PHP API та SQLite залишаються в проєкті для локальної демонстрації лабораторної №3.

## Демонстрація викладачу
1. Запустити агента та показати наповнення SQLite.
2. Відкрити PHP API та показати JSON-відповідь.
3. Запустити Vue локально й показати, що він отримує товари з PHP API.
4. Відкрити GitHub Pages і показати опублікований магазин.
