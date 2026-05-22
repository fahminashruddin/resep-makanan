<?= view('layout/header') ?>

<div class="container database-page">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="notice notice-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notice notice-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="notice notice-info"><?= esc(session()->getFlashdata('info')) ?></div>
    <?php endif; ?>

    <div class="section-header">
        <h1 class="section-title">Resep Favorit</h1>
        <div class="section-line"></div>
        <p class="page-helper">Daftar resep yang sudah disimpan ke database lokal.</p>
    </div>

    <?php if (empty($favorites)): ?>
        <div class="empty-state">
            <div class="empty-icon">Favorit</div>
            <h3>Belum ada resep favorit</h3>
            <p>Buka detail resep lalu tekan tombol simpan ke favorit.</p>
            <a href="<?= base_url() ?>" class="btn-cta">Cari Resep</a>
        </div>
    <?php else: ?>
        <div class="recipe-grid">
            <?php foreach ($favorites as $favorite): ?>
                <article class="recipe-card">
                    <div class="recipe-card-image-wrapper">
                        <?php if (! empty($favorite['image_url'])): ?>
                            <img class="recipe-card-image" src="<?= esc($favorite['image_url']) ?>" alt="<?= esc($favorite['recipe_name']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="favorite-placeholder">Favorit</div>
                        <?php endif; ?>
                    </div>
                    <div class="recipe-card-body">
                        <h3 class="recipe-card-title"><?= esc($favorite['recipe_name']) ?></h3>
                        <p class="recipe-card-desc"><?= esc($favorite['source']) ?></p>
                        <div class="favorite-actions">
                            <a href="<?= base_url('recipe/' . rawurlencode($favorite['recipe_id'])) ?>" class="recipe-card-btn">Lihat Detail</a>
                            <form action="<?= site_url('favorit/hapus/' . $favorite['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .database-page {
        padding: 60px 24px 80px;
    }

    .page-helper {
        color: var(--text-muted);
        margin-top: 12px;
        font-size: 15px;
    }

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

    .recipe-card-image-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .recipe-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .favorite-placeholder {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--primary-light);
        color: var(--primary);
        font-weight: 800;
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
    }

    .recipe-card-desc {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 20px;
        flex: 1;
    }

    .recipe-card-btn {
        text-decoration: none;
        color: var(--primary);
        font-size: 14px;
        font-weight: 700;
    }

    .favorite-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        border-top: 1px solid var(--border-color);
        padding-top: 16px;
    }

    .btn-danger {
        background-color: #9f2d19;
        color: white;
        border: 0;
        border-radius: var(--radius-sm);
        padding: 9px 14px;
        cursor: pointer;
        font-weight: 700;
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
</style>

<?= view('layout/footer') ?>
