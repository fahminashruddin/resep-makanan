<?php

namespace App\Controllers;

use App\Models\FavoriteModel;
use App\Models\SearchHistoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class RecipeController extends BaseController
{
    private const API_BASE_URL = 'https://api-indo-resep.vercel.app/api';
    private const API_SOURCE   = 'Indonesia Food API';

    public function index(): string
    {
        $keyword = trim((string) $this->request->getGet('keyword'));
        $recipes = $keyword === ''
            ? $this->fetchRecipes()
            : $this->searchRecipes($keyword);

        if ($keyword !== '') {
            $this->storeSearchHistory($keyword, count($recipes));
        }

        return view('recipes/index', [
            'title'   => 'ResepNusantara',
            'keyword' => $keyword,
            'recipes' => $recipes,
        ]);
    }

    public function detail(string $recipeId): string
    {
        $recipe = $this->fetchRecipeDetail($recipeId);

        if ($recipe === null) {
            throw PageNotFoundException::forPageNotFound('Resep tidak ditemukan.');
        }

        return view('recipes/detail', [
            'title'  => $recipe['name'],
            'recipe' => $recipe,
        ]);
    }

    public function favorites(): string
    {
        $favoriteModel = new FavoriteModel();

        return view('recipes/favorites', [
            'title'     => 'Resep Favorit',
            'favorites' => $favoriteModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function saveFavorite()
    {
        $recipeId = trim((string) $this->request->getPost('recipe_id'));

        if ($recipeId === '') {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $favoriteModel = new FavoriteModel();
        $existing = $favoriteModel->where('recipe_id', $recipeId)->first();

        if ($existing !== null) {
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
        $favorite = $favoriteModel->find($id);

        if ($favorite === null) {
            return redirect()->to('/favorit')->with('error', 'Data tidak ditemukan.');
        }

        $favoriteModel->delete($id);

        return redirect()->to('/favorit')->with('success', 'Resep berhasil dihapus dari favorit.');
    }

    public function searchHistories(): string
    {
        $historyModel = new SearchHistoryModel();

        return view('recipes/search_histories', [
            'title'     => 'Riwayat Pencarian',
            'histories' => $historyModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    private function fetchRecipes(): array
    {
        $payload = $this->requestApi('/recipes');

        return $this->normalizeRecipeList($payload, true);
    }

    private function searchRecipes(string $keyword): array
    {
        $payload = $this->requestApi('/recipes', ['search' => $keyword]);
        $recipes = $this->normalizeRecipeList($payload);

        if ($recipes === []) {
            $payload = $this->requestApi('/search', ['q' => $keyword]);
            $recipes = $this->normalizeRecipeList($payload);
        }

        if ($recipes === []) {
            $recipes = array_values(array_filter($this->fallbackRecipes(), static function (array $recipe) use ($keyword): bool {
                return stripos($recipe['name'], $keyword) !== false;
            }));
        }

        return $recipes;
    }

    private function fetchRecipeDetail(string $recipeId): ?array
    {
        $payload = $this->requestApi('/recipes/' . rawurlencode($recipeId));
        $detail = $payload['data'] ?? $payload['recipe'] ?? $payload;
        $recipe = is_array($detail) ? $this->normalizeRecipe($detail) : null;

        if ($recipe !== null) {
            return $recipe;
        }

        foreach ($this->fallbackRecipes() as $fallbackRecipe) {
            if ($fallbackRecipe['id'] === $recipeId) {
                return $fallbackRecipe;
            }
        }

        return null;
    }

    private function requestApi(string $path, array $query = []): array
    {
        try {
            $client = service('curlrequest', [
                'baseURI' => self::API_BASE_URL,
                'timeout' => 8,
            ]);

            $response = $client->get($path, ['query' => $query]);
            $decoded = json_decode((string) $response->getBody(), true);

            return is_array($decoded) ? $decoded : [];
        } catch (\Throwable) {
            return [];
        }
    }

    private function normalizeRecipeList(array $payload, bool $useFallback = false): array
    {
        $items = $payload['data'] ?? $payload['results'] ?? $payload['recipes'] ?? $payload;

        if (! is_array($items)) {
            return [];
        }

        $recipes = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $recipe = $this->normalizeRecipe($item);

            if ($recipe !== null) {
                $recipes[] = $recipe;
            }
        }

        if ($recipes !== []) {
            return $recipes;
        }

        return $useFallback ? $this->fallbackRecipes() : [];
    }

    private function normalizeRecipe(array $item): ?array
    {
        $id = (string) ($item['id'] ?? $item['key'] ?? $item['slug'] ?? $item['recipe_id'] ?? '');
        $name = (string) ($item['name'] ?? $item['title'] ?? $item['recipe_name'] ?? '');

        if ($id === '' || $name === '') {
            return null;
        }

        return [
            'id'          => $id,
            'name'        => $name,
            'image_url'   => (string) ($item['image'] ?? $item['thumb'] ?? $item['thumbnail'] ?? $item['image_url'] ?? ''),
            'description' => (string) ($item['description'] ?? $item['desc'] ?? ''),
            'ingredients' => $this->normalizeSteps($item['ingredients'] ?? $item['ingredient'] ?? []),
            'steps'       => $this->normalizeSteps($item['steps'] ?? $item['step'] ?? $item['instructions'] ?? []),
        ];
    }

    private function normalizeSteps(mixed $value): array
    {
        if (is_string($value)) {
            return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value))));
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(static fn ($item): string => trim((string) $item), $value)));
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
            // Searching should still work even if local history storage is unavailable.
        }
    }

    private function fallbackRecipes(): array
    {
        return [
            [
                'id'          => 'nasi-goreng',
                'name'        => 'Nasi Goreng',
                'image_url'   => '',
                'description' => 'Resep contoh untuk menguji fitur favorit dan riwayat pencarian.',
                'ingredients' => ['Nasi putih', 'Bawang merah', 'Bawang putih', 'Kecap manis', 'Telur'],
                'steps'       => ['Tumis bumbu sampai harum.', 'Masukkan telur dan nasi.', 'Tambahkan kecap lalu aduk rata.'],
            ],
            [
                'id'          => 'soto-ayam',
                'name'        => 'Soto Ayam',
                'image_url'   => '',
                'description' => 'Resep contoh berkuah dengan bumbu khas Indonesia.',
                'ingredients' => ['Ayam', 'Bawang putih', 'Kunyit', 'Serai', 'Daun jeruk'],
                'steps'       => ['Rebus ayam sampai empuk.', 'Tumis bumbu halus.', 'Campur bumbu ke kaldu dan sajikan.'],
            ],
        ];
    }
}
