<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Get the request body
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['query'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Query parameter is required']);
    exit;
}

$query = strtolower(trim($input['query']));

// Load products from JSON file
$productsFile = 'data/products.json';
if (!file_exists($productsFile)) {
    http_response_code(500);
    echo json_encode(['error' => 'Products data not found']);
    exit;
}

$productsData = json_decode(file_get_contents($productsFile), true);
if (!$productsData) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load products data']);
    exit;
}

$products = $productsData['products'];
$results = [];

// Search through products
foreach ($products as $product) {
    $searchMatch = false;
    
    // Search in product name
    if (strpos(strtolower($product['name']), $query) !== false) {
        $searchMatch = true;
    }
    
    // Search in product description
    if (isset($product['description']) && strpos(strtolower($product['description']), $query) !== false) {
        $searchMatch = true;
    }
    
    // Search in product category
    if (strpos(strtolower($product['category']), $query) !== false) {
        $searchMatch = true;
    }
    
    // Search in product tags
    if (isset($product['tags'])) {
        foreach ($product['tags'] as $tag) {
            if (strpos(strtolower($tag), $query) !== false) {
                $searchMatch = true;
                break;
            }
        }
    }
    
    // Search in product color
    if (isset($product['color']) && strpos(strtolower($product['color']), $query) !== false) {
        $searchMatch = true;
    }
    
    // Search in product brand
    if (isset($product['brand']) && strpos(strtolower($product['brand']), $query) !== false) {
        $searchMatch = true;
    }
    
    if ($searchMatch) {
        // Calculate relevance score
        $relevanceScore = 0;
        
        // Higher score for exact matches in name
        if (strpos(strtolower($product['name']), $query) !== false) {
            $relevanceScore += 10;
        }
        
        // Medium score for category matches
        if (strpos(strtolower($product['category']), $query) !== false) {
            $relevanceScore += 5;
        }
        
        // Lower score for other matches
        if (isset($product['description']) && strpos(strtolower($product['description']), $query) !== false) {
            $relevanceScore += 3;
        }
        
        $product['relevance'] = $relevanceScore;
        $results[] = $product;
    }
}

// Sort results by relevance
usort($results, function($a, $b) {
    return $b['relevance'] - $a['relevance'];
});

// Remove relevance score from results
foreach ($results as &$result) {
    unset($result['relevance']);
}

// Limit results
$results = array_slice($results, 0, 20);

echo json_encode([
    'products' => $results,
    'count' => count($results),
    'query' => $query
]);
?>
