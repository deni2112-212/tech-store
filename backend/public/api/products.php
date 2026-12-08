<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config.php';

// CORS потрібен, якщо фронтенд і API розміщені на різних доменах.
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, OPTIONS');
    echo json_encode(['error' => 'Метод не підтримується. Використовуйте GET.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = getDatabase();

    // За потреби можна передати ?category=Монітори або ?q=Samsung.
    $category = trim((string)($_GET['category'] ?? ''));
    $query = trim((string)($_GET['q'] ?? ''));

    $sql = 'SELECT id, name, category, price, description, image FROM products';
    $conditions = [];
    $params = [];

    if ($category !== '' && $category !== 'Усі категорії') {
        $conditions[] = 'category = :category';
        $params[':category'] = $category;
    }
    if ($query !== '') {
        $conditions[] = '(name LIKE :query OR description LIKE :query)';
        $params[':query'] = '%' . $query . '%';
    }
    if ($conditions) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY id ASC';

    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $products = $statement->fetchAll();

    foreach ($products as &$product) {
        $product['id'] = (int)$product['id'];
        $product['price'] = (float)$product['price'];
    }
    unset($product);

    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Не вдалося отримати каталог товарів.',
        'details' => $error->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
