<?= view('layout/header') ?>

<div class="hero-section">
    <div class="container hero-container">
        <div class="hero-badge">Indonesian Culinary</div>
        <h1 class="hero-title">Temukan Rahasia Kuliner Nusantara</h1>
        <p class="hero-subtitle">
            Koleksi resep masakan tradisional dari berbagai penjuru Indonesia, dikurasi khusus untuk menghasilkan hidangan yang autentik dan lezat di rumah Anda.
        </p>

        <form action="<?= base_url() ?>" method="get" class="search-form">
            <div class="search-wrapper">
                <span class="search-icon">Cari</span>
                <input type="text" name="search" placeholder="Cari resep masakan... (misal: Rendang, Sate, Soto)" value="<?= esc($search ?? '') ?>" required autocomplete="off">
                <button type="submit" class="search-btn">Cari Resep</button>
            </div>
        </form>
    </div>
</div>

<div class="container main-content">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="notice notice-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notice notice-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="notice notice-info"><?= esc(session()->getFlashdata('info')) ?></div>
    <?php endif; ?>

    <?php if ($search): ?>
        <div class="search-results-info">
            <p>Hasil pencarian untuk kata kunci: <strong>"<?= esc($search) ?>"</strong></p>
            <a href="<?= base_url() ?>" class="btn-clear-search">Bersihkan Pencarian</a>
        </div>
    <?php endif; ?>

    <div class="section-header">
        <h2 class="section-title">Daftar Resep Pilihan</h2>
        <div class="section-line"></div>
    </div>

    <?php if (empty($recipes)): ?>
        <div class="empty-state">
            <div class="empty-icon">Resep</div>
            <h3>Resep Tidak Ditemukan</h3>
            <p>Maaf, kami tidak dapat menemukan resep dengan kata kunci "<strong><?= esc($search) ?></strong>". Silakan coba kata kunci lain seperti "Sate", "Soto", atau "Rendang".</p>
            <a href="<?= base_url() ?>" class="btn-cta">Lihat Semua Resep</a>
        </div>
    <?php else: ?>
        <div class="recipe-grid">
            <?php foreach ($recipes as $recipe): ?>
                <?php
                    $recipeId = $recipe['id'] ?? '';
                    $recipeName = $recipe['name'] ?? $recipe['title'] ?? 'Resep Tanpa Nama';
                    $recipeDesc = $recipe['description'] ?? 'Resep masakan khas Nusantara lezat dan gurih.';
                    $recipeImg = $recipe['image'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80';
                ?>
                <article class="recipe-card">
                    <div class="recipe-card-image-wrapper">
                        <img class="recipe-card-image" src="<?= esc($recipeImg) ?>" alt="<?= esc($recipeName) ?>" loading="lazy">
                        <div class="recipe-card-overlay">
                            <span class="recipe-badge">Autentik</span>
                        </div>
                    </div>
                    <div class="recipe-card-body">
                        <h3 class="recipe-card-title"><?= esc($recipeName) ?></h3>
                        <p class="recipe-card-desc"><?= esc($recipeDesc) ?></p>
                        <div class="recipe-card-footer">
                            <a href="<?= base_url('recipe/' . rawurlencode($recipeId)) ?>" class="recipe-card-btn">
                                Lihat Resep
                                <span class="arrow-icon">-&gt;</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .notice {
        padding: 14px 18px;
        border-radius: var(--radius-md);
        margin-bottom: 24px;
        font-size: 14px;
        font-weight: 700;
        border: 1px solid var(--border-color);
        background-color: var(--bg-card);
    }

    .notice-success {
        color: #24543a;
        border-color: rgba(74, 116, 92, 0.25);
        background-color: rgba(74, 116, 92, 0.08);
    }

    .notice-error {
        color: #9f2d19;
        border-color: rgba(224, 90, 54, 0.25);
        background-color: rgba(224, 90, 54, 0.08);
    }

    .notice-info {
        color: #7a4b12;
        border-color: rgba(221, 161, 46, 0.3);
        background-color: rgba(221, 161, 46, 0.1);
    }

    .hero-section {
        background: linear-gradient(135deg, #2b1f1c 0%, #1f1412 100%),
                    url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1600&auto=format&fit=crop&q=40');
        background-size: cover;
        background-position: center;
        background-blend-mode: overlay;
        color: white;
        padding: 90px 0 100px;
        text-align: center;
        position: relative;
    }

    .hero-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .hero-badge {
        background-color: rgba(224, 90, 54, 0.15);
        color: var(--primary);
        border: 1px solid rgba(224, 90, 54, 0.3);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 24px;
        animation: pulse 2s infinite;
    }

    .hero-title {
        font-size: 46px;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 16px;
        max-width: 800px;
        letter-spacing: -1px;
        background: linear-gradient(to right, #ffffff, #fbeee9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 18px;
        color: #dcd7d4;
        max-width: 650px;
        margin-bottom: 40px;
        font-weight: 400;
    }

    .search-form {
        width: 100%;
        max-width: 680px;
    }

    .search-wrapper {
        display: flex;
        background: white;
        padding: 8px;
        border-radius: 50px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        align-items: center;
        border: 2px solid transparent;
        transition: var(--transition-smooth);
    }

    .search-wrapper:focus-within {
        border-color: var(--primary);
        transform: scale(1.02);
    }

    .search-icon {
        font-size: 12px;
        padding: 0 16px;
        color: var(--text-muted);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .search-wrapper input {
        flex: 1;
        border: none;
        outline: none;
        font-size: 16px;
        color: var(--text-main);
        background: transparent;
        font-weight: 500;
    }

    .search-wrapper input::placeholder {
        color: #aaa4a0;
    }

    .search-btn {
        background-color: var(--primary);
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 50px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: var(--transition-smooth);
        box-shadow: 0 4px 10px rgba(224, 90, 54, 0.2);
    }

    .search-btn:hover {
        background-color: var(--primary-hover);
        box-shadow: 0 6px 14px rgba(224, 90, 54, 0.3);
    }

    .main-content {
        padding: 60px 24px 80px;
    }

    .search-results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: var(--primary-light);
        padding: 16px 24px;
        border-radius: var(--radius-md);
        margin-bottom: 40px;
        border-left: 4px solid var(--primary);
        flex-wrap: wrap;
        gap: 16px;
    }

    .search-results-info p {
        font-size: 15px;
        color: var(--text-main);
    }

    .btn-clear-search {
        color: var(--primary);
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        transition: var(--transition-smooth);
    }

    .btn-clear-search:hover {
        color: var(--primary-hover);
    }

    .section-header {
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--text-main);
        margin-bottom: 12px;
    }

    .section-line {
        width: 60px;
        height: 4px;
        background-color: var(--primary);
        border-radius: 2px;
    }

    .recipe-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 32px;
    }

    .recipe-card {
        background-color: var(--bg-card);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
        transition: var(--transition-smooth);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .recipe-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
        border-color: rgba(224, 90, 54, 0.15);
    }

    .recipe-card-image-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .recipe-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition-smooth);
    }

    .recipe-card:hover .recipe-card-image {
        transform: scale(1.08);
    }

    .recipe-card-overlay {
        position: absolute;
        top: 16px;
        left: 16px;
        z-index: 2;
    }

    .recipe-badge {
        background-color: rgba(255, 255, 255, 0.95);
        color: var(--secondary);
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .recipe-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .recipe-card-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 12px;
        line-height: 1.4;
        transition: var(--transition-smooth);
    }

    .recipe-card:hover .recipe-card-title {
        color: var(--primary);
    }

    .recipe-card-desc {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .recipe-card-footer {
        padding-top: 16px;
        border-top: 1px solid var(--border-color);
        margin-top: auto;
    }

    .recipe-card-btn {
        text-decoration: none;
        color: var(--primary);
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: var(--transition-smooth);
    }

    .recipe-card-btn:hover {
        color: var(--primary-hover);
    }

    .recipe-card-btn:hover .arrow-icon {
        transform: translateX(4px);
    }

    .arrow-icon {
        transition: var(--transition-smooth);
        display: inline-block;
    }

    .empty-state {
        text-align: center;
        padding: 80px 24px;
        background-color: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px dashed var(--border-color);
        max-width: 600px;
        margin: 0 auto;
    }

    .empty-icon {
        font-size: 28px;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 24px;
    }

    .empty-state h3 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 12px;
        color: var(--text-main);
    }

    .empty-state p {
        font-size: 15px;
        color: var(--text-muted);
        margin-bottom: 24px;
        line-height: 1.6;
    }

    @media (max-width: 640px) {
        .hero-title {
            font-size: 32px;
        }

        .hero-subtitle {
            font-size: 15px;
        }

        .search-wrapper {
            border-radius: 24px;
            flex-direction: column;
            padding: 12px;
            gap: 12px;
        }

        .search-wrapper input {
            width: 100%;
            padding: 4px 12px;
            text-align: center;
        }

        .search-btn {
            width: 100%;
        }
    }
</style>

<?= view('layout/footer') ?>
