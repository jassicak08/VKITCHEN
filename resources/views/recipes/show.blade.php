<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $recipe->name }}</title>
</head>
<body>
    <h1>{{ $recipe->name }}</h1>
    <p><strong>Type:</strong> {{ $recipe->type }}</p>
    <p><strong>Description:</strong> {{ $recipe->description }}</p>
    <p><strong>Cooking Time:</strong> {{ $recipe->cookingtime }} minutes</p>
    <p><strong>Ingredients:</strong> {{ $recipe->ingredients }}</p>
    <p><strong>Instructions:</strong> {{ $recipe->instructions }}</p>

    <a href="{{ route('recipe.edit', $recipe->id) }}">Edit Recipe</a>
    <a href="{{ route('home') }}">Back to Recipes List</a>
</body>
</html>
