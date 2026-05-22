<?php

namespace App\Controllers;

use App\Services\RecipeApiService;

class RecipeController extends BaseController
{
    protected $apiService;

    public function __construct()
    {
        $this->apiService = new RecipeApiService();
    }

    /**
     * Shows lists of recipes and handles search queries.
     */
    public function index(): string
    {
        $search = $this->request->getVar('search');
        
        // Clean search input
        $search = $search ? trim((string)$search) : null;

        $recipes = $this->apiService->getRecipes($search);
        $isFallback = $this->apiService->isFallback();

        return view('recipes/index', [
            'recipes'    => $recipes,
            'search'     => $search,
            'isFallback' => $isFallback,
            'title'      => 'ResepNusantara - Temukan Resep Kuliner Tradisional Terbaik'
        ]);
    }

    /**
     * Shows a single recipe detail with ingredients and steps.
     */
    public function detail(string $id): string
    {
        $recipe = $this->apiService->getRecipeDetail($id);
        
        if (!$recipe) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Resep tidak ditemukan.");
        }

        $ingredients = $this->apiService->getRecipeIngredients($id);
        $steps = $this->apiService->getRecipeSteps($id);
        $isFallback = $this->apiService->isFallback();

        // Use name or title for title tag
        $recipeName = $recipe['name'] ?? $recipe['title'] ?? 'Detail Resep';

        return view('recipes/detail', [
            'recipe'      => $recipe,
            'ingredients' => $ingredients,
            'steps'       => $steps,
            'isFallback'  => $isFallback,
            'title'       => $recipeName . ' - ResepNusantara'
        ]);
    }
}
