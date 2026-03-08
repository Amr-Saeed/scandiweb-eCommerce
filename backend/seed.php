<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

$host = $_ENV['DB_HOST'] ?? 'mysql';
$dbName = $_ENV['DB_NAME'] ?? 'scandiweb';
$user = $_ENV['DB_USER'] ?? 'scandiweb';
$pass = $_ENV['DB_PASS'] ?? 'scandiweb';
$port = $_ENV['DB_PORT'] ?? '3306';

$dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

echo "Connected to database.\n";

// Read data.json
$jsonPath = __DIR__ . '/data/data.json';
$data = json_decode(file_get_contents($jsonPath), true);
$categories = $data['data']['categories'];
$products = $data['data']['products'];

// Truncate tables in reverse order
$tables = [
    'order_item_attributes',
    'order_items',
    'orders',
    'prices',
    'product_attributes',
    'attribute_items',
    'attribute_sets',
    'product_galleries',
    'products',
    'currencies',
    'categories',
];

$pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
foreach ($tables as $table) {
    $pdo->exec("TRUNCATE TABLE {$table}");
}
$pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

echo "Tables truncated.\n";

// Insert categories
$catStmt = $pdo->prepare("INSERT INTO categories (name) VALUES (:name)");
$categoryMap = [];
foreach ($categories as $cat) {
    $catStmt->execute(['name' => $cat['name']]);
    $categoryMap[$cat['name']] = (int) $pdo->lastInsertId();
}
echo "Inserted " . count($categories) . " categories.\n";

// Insert currency
$pdo->exec("INSERT INTO currencies (label, symbol) VALUES ('USD', '\$')");
echo "Inserted currency.\n";

// Track inserted attribute sets to avoid duplicates
$insertedAttributeSets = [];

// Insert products
$prodStmt = $pdo->prepare(
    "INSERT INTO products (id, name, in_stock, description, category_id, brand)
     VALUES (:id, :name, :inStock, :description, :categoryId, :brand)"
);

$galleryStmt = $pdo->prepare(
    "INSERT INTO product_galleries (product_id, image_url, sort_order) VALUES (:productId, :url, :sortOrder)"
);

$attrSetStmt = $pdo->prepare(
    "INSERT INTO attribute_sets (id, name, type) VALUES (:id, :name, :type)"
);

$attrItemStmt = $pdo->prepare(
    "INSERT IGNORE INTO attribute_items (id, attribute_set_id, display_value, value)
     VALUES (:id, :setId, :displayValue, :value)"
);

$prodAttrStmt = $pdo->prepare(
    "INSERT INTO product_attributes (product_id, attribute_set_id) VALUES (:productId, :setId)"
);

$priceStmt = $pdo->prepare(
    "INSERT INTO prices (product_id, amount, currency_label) VALUES (:productId, :amount, :label)"
);

foreach ($products as $product) {
    $categoryId = $categoryMap[$product['category']] ?? null;
    if ($categoryId === null) {
        echo "Warning: Category '{$product['category']}' not found for product '{$product['id']}'\n";
        continue;
    }

    // Insert product
    $prodStmt->execute([
        'id' => $product['id'],
        'name' => $product['name'],
        'inStock' => $product['inStock'] ? 1 : 0,
        'description' => $product['description'] ?? '',
        'categoryId' => $categoryId,
        'brand' => $product['brand'] ?? '',
    ]);

    // Insert gallery images
    foreach ($product['gallery'] as $index => $url) {
        $galleryStmt->execute([
            'productId' => $product['id'],
            'url' => $url,
            'sortOrder' => $index,
        ]);
    }

    // Insert attributes
    foreach ($product['attributes'] as $attrSet) {
        // Insert attribute set if not already inserted
        if (!isset($insertedAttributeSets[$attrSet['id']])) {
            $attrSetStmt->execute([
                'id' => $attrSet['id'],
                'name' => $attrSet['name'],
                'type' => $attrSet['type'],
            ]);
            $insertedAttributeSets[$attrSet['id']] = true;
        }

        // Insert attribute items
        foreach ($attrSet['items'] as $item) {
            $attrItemStmt->execute([
                'id' => $item['id'],
                'setId' => $attrSet['id'],
                'displayValue' => $item['displayValue'],
                'value' => $item['value'],
            ]);
        }

        // Link product to attribute set
        $prodAttrStmt->execute([
            'productId' => $product['id'],
            'setId' => $attrSet['id'],
        ]);
    }

    // Insert prices
    foreach ($product['prices'] as $price) {
        $priceStmt->execute([
            'productId' => $product['id'],
            'amount' => $price['amount'],
            'label' => $price['currency']['label'],
        ]);
    }

    echo "Inserted product: {$product['name']}\n";
}

echo "\nSeeding complete!\n";
