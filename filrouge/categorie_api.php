<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

// Récupère les catégories depuis l'API distante
function getCategories() {
    $url = "https://filrouge.uha4point0.fr/V2/browseShop/categories";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $data = curl_exec($ch);
    curl_close($ch);
    return $data ? json_decode($data, true) : [];
}

// Gestion des différentes actions HTTP (collection REST)
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $categories = getCategories();
        echo json_encode([
            "status" => "success",
            "endpoint" => "/categories",
            "count" => count($categories),
            "data" => $categories
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Méthode non autorisée"]);
        break;
}
?>
