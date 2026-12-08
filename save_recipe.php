<?php
    require_once "classes/database.php";
    require_once "classes/recipes.php";

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        header("Location: index.php");
        exit;
    }

    $username = trim($_POST["user_name"] ?? "");
    $recipe_name = trim($_POST["recipe_name"] ?? "");
    $ingredients = trim($_POST["ingredients"] ?? "");
    $instructions = trim($_POST["instructions"] ?? "");
    $category = $_POST["category"] ?? "";
    $cook_time = filter_var($_POST["cook_time"] ?? "", FILTER_VALIDATE_INT);

    if (!$username || strlen($username) > 45 || !$recipe_name || strlen($recipe_name) > 100 || !$ingredients || !$instructions ||
        !in_array($category, ["Breakfast", "Lunch", "Dinner", "Dessert"], true) || $cook_time < 1 || $cook_time > 1440) {
        exit("Please enter valid recipe information.");
    }

    $db = new Database();
    $conn = $db->connect();
    $recipe = new Recipe($conn);
    $recipe->addRecipe($username, $recipe_name, $ingredients, $instructions, $category, $cook_time);

    header("Location: index.php");
    exit;
