<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::all(); 
        return view('recipes.index', compact('recipes'));
    }

    public function show($id)
    {
        $recipe = Recipe::findOrFail($id); 
        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        return view('recipes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'type'        => 'required',
            'cookingtime' => 'required|integer',
            'ingredients' => 'required',
            'instructions'=> 'required',
            'image'       => 'nullable|image'
        ]);

        $recipe = new Recipe;
        $recipe->name = $request->name;
        $recipe->description = $request->description;
        $recipe->type = $request->type;
        $recipe->cookingtime = $request->cookingtime;
        $recipe->ingredients = $request->ingredients;
        $recipe->instructions = $request->instructions;
        $recipe->uid = Auth::id(); 

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('public/images');
            $recipe->image = basename($imagePath);
        }

        $recipe->save();

        return redirect()->route('home')->with('success', 'Recipe added successfully!');
    }

    public function edit($id)
    {
        $recipe = Recipe::findOrFail($id);
        
        if ($recipe->uid != Auth::id()) {
            return redirect()->route('home')->with('error', 'You are not authorized to edit this recipe.');
        }

        return view('recipes.edit', compact('recipe'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'type'        => 'required',
            'cookingtime' => 'required|integer',
            'ingredients' => 'required',
            'instructions'=> 'required',
            'image'       => 'nullable|image'
        ]);

        $recipe = Recipe::findOrFail($id);

        if ($recipe->uid != Auth::id()) {
            return redirect()->route('home')->with('error', 'You are not authorized to update this recipe.');
        }

        $recipe->name = $request->name;
        $recipe->description = $request->description;
        $recipe->type = $request->type;
        $recipe->cookingtime = $request->cookingtime;
        $recipe->ingredients = $request->ingredients;
        $recipe->instructions = $request->instructions;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('public/images');
            $recipe->image = basename($imagePath);
        }

        $recipe->save();

        return redirect()->route('home')->with('success', 'Recipe updated successfully!');
    }
}
