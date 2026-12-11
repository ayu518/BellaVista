
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startStaffSession();

header("Content-Type: application/json");


if (
    !isset($_SESSION["staff_id"]) ||
    ($_SESSION["staff_role"] ?? "") !== "kitchen"
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Access denied."
    ]);

    exit;
}


function respond($success, $message, $extra = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));

    exit;
}


function getSelectedIds($values): array
{
    if (!is_array($values)) {
        return [];
    }

    $ids = [];

    foreach ($values as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT);

        if ($id !== false && $id > 0) {
            $ids[] = (int)$id;
        }
    }

    return array_values(array_unique($ids));
}


function validateIds($conn, string $table, array $ids): bool
{
    $allowedTables = [
        "allergens",
        "ingredients"
    ];

    if (!in_array($table, $allowedTables, true)) {
        return false;
    }

    if (!$ids) {
        return true;
    }

    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $stmt = $conn->prepare(
        "SELECT id FROM {$table} WHERE id IN ({$placeholders})"
    );

    $types = str_repeat("i", count($ids));

    $stmt->bind_param($types, ...$ids);
    $stmt->execute();

    $result = $stmt->get_result();

    $found = $result->num_rows;

    $stmt->close();

    return $found === count($ids);
}


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    try {

        
        $allergenResult = $conn->query("
            SELECT id, allergen_name
            FROM allergens
            ORDER BY allergen_name
        ");

        if (!$allergenResult) {
            throw new Exception("Unable to load allergens.");
        }

        $allergens = $allergenResult->fetch_all(MYSQLI_ASSOC);

        
        $ingredientResult = $conn->query("
            SELECT id, ingredient_name
            FROM ingredients
            ORDER BY ingredient_name
        ");

        if (!$ingredientResult) {
            throw new Exception("Unable to load ingredients.");
        }

        $ingredients = $ingredientResult->fetch_all(MYSQLI_ASSOC);

        
        $menuResult = $conn->query("
            SELECT id, item_name
            FROM menu_items
            ORDER BY item_name
        ");

        if (!$menuResult) {
            throw new Exception("Unable to load menu items.");
        }

        $menuItems = $menuResult->fetch_all(MYSQLI_ASSOC);

        
        $selectedIngredient = max(
            0,
            (int)($_GET["ingredient_id"] ?? 0)
        );

        $assignedAllergens = [];

        if ($selectedIngredient > 0) {

            $stmt = $conn->prepare("
                SELECT allergen_id
                FROM ingredient_allergens
                WHERE ingredient_id = ?
            ");

            $stmt->bind_param("i", $selectedIngredient);
            $stmt->execute();

            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $assignedAllergens[] = (int)$row["allergen_id"];
            }

            $stmt->close();
        }

        
        $selectedMenuItem = max(
            0,
            (int)($_GET["menu_item_id"] ?? 0)
        );

        $assignedIngredients = [];

        if ($selectedMenuItem > 0) {

            $stmt = $conn->prepare("
                SELECT ingredient_id
                FROM menu_item_ingredients
                WHERE menu_item_id = ?
            ");

            $stmt->bind_param("i", $selectedMenuItem);
            $stmt->execute();

            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $assignedIngredients[] = (int)$row["ingredient_id"];
            }

            $stmt->close();
        }

        
        $selectedAllergen = max(
            0,
            (int)($_GET["allergen_id"] ?? 0)
        );

        $selectedAllergenName = "";
        $detectedItems = [];

        if ($selectedAllergen > 0) {

            foreach ($allergens as $allergen) {

                if ((int)$allergen["id"] === $selectedAllergen) {
                    $selectedAllergenName = $allergen["allergen_name"];
                    break;
                }

            }

            if ($selectedAllergenName !== "") {

                $stmt = $conn->prepare("
                    SELECT
                        m.id,
                        m.item_name,
                        m.price,
                        m.is_available,
                        c.category_name,

                        GROUP_CONCAT(
                            DISTINCT i.ingredient_name
                            ORDER BY i.ingredient_name
                            SEPARATOR ', '
                        ) AS ingredients

                    FROM menu_items m

                    LEFT JOIN categories c
                        ON m.category_id = c.id

                    LEFT JOIN menu_item_ingredients mi
                        ON m.id = mi.menu_item_id

                    LEFT JOIN ingredients i
                        ON mi.ingredient_id = i.id

                    WHERE m.id IN (

                        SELECT DISTINCT mi2.menu_item_id

                        FROM menu_item_ingredients mi2

                        INNER JOIN ingredient_allergens ia
                            ON mi2.ingredient_id = ia.ingredient_id

                        WHERE ia.allergen_id = ?

                    )

                    GROUP BY
                        m.id,
                        m.item_name,
                        m.price,
                        m.is_available,
                        c.category_name

                    ORDER BY m.item_name
                ");

                $stmt->bind_param("i", $selectedAllergen);
                $stmt->execute();

                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {

                    $detectedItems[] = [
                        "id" => (int)$row["id"],
                        "item_name" => $row["item_name"],
                        "price" => (float)$row["price"],
                        "is_available" => (int)$row["is_available"],
                        "category_name" => $row["category_name"],
                        "ingredients" => $row["ingredients"]
                    ];

                }

                $stmt->close();
            }
        }

        respond(true, "Allergen information loaded.", [
            "allergens" => $allergens,
            "ingredients" => $ingredients,
            "menu_items" => $menuItems,

            "selected_ingredient" => $selectedIngredient,
            "assigned_allergens" => $assignedAllergens,

            "selected_menu_item" => $selectedMenuItem,
            "assigned_ingredients" => $assignedIngredients,

            "selected_allergen" => $selectedAllergen,
            "selected_allergen_name" => $selectedAllergenName,
            "detected_items" => $detectedItems
        ]);

    } catch (Throwable $e) {

        error_log("Kitchen allergen loading error: " . $e->getMessage());

        respond(
            false,
            "Unable to load allergen information.",
            [],
            500
        );

    }
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    respond(
        false,
        "Method not allowed.",
        [],
        405
    );

}


requireCsrfToken();

try {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if (!is_array($data)) {
        throw new Exception("Invalid request data.");
    }

    $action = $data["action"] ?? "";

    
    if ($action === "add_ingredient") {

        $ingredientName = trim(
            $data["ingredient_name"] ?? ""
        );

        $selectedAllergens = getSelectedIds(
            $data["allergens"] ?? []
        );

        if ($ingredientName === "") {
            throw new Exception("Please enter an ingredient name.");
        }

        if (mb_strlen($ingredientName) > 100) {
            throw new Exception("Ingredient name is too long.");
        }

        if (!validateIds($conn, "allergens", $selectedAllergens)) {
            throw new Exception("One or more selected allergens are invalid.");
        }

        $check = $conn->prepare("
            SELECT id
            FROM ingredients
            WHERE LOWER(ingredient_name) = LOWER(?)
            LIMIT 1
        ");

        $check->bind_param("s", $ingredientName);
        $check->execute();

        $existing = $check->get_result()->fetch_assoc();

        $check->close();

        if ($existing) {
            throw new Exception("This ingredient already exists.");
        }

        $conn->begin_transaction();

        try {

            $stmt = $conn->prepare("
                INSERT INTO ingredients (ingredient_name)
                VALUES (?)
            ");

            $stmt->bind_param("s", $ingredientName);
            $stmt->execute();

            $ingredientId = $conn->insert_id;

            $stmt->close();

            if ($selectedAllergens) {

                $insert = $conn->prepare("
                    INSERT INTO ingredient_allergens
                    (ingredient_id, allergen_id)
                    VALUES (?, ?)
                ");

                foreach ($selectedAllergens as $allergenId) {

                    $insert->bind_param(
                        "ii",
                        $ingredientId,
                        $allergenId
                    );

                    $insert->execute();
                }

                $insert->close();
            }

            $conn->commit();

        } catch (Throwable $e) {

            $conn->rollback();
            throw $e;

        }

        $message = "Ingredient added successfully!";
    }

    
    elseif ($action === "save_ingredient_allergens") {

        $ingredientId = (int)($data["ingredient_id"] ?? 0);

        $selectedAllergens = getSelectedIds(
            $data["allergens"] ?? []
        );

        if ($ingredientId <= 0) {
            throw new Exception("Invalid ingredient.");
        }

        $check = $conn->prepare("
            SELECT id
            FROM ingredients
            WHERE id = ?
        ");

        $check->bind_param("i", $ingredientId);
        $check->execute();

        $exists = $check->get_result()->fetch_assoc();

        $check->close();

        if (!$exists) {
            throw new Exception("Invalid ingredient.");
        }

        if (!validateIds($conn, "allergens", $selectedAllergens)) {
            throw new Exception("One or more selected allergens are invalid.");
        }

        $conn->begin_transaction();

        try {

            $delete = $conn->prepare("
                DELETE FROM ingredient_allergens
                WHERE ingredient_id = ?
            ");

            $delete->bind_param("i", $ingredientId);
            $delete->execute();
            $delete->close();

            if ($selectedAllergens) {

                $insert = $conn->prepare("
                    INSERT INTO ingredient_allergens
                    (ingredient_id, allergen_id)
                    VALUES (?, ?)
                ");

                foreach ($selectedAllergens as $allergenId) {

                    $insert->bind_param(
                        "ii",
                        $ingredientId,
                        $allergenId
                    );

                    $insert->execute();
                }

                $insert->close();
            }

            $conn->commit();

        } catch (Throwable $e) {

            $conn->rollback();
            throw $e;

        }

        $message = "Ingredient allergen information updated!";
    }

    
    elseif ($action === "save_menu_ingredients") {

        $menuItemId = (int)($data["menu_item_id"] ?? 0);

        $selectedIngredients = getSelectedIds(
            $data["ingredients"] ?? []
        );

        if ($menuItemId <= 0) {
            throw new Exception("Invalid menu item.");
        }

        $check = $conn->prepare("
            SELECT id
            FROM menu_items
            WHERE id = ?
        ");

        $check->bind_param("i", $menuItemId);
        $check->execute();

        $exists = $check->get_result()->fetch_assoc();

        $check->close();

        if (!$exists) {
            throw new Exception("Invalid menu item.");
        }

        if (!validateIds($conn, "ingredients", $selectedIngredients)) {
            throw new Exception("One or more selected ingredients are invalid.");
        }

        $conn->begin_transaction();

        try {

            $delete = $conn->prepare("
                DELETE FROM menu_item_ingredients
                WHERE menu_item_id = ?
            ");

            $delete->bind_param("i", $menuItemId);
            $delete->execute();
            $delete->close();

            if ($selectedIngredients) {

                $insert = $conn->prepare("
                    INSERT INTO menu_item_ingredients
                    (menu_item_id, ingredient_id)
                    VALUES (?, ?)
                ");

                foreach ($selectedIngredients as $ingredientId) {

                    $insert->bind_param(
                        "ii",
                        $menuItemId,
                        $ingredientId
                    );

                    $insert->execute();
                }

                $insert->close();
            }

            $conn->commit();

        } catch (Throwable $e) {

            $conn->rollback();
            throw $e;

        }

        $message = "Menu item ingredients saved successfully!";
    }

    else {

        throw new Exception("Invalid action.");

    }

    
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    respond(true, $message, [
        "csrf_token" => $_SESSION["csrf_token"]
    ]);

} catch (Throwable $e) {

    error_log("Kitchen allergen update error: " . $e->getMessage());

    $message = $e->getMessage();

    
    if (
        !str_contains($message, "ingredient") &&
        !str_contains($message, "allergen") &&
        !str_contains($message, "menu item") &&
        !str_contains($message, "Invalid")
    ) {
        $message = "Unable to save the allergen information.";
    }

    respond(false, $message, [], 400);

}

?>
