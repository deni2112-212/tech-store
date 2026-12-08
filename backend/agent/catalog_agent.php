<?php
declare(strict_types=1);

/**
 * Автоматизований агент наповнення каталогу TechNova.
 * Читає структурований JSON-каталог, перевіряє записи та синхронізує їх із SQLite.
 * Запуск із кореня проєкту: php backend/agent/catalog_agent.php
 */
require_once __DIR__ . '/../config.php';

$source = __DIR__ . '/catalog.json';
if (!is_file($source)) {
    fwrite(STDERR, "Помилка: не знайдено файл джерела catalog.json\n");
    exit(1);
}

try {
    $items = json_decode((string)file_get_contents($source), true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($items) || $items === []) {
        throw new RuntimeException('Каталог порожній або має неправильний формат.');
    }

    $dbDir = dirname(DB_PATH);
    if (!is_dir($dbDir) && !mkdir($dbDir, 0775, true) && !is_dir($dbDir)) {
        throw new RuntimeException('Не вдалося створити каталог бази даних.');
    }

    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        category TEXT NOT NULL,
        price REAL NOT NULL CHECK(price >= 0),
        description TEXT NOT NULL,
        image TEXT NOT NULL
    )');

    $upsert = $pdo->prepare('INSERT INTO products (id, name, category, price, description, image)
        VALUES (:id, :name, :category, :price, :description, :image)
        ON CONFLICT(id) DO UPDATE SET
          name = excluded.name,
          category = excluded.category,
          price = excluded.price,
          description = excluded.description,
          image = excluded.image');

    $pdo->beginTransaction();
    $count = 0;
    foreach ($items as $item) {
        foreach (['id', 'name', 'category', 'price', 'description', 'image'] as $field) {
            if (!array_key_exists($field, $item)) {
                throw new RuntimeException("У записі каталогу відсутнє поле: {$field}");
            }
        }
        if (!is_numeric($item['id']) || (int)$item['id'] < 1 || trim((string)$item['name']) === '' ||
            trim((string)$item['category']) === '' || !is_numeric($item['price']) || (float)$item['price'] < 0) {
            throw new RuntimeException('Знайдено некоректний запис товару: ' . json_encode($item, JSON_UNESCAPED_UNICODE));
        }
        $upsert->execute([
            ':id' => (int)$item['id'],
            ':name' => trim((string)$item['name']),
            ':category' => trim((string)$item['category']),
            ':price' => (float)$item['price'],
            ':description' => trim((string)$item['description']),
            ':image' => trim((string)$item['image']),
        ]);
        $count++;
    }
    $pdo->commit();

    $total = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    echo "Агент каталогу завершив роботу успішно.\n";
    echo "Оброблено записів із JSON: {$count}\n";
    echo "Усього товарів у SQLite: {$total}\n";
} catch (Throwable $error) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Помилка агента: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
