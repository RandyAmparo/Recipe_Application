CREATE DATABASE IF NOT EXISTS recipe_db;
USE recipe_db;

CREATE TABLE IF NOT EXISTS recipes (
    recipe_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(45) NOT NULL,
    recipe_name VARCHAR(100) NOT NULL,
    ingredients TEXT NOT NULL,
    instructions TEXT NOT NULL,
    category ENUM('Breakfast', 'Lunch', 'Dinner', 'Dessert') NOT NULL,
    cook_time INT NOT NULL CHECK (cook_time BETWEEN 1 AND 1440)
);

INSERT INTO recipes (user_name, recipe_name, ingredients, instructions, category, cook_time) VALUES
('Alex Rivera', 'Pancakes', 'Flour, milk, eggs, baking powder', 'Mix ingredients. Pour batter onto a hot pan and flip when bubbles appear.', 'Breakfast', 20),
('Maya Chen', 'Tomato Pasta', 'Pasta, tomatoes, garlic, olive oil', 'Boil pasta. Cook tomatoes and garlic in oil. Combine and serve.', 'Dinner', 25),
('Jordan Lee', 'Fruit Salad', 'Strawberries, grapes, apples', 'Wash and chop fruit. Mix in a bowl.', 'Dessert', 10);

SELECT * FROM recipes ORDER BY recipe_id DESC;
