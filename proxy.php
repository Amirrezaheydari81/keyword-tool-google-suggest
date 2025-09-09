<?php
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_GET['q']) || empty($_GET['q'])) {
    echo json_encode([]);
    exit;
}

$keyword = urlencode($_GET['q']);
$url = "https://suggestqueries.google.com/complete/search?client=firefox&q={$keyword}";

$response = @file_get_contents($url);
if ($response === false) {
    echo json_encode([]);
    exit;
}

echo $response;
