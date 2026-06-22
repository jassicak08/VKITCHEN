<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Recipe</title>
</head>
<body>
    <h1>Create a New Recipe</h1>

    <form action="{{ route('recipe.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Recipe Name:</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description" required></textarea>
        </div>

        <div>
            <label for="type">Type (French, Italian, etc.):</label>
            <select name="type" id="type" required>
                <option value="French">French</option>
                <option value="Italian">Italian</option>
                <option value="Chinese">Chinese</option>
                <option value="Indian">Indian</option>
                <option value="Mexican">Mexican</option>
                <option value="others">Others</option>
            </select>
        </div>

        <div>
            <label for="cookingtime">Cooking Time (in minutes):</label>
            <input type="number" name="cookingtime" id="cookingtime" required>
        </div>

        <div>
            <label for="ingredients">Ingredients:</label>
            <textarea name="ingredients" id="ingredients" required></textarea>
        </div>

        <div>
            <label for="instructions">Instructions:</label>
            <textarea name="instructions" id="instructions" required></textarea>
        </div>

        <div>
            <button type="submit">Submit</button>
        </div>
    </form>

    <a href="{{ route('home') }}">Back to Home</a>
</body>
</html>
