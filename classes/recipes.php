
<?php
class Recipe
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addRecipe($username, $recipe_name, $ingredients, 
                              $instructions, $category, $cook_time)
    {
        $sql = 'INSERT INTO recipes 
                (user_name, recipe_name, ingredients, instructions, category, cook_time)
                VALUES (?, ?, ?, ?, ?, ?)';

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param('sssssi', $username, $recipe_name, 
                          $ingredients, $instructions, $category, $cook_time);

        $stmt->execute();
        $stmt->close();
    }

    public function getRecipes()
    {
        $sql = 'SELECT * FROM recipes ORDER BY recipe_id DESC';

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>