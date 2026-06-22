<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Kitchen</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #333;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }

        nav .title {
            font-size: 1.5rem;
            font-weight: bold;
        }

        nav .links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }

        nav .links a:hover {
            text-decoration: underline;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
        }

        ul {
            list-style-type: none;
            padding: 0;
            max-width: 800px;
            margin: 20px auto;
        }

        li {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }

        img {
            display: block;
            margin: 0 auto 10px;
        }
    </style>
</head>
<body>


    <nav>
        <div class="title">Visual Kitchen</div>
        <div class="links">
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('recipe.search') }}">Search</a>
        </div>
    </nav>


    <h1>All Recipes</h1>

    <ul>
        @foreach($recipes as $recipe)
            <li>
                {{-- Recipe Image --}}
                <img src="{{ asset('images/' . $recipe->image) }}" 
                     alt="{{ $recipe->name }}" width="200">

                {{-- Recipe Name (link to show page) --}}
                <a href="{{ route('recipe.show', $recipe->id) }}">{{ $recipe->name }}</a>

                {{-- Description and Type --}}
                <p>{{ $recipe->description }}</p>
                <p>Type: {{ $recipe->type }}</p>
            </li>
        @endforeach
    </ul>

    <div style="text-align:center;">
        <a href="{{ route('recipe.create') }}">Create New Recipe</a>
    </div>

</body>
</html>


