<?php
declare(strict_types=1);

/**
 * Спільна конфігурація PHP API.
 * Шлях до SQLite визначається відносно цієї директорії.
 */
const DB_PATH = __DIR__ . '/database/products.sqlite';

function getDatabase(): PDO
{
    if (!file_exists(DB_PATH)) {
        http_response_code(500);
        throw new RuntimeException('Базу даних не знайдено. Спочатку запустіть php seed.php');
    }

    return new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
