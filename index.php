<?php
    require_once "classes/database.php";
    require_once "classes/recipes.php";

    $db = new Database();
    $conn = $db->connect();
    $recipe = new Recipe($conn);
    $recipes = $recipe->getRecipes();

    $pageTitle = "Recipes";
    include "header.php";
?>
<main class="container">
    <section class="panel">
        <h1>Share a Recipe</h1>
        <form action="save_recipe.php" method="POST">
            <label for="user_name">Your name</label>
            <input id="user_name" name="user_name" type="text" maxlength="45" placeholder="Enter your name" required>

            <label for="recipe_name">Recipe name</label>
            <input id="recipe_name" name="recipe_name" type="text" maxlength="100" placeholder="Example: Chicken Alfredo" required>

            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">Choose a category</option>
                <option value="Breakfast">Breakfast</option>
                <option value="Lunch">Lunch</option>
                <option value="Dinner">Dinner</option>
                <option value="Dessert">Dessert</option>
            </select>

            <label for="cook_time">Cooking time (minutes)</label>
            <input id="cook_time" name="cook_time" type="number" min="1" max="1440" placeholder="30" required>

            <label for="ingredients">Ingredients</label>
            <textarea id="ingredients" name="ingredients" rows="4" placeholder="List your ingredients..." required></textarea>

            <label for="instructions">Instructions</label>
            <textarea id="instructions" name="instructions" rows="5" placeholder="Explain how to prepare the recipe..." required></textarea>

            <button type="submit">Save Recipe</button>
        </form>
    </section>

    <section class="panel">
        <h2>Previous Recipes</h2>
        <?php foreach ($recipes as $row): ?>
            <article class="recipe">
                <h3><?php echo htmlspecialchars($row["recipe_name"]); ?></h3>
                <p>By <?php echo htmlspecialchars($row["user_name"]); ?> | <?php echo htmlspecialchars($row["category"]); ?> | <?php echo htmlspecialchars($row["cook_time"]); ?> minutes</p>
                <strong>Ingredients</strong>
                <p><?php echo nl2br(htmlspecialchars($row["ingredients"])); ?></p>
                <strong>Instructions</strong>
                <p><?php echo nl2br(htmlspecialchars($row["instructions"])); ?></p>
            </article>
        <?php endforeach; ?>
    </section>
</main>
<?php include "footer.php"; ?>
