<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$productsFile = __DIR__ . '/../data/products.json';
if (!file_exists($productsFile)) {
    echo json_encode([]);
    exit;
}

$raw = file_get_contents($productsFile);
$products = json_decode($raw, true) ?: [];

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$brand = isset($_GET['brand']) ? trim($_GET['brand']) : '';
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$minPrice = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$maxPrice = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : '';
$featured = isset($_GET['featured']) ? trim($_GET['featured']) : '';

$filtered = array_filter($products, function($p) use ($category, $brand, $query, $minPrice, $maxPrice, $featured) {
    if ($category && $category !== 'all' && strtolower($p['category']) !== strtolower($category)) {
        return false;
    }
    if ($brand && $brand !== 'all' && strtolower($p['brand']) !== strtolower($brand)) {
        return false;
    }
    if ($featured === '1' && empty($p['featured'])) {
        return false;
    }
    if ($minPrice > 0 && $p['price'] < $minPrice) {
        return false;
    }
    if ($maxPrice > 0 && $p['price'] > $maxPrice) {
        return false;
    }
    if ($query !== '') {
        $q = strtolower($query);
        $searchSpace = strtolower($p['name'] . ' ' . $p['brand'] . ' ' . $p['processor'] . ' ' . $p['description'] . ' ' . $p['category']);
        if (strpos($searchSpace, $q) === false) {
            return false;
        }
    }
    return true;
});

// Sort
$filtered = array_values($filtered);
if ($sort === 'price_asc') {
    usort($filtered, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sort === 'price_desc') {
    usort($filtered, fn($a, $b) => $b['price'] <=> $a['price']);
} elseif ($sort === 'rating') {
    usort($filtered, fn($a, $b) => $b['rating'] <=> $a['rating']);
}

echo json_encode([
    'success' => true,
    'total' => count($filtered),
    'data' => $filtered
]);
