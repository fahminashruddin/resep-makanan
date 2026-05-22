<?php

namespace App\Services;

class RecipeApiService
{
    protected $client;
    protected $baseUrl = 'https://food-api-v10.vercel.app/api';
    protected $isFallbackMode = false;

    public function __construct()
    {
        $this->client = \Config\Services::curlrequest([
            'base_uri' => $this->baseUrl,
            'timeout'  => 5,
            'http_errors' => false, // Do not throw exception on 4xx/5xx to handle it gracefully
        ]);
    }

    /**
     * Check if the service is operating in fallback mode (using mock data).
     */
    public function isFallback(): bool
    {
        return $this->isFallbackMode;
    }

    /**
     * Get all recipes or filter by search term.
     */
    public function getRecipes(string $search = null): array
    {
        try {
            $options = [];
            if ($search) {
                $options['query'] = [
                    'search' => $search,
                    'q'      => $search
                ];
            }

            $response = $this->client->get('recipes', $options);
            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $body = $response->getBody();
                $data = json_decode($body, true);
                
                // If the API returns a database error or invalid format
                if (is_array($data) && !isset($data['errors'])) {
                    $recipes = isset($data['data']) && is_array($data['data']) ? $data['data'] : $data;
                    
                    // Fallback to local filtering if search was provided but API returned all (fallback mechanism)
                    if ($search && is_array($recipes)) {
                        $recipes = array_filter($recipes, function ($recipe) use ($search) {
                            $name = $recipe['name'] ?? $recipe['title'] ?? '';
                            return stripos($name, $search) !== false;
                        });
                        $recipes = array_values($recipes);
                    }
                    
                    return $recipes;
                }
            }
            
            // If we reached here, the API failed or returned errors. Trigger fallback mode.
            $this->isFallbackMode = true;
            return $this->getLocalRecipes($search);

        } catch (\Exception $e) {
            log_message('error', 'RecipeApiService::getRecipes Exception: ' . $e->getMessage());
            $this->isFallbackMode = true;
            return $this->getLocalRecipes($search);
        }
    }

    /**
     * Get a single recipe detail.
     */
    public function getRecipeDetail(string $id): ?array
    {
        // If it is a mock ID, return mock detail directly
        if (str_starts_with($id, 'mock-')) {
            $this->isFallbackMode = true;
            return $this->getLocalRecipeDetail($id);
        }

        try {
            $response = $this->client->get("recipes/{$id}");
            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $body = $response->getBody();
                $data = json_decode($body, true);
                
                if (is_array($data) && !isset($data['errors'])) {
                    return $data;
                }
            }
            
            // Fallback
            $this->isFallbackMode = true;
            return $this->getLocalRecipeDetail($id);

        } catch (\Exception $e) {
            log_message('error', "RecipeApiService::getRecipeDetail Exception for {$id}: " . $e->getMessage());
            $this->isFallbackMode = true;
            return $this->getLocalRecipeDetail($id);
        }
    }

    /**
     * Get ingredients for a recipe.
     */
    public function getRecipeIngredients(string $id): array
    {
        if (str_starts_with($id, 'mock-')) {
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['ingredients'] ?? [];
        }

        try {
            $response = $this->client->get("recipes/{$id}/ingredients");
            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $body = $response->getBody();
                $data = json_decode($body, true);
                
                if (is_array($data) && !isset($data['errors'])) {
                    return $data;
                }
            }
            
            // Fallback
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['ingredients'] ?? [];

        } catch (\Exception $e) {
            log_message('error', "RecipeApiService::getRecipeIngredients Exception for {$id}: " . $e->getMessage());
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['ingredients'] ?? [];
        }
    }

    /**
     * Get steps for a recipe.
     */
    public function getRecipeSteps(string $id): array
    {
        if (str_starts_with($id, 'mock-')) {
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['steps'] ?? [];
        }

        try {
            $response = $this->client->get("recipes/{$id}/steps");
            $statusCode = $response->getStatusCode();

            if ($statusCode === 200) {
                $body = $response->getBody();
                $data = json_decode($body, true);
                
                if (is_array($data) && !isset($data['errors'])) {
                    return $data;
                }
            }
            
            // Fallback
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['steps'] ?? [];

        } catch (\Exception $e) {
            log_message('error', "RecipeApiService::getRecipeSteps Exception for {$id}: " . $e->getMessage());
            $this->isFallbackMode = true;
            $detail = $this->getLocalRecipeDetail($id);
            return $detail['steps'] ?? [];
        }
    }

    /**
     * Get local recipes for fallback mode.
     */
    private function getLocalRecipes(string $search = null): array
    {
        $recipes = [
            [
                'id' => 'mock-1',
                'name' => 'Nasi Goreng Kampung',
                'description' => 'Nasi goreng khas Indonesia dengan bumbu terasi bakar yang wangi, kecap manis, ayam suwir, dan telur orak-arik.',
                'image' => 'https://images.unsplash.com/photo-1601050690597-df056fb4ce78?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'id' => 'mock-2',
                'name' => 'Sate Ayam Madura',
                'description' => 'Sate ayam empuk bumbu kacang khas Madura yang manis, gurih, dan legit dengan aroma bakaran yang wangi.',
                'image' => 'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'id' => 'mock-3',
                'name' => 'Rendang Daging Sapi',
                'description' => 'Olahan daging sapi legendaris khas Minangkabau yang dimasak perlahan dengan santan dan rempah melimpah hingga kering.',
                'image' => 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?w=800&auto=format&fit=crop&q=80',
            ],
            [
                'id' => 'mock-4',
                'name' => 'Soto Ayam Lamongan',
                'description' => 'Soto ayam berkuah kuning gurih segar khas Lamongan dengan suwiran ayam, soun, dan taburan bubuk koya yang gurih.',
                'image' => 'https://images.unsplash.com/photo-1626804475315-76c249962a9c?w=800&auto=format&fit=crop&q=80',
            ],
        ];

        if ($search) {
            $recipes = array_filter($recipes, function ($recipe) use ($search) {
                return stripos($recipe['name'], $search) !== false || stripos($recipe['description'], $search) !== false;
            });
            $recipes = array_values($recipes);
        }

        return $recipes;
    }

    /**
     * Get local recipe detail including ingredients and steps for fallback.
     */
    private function getLocalRecipeDetail(string $id): ?array
    {
        $details = [
            'mock-1' => [
                'id' => 'mock-1',
                'name' => 'Nasi Goreng Kampung',
                'description' => 'Nasi goreng khas Indonesia dengan bumbu terasi bakar yang wangi, kecap manis, ayam suwir, dan telur orak-arik.',
                'image' => 'https://images.unsplash.com/photo-1601050690597-df056fb4ce78?w=800&auto=format&fit=crop&q=80',
                'ingredients' => [
                    ['name' => 'Nasi putih dingin', 'amount' => '2 piring'],
                    ['name' => 'Telur ayam', 'amount' => '2 butir'],
                    ['name' => 'Daging ayam suwir', 'amount' => '50 gram'],
                    ['name' => 'Kecap manis', 'amount' => '2 sdm'],
                    ['name' => 'Terasi bakar', 'amount' => '1 sdt'],
                    ['name' => 'Bawang merah', 'amount' => '3 siung'],
                    ['name' => 'Bawang putih', 'amount' => '2 siung'],
                    ['name' => 'Cabai merah keriting', 'amount' => '3 buah'],
                    ['name' => 'Garam dan merica', 'amount' => 'secukupnya'],
                    ['name' => 'Minyak goreng', 'amount' => 'secukupnya'],
                ],
                'steps' => [
                    ['step' => 'Haluskan bawang merah, bawang putih, cabai merah, dan terasi bakar.'],
                    ['step' => 'Panaskan sedikit minyak, lalu tumis bumbu halus hingga harum dan matang.'],
                    ['step' => 'Masukkan telur di sisian wajan, orak-arik hingga matang.'],
                    ['step' => 'Tambahkan daging ayam suwir, lalu aduk rata bersama bumbu.'],
                    ['step' => 'Masukkan nasi putih dingin, aduk rata dengan api sedang.'],
                    ['step' => 'Tambahkan kecap manis, garam, dan merica. Aduk cepat di atas api besar hingga tercampur sempurna dan matang.'],
                    ['step' => 'Sajikan selagi hangat dengan pelengkap mentimun, tomat, dan telur ceplok.'],
                ],
            ],
            'mock-2' => [
                'id' => 'mock-2',
                'name' => 'Sate Ayam Madura',
                'description' => 'Sate ayam empuk bumbu kacang khas Madura yang manis, gurih, dan legit dengan aroma bakaran yang wangi.',
                'image' => 'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=800&auto=format&fit=crop&q=80',
                'ingredients' => [
                    ['name' => 'Dada ayam (potong dadu)', 'amount' => '500 gram'],
                    ['name' => 'Tusuk sate', 'amount' => '20 buah'],
                    ['name' => 'Kecap manis', 'amount' => '4 sdm'],
                    ['name' => 'Kacang tanah goreng', 'amount' => '150 gram'],
                    ['name' => 'Bawang putih', 'amount' => '3 siung'],
                    ['name' => 'Bawang merah', 'amount' => '4 siung'],
                    ['name' => 'Kemiri sangrai', 'amount' => '2 butir'],
                    ['name' => 'Air hangat', 'amount' => '150 ml'],
                    ['name' => 'Gula merah sisir', 'amount' => '2 sdm'],
                    ['name' => 'Minyak goreng', 'amount' => '2 sdm'],
                    ['name' => 'Garam', 'amount' => 'secukupnya'],
                ],
                'steps' => [
                    ['step' => 'Tusuk potongan ayam pada tusuk sate secara rapi (4-5 potong per tusuk).'],
                    ['step' => 'Haluskan bawang putih, bawang merah, kemiri, gula merah, dan garam. Campurkan dengan kacang tanah halus dan air hangat, lalu masak sebentar hingga mengental dan mengeluarkan sedikit minyak.'],
                    ['step' => 'Campurkan 2 sdm bumbu kacang dengan 2 sdm kecap manis dan 1 sdm minyak untuk bahan olesan sate.'],
                    ['step' => 'Lumuri sate ayam dengan bumbu olesan, diamkan selama 15 menit agar meresap.'],
                    ['step' => 'Bakar sate di atas bara api atau pan pemanggang hingga matang merata, sambil diolesi sisa bumbu olesan.'],
                    ['step' => 'Sajikan sate ayam dengan siraman sisa bumbu kacang hangat, irisan bawang merah, cabai rawit, lontong, dan kucuran jeruk nipis.'],
                ],
            ],
            'mock-3' => [
                'id' => 'mock-3',
                'name' => 'Rendang Daging Sapi',
                'description' => 'Olahan daging sapi legendaris khas Minangkabau yang dimasak perlahan dengan santan dan rempah melimpah hingga kering.',
                'image' => 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?w=800&auto=format&fit=crop&q=80',
                'ingredients' => [
                    ['name' => 'Daging sapi (potong jadi 10-12)', 'amount' => '500 gram'],
                    ['name' => 'Santan kelapa kental', 'amount' => '1 liter'],
                    ['name' => 'Serai (memarkan)', 'amount' => '2 batang'],
                    ['name' => 'Daun jeruk purut', 'amount' => '4 lembar'],
                    ['name' => 'Daun kunyit (ikat)', 'amount' => '2 lembar'],
                    ['name' => 'Asam kandis', 'amount' => '1 buah'],
                    ['name' => 'Bawang merah (bumbu halus)', 'amount' => '10 siung'],
                    ['name' => 'Bawang putih (bumbu halus)', 'amount' => '5 siung'],
                    ['name' => 'Cabai merah keriting (bumbu halus)', 'amount' => '100 gram'],
                    ['name' => 'Jahe & Lengkuas (bumbu halus)', 'amount' => 'masing-masing 2 cm'],
                    ['name' => 'Kunyit bakar (bumbu halus)', 'amount' => '2 cm'],
                    ['name' => 'Ketumbar bubuk & Pala bubuk', 'amount' => 'secukupnya'],
                    ['name' => 'Garam', 'amount' => 'secukupnya'],
                ],
                'steps' => [
                    ['step' => 'Campur santan kelapa kental dengan bumbu halus, serai, daun jeruk, daun kunyit, dan asam kandis di wajan besar.'],
                    ['step' => 'Masak santan di atas api sedang sambil terus diaduk perlahan agar tidak pecah santan.'],
                    ['step' => 'Setelah santan mendidih dan mulai mengeluarkan minyak, masukkan potongan daging sapi.'],
                    ['step' => 'Kecilkan api kompor, aduk rata dan masak perlahan.'],
                    ['step' => 'Masak rendang sambil terus diaduk sesekali selama 3-4 jam hingga air santan menyusut kering dan berubah menjadi cokelat gelap dan berminyak.'],
                    ['step' => 'Angkat rendang dan sajikan hangat.'],
                ],
            ],
            'mock-4' => [
                'id' => 'mock-4',
                'name' => 'Soto Ayam Lamongan',
                'description' => 'Soto ayam berkuah kuning gurih segar khas Lamongan dengan suwiran ayam, soun, dan taburan bubuk koya yang gurih.',
                'image' => 'https://images.unsplash.com/photo-1626804475315-76c249962a9c?w=800&auto=format&fit=crop&q=80',
                'ingredients' => [
                    ['name' => 'Daging ayam segar', 'amount' => '1/2 ekor'],
                    ['name' => 'Air untuk kaldu', 'amount' => '1.5 liter'],
                    ['name' => 'Serai & Lengkuas (memarkan)', 'amount' => '2 batang & 2 cm'],
                    ['name' => 'Daun jeruk purut', 'amount' => '3 lembar'],
                    ['name' => 'Bawang merah (bumbu halus)', 'amount' => '6 siung'],
                    ['name' => 'Bawang putih (bumbu halus)', 'amount' => '4 siung'],
                    ['name' => 'Kunyit bakar & Kemiri sangrai', 'amount' => '3 cm & 3 butir'],
                    ['name' => 'Ketumbar & Merica bubuk', 'amount' => 'secukupnya'],
                    ['name' => 'Garam dan gula', 'amount' => 'secukupnya'],
                    ['name' => 'Kerupuk udang & Bawang putih goreng (untuk koya)', 'amount' => 'secukupnya'],
                    ['name' => 'Bahan pelengkap (soun, kol, telur, seledri)', 'amount' => 'secukupnya'],
                ],
                'steps' => [
                    ['step' => 'Rebus daging ayam dalam air mendidih hingga empuk, buang buih yang terapung di atas kaldu.'],
                    ['step' => 'Tumis bumbu halus bersama serai, daun jeruk, dan lengkuas hingga harum dan matang.'],
                    ['step' => 'Masukkan tumisan bumbu halus ke dalam air rebusan ayam, bumbui dengan garam, merica, dan sedikit gula. Didihkan.'],
                    ['step' => 'Angkat daging ayam dari kuah, goreng sebentar hingga kulitnya kecokelatan, lalu suwir-suwir.'],
                    ['step' => 'Untuk membuat bubuk koya: haluskan kerupuk udang goreng dan bawang putih goreng hingga menyerupai bubuk kasar.'],
                    ['step' => 'Tata soun, kol iris, suwiran ayam, dan potongan telur rebus di mangkuk saji.'],
                    ['step' => 'Siram dengan kuah soto kuning yang panas, taburkan seledri, bawang goreng, dan bubuk koya di atasnya.'],
                ],
            ],
        ];

        $recipe = $details[$id] ?? null;
        
        // If not found in mock, return the first one as default fallback rather than erroring out
        return $recipe ?? $details['mock-1'];
    }
}
