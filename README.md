# Randy’s Kitchen — Recipe Application

A simple PHP, HTML, CSS and MySQL application based on the original movie review project.

## Setup
1. Extract the recipe_app folder into C:/xampp/htdocs/.
2. Start Apache and MySQL in XAMPP.
3. Import recipe_db.sql once in phpMyAdmin (http://localhost/phpmyadmin).
4. Check classes/database.php if your MySQL password differs from the default empty XAMPP password.
5. Open http://localhost/Recipe_Application/.

## Usage
Fill out the recipe form and click Save Recipe. The submitted recipe appears in Previous Recipes.

The unused ratingHandler.php from the original is omitted; save_recipe.php handles the form.
