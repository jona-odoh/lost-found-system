<?php
/**
 * AJAX Search Endpoint
 */
require_once __DIR__ . '/../../config/config.php';
header('Content-Type: application/json');

$type     = isset($_GET['type']) ? $_GET['type'] : 'lost';
$keyword  = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$page     = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;

$filters = [];
if ($keyword)  $filters['search']      = $keyword;
if ($category) $filters['category_id'] = $category;
if ($location) $filters['location']    = $location;

try {
    if ($type === 'found') {
        require_once __DIR__ . '/../../classes/FoundItem.php';
        $obj = new FoundItem();
    } else {
        require_once __DIR__ . '/../../classes/LostItem.php';
        $obj = new LostItem();
    }
    $items = $obj->getAll($filters, $page, ITEMS_PER_PAGE);
    $total = $obj->getTotalCount($filters);
    echo json_encode(['success' => true, 'items' => $items, 'total' => $total, 'page' => $page]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Search failed']);
}
