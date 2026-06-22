<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Recipes</title>
</head>
<body>
    <h1>Search Recipes</h1>

    <form action="{{ route('recipe.search') }}" method="GET">
        <input type="text" name="query" placeholder="Search by name or type" required>
        <button type="submit">Search</button>
    </form>

    @if($recipes->count() > 0)
        <ul>
            @foreach($recipes as $recipe)
                <li>
                    <a href="{{ route('recipe.show', $recipe->id) }}">{{ $recipe->name }}</a>
                    <p>{{ $recipe->description }}</p>
                </li>
            @endforeach
        </ul>
    @else
        <p>No recipes found</p>
    @endif
</body>
</html>
