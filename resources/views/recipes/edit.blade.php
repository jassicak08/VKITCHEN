<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Recipe</title>
</head>
<body>
    <h1>Edit Recipe</h1>

    <form action="{{ route('recipe.update', $recipe->id) }}" method="POST">
        @csrf
        @method('POST')

        <div>
            <label for="name">Recipe Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name', $recipe->name) }}" required>
        </div>

        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description" required>{{ old('description', $recipe->description) }}</textarea>
        </div>

        <div>
            <label for="type">Type (French, Italian, etc.):</label>
            <select name="type" id="type" required>
                <option value="French" {{ $recipe->type == 'French' ? 'selected' : '' }}>French</option>
                <option value="Italian" {{ $recipe->type == 'Italian' ? 'selected' : '' }}>Italian</option>
                <option value="Chinese" {{ $recipe->type == 'Chinese' ? 'selected' : '' }}>Chinese</option>
                <option value="Indian" {{ $recipe->type == 'Indian' ? 'selected' : '' }}>Indian</option>
                <option value="Mexican" {{ $recipe->type == 'Mexican' ? 'selected' : '' }}>Mexican</option>
                <option value="others" {{ $recipe->type == 'others' ? 'selected' : '' }}>Others</option>
            </select>
        </div>

        <div>
            <label for="cookingtime">Cooking Time (in minutes):</label>
            <input type="number" name="cookingtime" id="cookingtime" value="{{ old('cookingtime', $recipe->cookingtime) }}" required>
        </div>

        <div>
            <label for="ingredients">Ingredients:</label>
            <textarea name="ingredients" id="ingredients" required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
        </div>

        <div>
            <label for="instructions">Instructions:</label>
            <textarea name="instructions" id="instructions" required>{{ old('instructions', $recipe->instructions) }}</textarea>
        </div>

        <div>
            <button type="submit">Update</button>
        </div>
    </form>

    <a href="{{ route('recipe.show', $recipe->id) }}">Back to Recipe</a>
</body>
</html>
