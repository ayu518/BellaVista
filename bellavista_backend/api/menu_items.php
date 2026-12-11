
<?php

header("Content-Type: application/json");

require_once "../config/database.php";


if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}


$sql = "
    SELECT
        mi.id,
        mi.item_name,
        mi.description,
        mi.price,
        mi.image,
        mi.is_available,
        c.category_name,
        GROUP_CONCAT(
            DISTINCT a.allergen_name
            ORDER BY a.allergen_name
            SEPARATOR ', '
        ) AS allergens
    FROM menu_items mi
    LEFT JOIN categories c
        ON mi.category_id = c.id
    LEFT JOIN menu_item_ingredients mii
        ON mi.id = mii.menu_item_id
    LEFT JOIN ingredient_allergens ia
        ON mii.ingredient_id = ia.ingredient_id
    LEFT JOIN allergens a
        ON ia.allergen_id = a.id
    WHERE mi.is_deleted = 0
    GROUP BY
        mi.id,
        mi.item_name,
        mi.description,
        mi.price,
        mi.image,
        mi.is_available,
        c.category_name
    ORDER BY
        c.category_name ASC,
        mi.item_name ASC
";

$result = $conn->query($sql);


if (!$result) {
    $result = $conn->query("
        SELECT
            mi.id,
            mi.item_name,
            mi.description,
            mi.price,
            mi.image,
            mi.is_available,
            c.category_name,
            NULL AS allergens
        FROM menu_items mi
        LEFT JOIN categories c
            ON mi.category_id = c.id
        WHERE mi.is_deleted = 0
        ORDER BY
            c.category_name ASC,
            mi.item_name ASC
    ");
}


if (!$result) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve menu items."
    ]);

    $conn->close();
    exit;
}


$items = [];
$categories = [];

while ($item = $result->fetch_assoc()) {

    
    if (empty($item["category_name"])) {
        $item["category_name"] = "Uncategorized";
    }

    
    $item["id"] = (int) $item["id"];
    $item["price"] = (float) $item["price"];
    $item["is_available"] = (int) $item["is_available"];

    $items[] = $item;

    
    if (!in_array($item["category_name"], $categories, true)) {
        $categories[] = $item["category_name"];
    }
}


echo json_encode([
    "success" => true,
    "categories" => $categories,
    "items" => $items
], JSON_UNESCAPED_UNICODE);

$result->free();
$conn->close();

?>
