<?php

namespace App\Controllers;

use App\Models\FavoriteModel;
use App\Models\SearchHistoryModel;
use App\Services\RecipeApiService;
use CodeIgniter\Exceptions\PageNotFoundException;

class RecipeController extends BaseController
{
    private const API_SOURCE = 'Indonesia Food API';

    protected RecipeApiService $apiService;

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
        $search = $search ? trim((string) $search) : null;

        $recipes = $this->apiService->getRecipes($search);
        $isFallback = $this->apiService->isFallback();

        if ($search !== null && $search !== '') {
            $this->storeSearchHistory($search, count($recipes));
        }

        return view('recipes/index', [
            'recipes'    => $recipes,
            'search'     => $search,
            'isFallback' => $isFallback,
            'title'      => 'ResepNusantara - Temukan Resep Kuliner Tradisional Terbaik',
        ]);
    }

    /**
     * Shows a single recipe detail with ingredients and steps.
     */
    public function detail(string $id): string
    {
        $recipe = $this->apiService->getRecipeDetail($id);

        if (! $recipe) {
            throw PageNotFoundException::forPageNotFound('Resep tidak ditemukan.');
        }

        $ingredients = $this->apiService->getRecipeIngredients($id);
        $steps = $this->apiService->getRecipeSteps($id);
        $isFallback = $this->apiService->isFallback();
        $recipeName = $recipe['name'] ?? $recipe['title'] ?? 'Detail Resep';

        return view('recipes/detail', [
            'recipe'      => $recipe,
            'ingredients' => $ingredients,
            'steps'       => $steps,
            'isFallback'  => $isFallback,
            'title'       => $recipeName . ' - ResepNusantara',
        ]);
    }

    public function favorites(): string
    {
        $favoriteModel = new FavoriteModel();

        return view('recipes/favorites', [
            'title'      => 'Resep Favorit - ResepNusantara',
            'favorites'  => $favoriteModel->orderBy('created_at', 'DESC')->findAll(),
            'isFallback' => false,
        ]);
    }

    public function saveFavorite()
    {
        $recipeId = trim((string) $this->request->getPost('recipe_id'));

        if ($recipeId === '') {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $favoriteModel = new FavoriteModel();

        if ($favoriteModel->where('recipe_id', $recipeId)->first() !== null) {
            return redirect()->to('/favorit')->with('info', 'Resep sudah ada di daftar favorit.');
        }

        $saved = $favoriteModel->insert([
            'recipe_id'   => $recipeId,
            'recipe_name' => trim((string) $this->request->getPost('recipe_name')),
            'image_url'   => trim((string) $this->request->getPost('image_url')),
            'source'      => self::API_SOURCE,
        ]);

        if ($saved === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
        }

        return redirect()->to('/favorit')->with('success', 'Resep berhasil disimpan ke favorit.');
    }

    public function deleteFavorite(int $id)
    {
        $favoriteModel = new FavoriteModel();

        if ($favoriteModel->find($id) === null) {
            return redirect()->to('/favorit')->with('error', 'Data tidak ditemukan.');
        }

        $favoriteModel->delete($id);

        return redirect()->to('/favorit')->with('success', 'Resep berhasil dihapus dari favorit.');
    }

    public function searchHistories(): string
    {
        $historyModel = new SearchHistoryModel();

        return view('recipes/search_histories', [
            'title'      => 'Riwayat Pencarian - ResepNusantara',
            'histories'  => $historyModel->orderBy('created_at', 'DESC')->findAll(),
            'isFallback' => false,
        ]);
    }

    private function storeSearchHistory(string $keyword, int $resultCount): void
    {
        if ($keyword === '') {
            return;
        }

        try {
            (new SearchHistoryModel())->insert([
                'keyword'      => $keyword,
                'result_count' => $resultCount,
            ]);
        } catch (\Throwable) {
            // Pencarian tetap berjalan walaupun penyimpanan riwayat lokal gagal.
        }
    }
}
