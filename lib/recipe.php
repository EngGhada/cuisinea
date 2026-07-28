<?php

function getRecipeById(PDO $pdo, int $id): array|false
{
    $query = $pdo->prepare('SELECT * FROM recipes WHERE id = :id');
    $query->bindValue(':id', $id, PDO::PARAM_INT);
    $query->execute();

    return $query->fetch();
}

function getRecipeImage(?string $image): string
{
    return $image
        ? _RECIPES_IMG_PATH_ . $image
        : _ASSETS_IMG_PATH_ . 'recipe_default.jpg';
}

function getRecipes(PDO $pdo, ?int $limit = null): array
{
    $sql = 'SELECT * FROM recipes ORDER BY id DESC';

    if ($limit !== null) {
        $sql .= ' LIMIT :limit';
    }

    $query = $pdo->prepare($sql);

    if ($limit !== null) {
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
    }

    $query->execute();

    return $query->fetchAll();
}

function saveRecipe(
    PDO $pdo,
    int $category,
    string $title,
    string $description,
    string $ingredients,
    string $instructions,
    ?string $image
): bool {
    $sql = <<<'SQL'
        INSERT INTO recipes
            (category_id, title, description, ingredients, instructions, image)
        VALUES
            (:category_id, :title, :description, :ingredients, :instructions, :image)
        SQL;

    $query = $pdo->prepare($sql);

    return $query->execute([
        'category_id' => $category,
        'title' => trim($title),
        'description' => trim($description),
        'ingredients' => trim($ingredients),
        'instructions' => trim($instructions),
        'image' => $image,
    ]);
}
