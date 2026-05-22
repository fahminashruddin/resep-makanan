<?= view('layout/header') ?>

<div class="recipe-detail-container container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="notice notice-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="notice notice-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="notice notice-info"><?= esc(session()->getFlashdata('info')) ?></div>
    <?php endif; ?>

    <div class="back-navigation">
        <a href="<?= base_url() ?>" class="btn-back">
            <span class="arrow">&lt;-</span> Kembali ke Daftar Resep
        </a>
    </div>

    <?php
        $recipeId = $recipe['id'] ?? '';
        $recipeName = $recipe['name'] ?? $recipe['title'] ?? 'Resep Masakan';
        $recipeDesc = $recipe['description'] ?? 'Detail resep masakan Nusantara tradisional.';
        $recipeImg = $recipe['image'] ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop&q=80';
    ?>

    <div class="recipe-hero-card">
        <div class="recipe-hero-image-wrapper">
            <img src="<?= esc($recipeImg) ?>" alt="<?= esc($recipeName) ?>" class="recipe-hero-image">
            <div class="recipe-hero-overlay"></div>
        </div>
        <div class="recipe-hero-info">
            <span class="recipe-category-tag">Kuliner Nusantara</span>
            <h1 class="recipe-title-detail"><?= esc($recipeName) ?></h1>
            <p class="recipe-desc-detail"><?= esc($recipeDesc) ?></p>
            <div class="recipe-meta-icons">
                <div class="meta-item">
                    <span class="icon">Waktu</span>
                    <div>
                        <span class="meta-label">Waktu Masak</span>
                        <span class="meta-value">45 - 60 Menit</span>
                    </div>
                </div>
                <div class="meta-item">
                    <span class="icon">Porsi</span>
                    <div>
                        <span class="meta-label">Porsi</span>
                        <span class="meta-value">3 - 4 Orang</span>
                    </div>
                </div>
                <div class="meta-item">
                    <span class="icon">Level</span>
                    <div>
                        <span class="meta-label">Tingkat Kesulitan</span>
                        <span class="meta-value">Sedang</span>
                    </div>
                </div>
            </div>

            <form class="favorite-form" action="<?= site_url('favorit/simpan') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="recipe_id" value="<?= esc($recipeId) ?>">
                <input type="hidden" name="recipe_name" value="<?= esc($recipeName) ?>">
                <input type="hidden" name="image_url" value="<?= esc($recipeImg) ?>">
                <button type="submit" class="btn-cta">Simpan ke Favorit</button>
            </form>
        </div>
    </div>

    <div class="recipe-content-grid">
        <section class="ingredients-section card-box">
            <div class="section-title-wrapper">
                <span class="section-icon">Bahan</span>
                <h2 class="section-title-text">Bahan-Bahan</h2>
            </div>
            <p class="section-helper">Klik bahan untuk mencoret yang sudah siap.</p>

            <?php if (empty($ingredients)): ?>
                <p class="empty-data-msg">Bahan-bahan resep tidak tersedia.</p>
            <?php else: ?>
                <ul class="ingredients-list">
                    <?php foreach ($ingredients as $ing): ?>
                        <?php
                            $ingName = is_array($ing) ? ($ing['name'] ?? $ing['ingredient'] ?? '') : ($ing->name ?? $ing->ingredient ?? '');
                            $ingAmount = is_array($ing) ? ($ing['amount'] ?? $ing['quantity'] ?? '') : ($ing->amount ?? $ing->quantity ?? '');
                        ?>
                        <?php if (! empty($ingName)): ?>
                            <li class="ingredient-item" onclick="toggleIngredient(this)">
                                <span class="checkbox-mock"></span>
                                <span class="ingredient-text">
                                    <strong><?= esc($ingAmount) ?></strong> <?= esc($ingName) ?>
                                </span>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="steps-section card-box">
            <div class="section-title-wrapper">
                <span class="section-icon">Langkah</span>
                <h2 class="section-title-text">Langkah Pembuatan</h2>
            </div>
            <p class="section-helper">Tandai langkah yang sudah diselesaikan agar tidak terlewat.</p>

            <?php if (empty($steps)): ?>
                <p class="empty-data-msg">Langkah-langkah pembuatan tidak tersedia.</p>
            <?php else: ?>
                <ol class="steps-list">
                    <?php foreach ($steps as $index => $st): ?>
                        <?php
                            $stepText = is_array($st) ? ($st['step'] ?? $st['description'] ?? $st['text'] ?? '') : ($st->step ?? $st->description ?? $st->text ?? '');
                            $stepNum = is_array($st) ? ($st['num'] ?? $st['step_number'] ?? ($index + 1)) : ($st->num ?? $st->step_number ?? ($index + 1));
                        ?>
                        <?php if (! empty($stepText)): ?>
                            <li class="step-item" onclick="toggleStep(this)">
                                <div class="step-badge"><?= esc($stepNum) ?></div>
                                <div class="step-content">
                                    <p class="step-text"><?= esc($stepText) ?></p>
                                </div>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>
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

    .recipe-detail-container {
        padding: 40px 24px 80px;
    }

    .back-navigation {
        margin-bottom: 24px;
    }

    .btn-back {
        text-decoration: none;
        color: var(--text-muted);
        font-size: 15px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: var(--transition-smooth);
    }

    .btn-back:hover {
        color: var(--primary);
    }

    .btn-back:hover .arrow {
        transform: translateX(-4px);
    }

    .arrow {
        transition: var(--transition-smooth);
        display: inline-block;
    }

    .recipe-hero-card {
        background-color: var(--bg-card);
        border-radius: var(--radius-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-md);
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        margin-bottom: 40px;
    }

    .recipe-hero-image-wrapper {
        position: relative;
        height: 100%;
        min-height: 380px;
    }

    .recipe-hero-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
    }

    .recipe-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0) 50%, rgba(0,0,0,0.1) 100%);
    }

    .recipe-hero-info {
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .recipe-category-tag {
        background-color: var(--primary-light);
        color: var(--primary);
        font-size: 12px;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 50px;
        align-self: flex-start;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
    }

    .recipe-title-detail {
        font-size: 36px;
        font-weight: 800;
        line-height: 1.2;
        color: var(--text-main);
        letter-spacing: -1px;
        margin-bottom: 16px;
    }

    .recipe-desc-detail {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.7;
        margin-bottom: 30px;
    }

    .recipe-meta-icons {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        border-top: 1px solid var(--border-color);
        padding-top: 24px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .meta-item .icon {
        font-size: 11px;
        background-color: var(--bg-main);
        min-width: 48px;
        height: 44px;
        padding: 0 10px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: var(--primary);
        text-transform: uppercase;
    }

    .meta-label {
        display: block;
        font-size: 11px;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .meta-value {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
    }

    .favorite-form {
        margin-top: 28px;
    }

    .recipe-content-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 40px;
        align-items: start;
    }

    .card-box {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 36px;
        box-shadow: var(--shadow-sm);
    }

    .section-title-wrapper {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .section-icon {
        font-size: 12px;
        font-weight: 800;
        color: var(--primary);
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    .section-title-text {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.5px;
    }

    .section-helper {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 24px;
    }

    .ingredients-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ingredient-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border-radius: var(--radius-md);
        background-color: var(--bg-main);
        border: 1px solid transparent;
        cursor: pointer;
        transition: var(--transition-smooth);
        user-select: none;
    }

    .ingredient-item:hover {
        border-color: rgba(224, 90, 54, 0.2);
        background-color: var(--bg-card);
    }

    .checkbox-mock {
        width: 20px;
        height: 20px;
        border-radius: 6px;
        border: 2px solid #ccc5bf;
        display: inline-block;
        flex-shrink: 0;
        transition: var(--transition-smooth);
        position: relative;
    }

    .ingredient-text {
        font-size: 14px;
        color: var(--text-main);
        transition: var(--transition-smooth);
    }

    .ingredient-item.checked {
        opacity: 0.6;
        background-color: var(--bg-main);
    }

    .ingredient-item.checked .checkbox-mock {
        background-color: var(--secondary);
        border-color: var(--secondary);
    }

    .ingredient-item.checked .checkbox-mock::after {
        content: 'ok';
        position: absolute;
        color: white;
        font-size: 9px;
        font-weight: bold;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .ingredient-item.checked .ingredient-text {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    .steps-list {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .step-item {
        display: flex;
        gap: 18px;
        padding: 16px 20px;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        cursor: pointer;
        transition: var(--transition-smooth);
        user-select: none;
        background-color: var(--bg-card);
    }

    .step-item:hover {
        border-color: rgba(224, 90, 54, 0.2);
        background-color: var(--primary-light);
    }

    .step-badge {
        width: 32px;
        height: 32px;
        background-color: var(--primary);
        color: white;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        flex-shrink: 0;
        box-shadow: 0 4px 8px rgba(224, 90, 54, 0.2);
        transition: var(--transition-smooth);
    }

    .step-content {
        flex: 1;
    }

    .step-text {
        font-size: 15px;
        color: var(--text-main);
        line-height: 1.6;
        transition: var(--transition-smooth);
    }

    .step-item.checked {
        border-color: var(--border-color);
        background-color: var(--bg-main);
        opacity: 0.6;
    }

    .step-item.checked .step-badge {
        background-color: var(--text-muted);
        box-shadow: none;
    }

    .step-item.checked .step-text {
        text-decoration: line-through;
        color: var(--text-muted);
    }

    .empty-data-msg {
        font-size: 14px;
        color: var(--text-muted);
        font-style: italic;
    }

    @media (max-width: 992px) {
        .recipe-hero-card {
            grid-template-columns: 1fr;
        }

        .recipe-hero-image-wrapper {
            min-height: 300px;
        }

        .recipe-content-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }

    @media (max-width: 640px) {
        .recipe-hero-info {
            padding: 24px;
        }

        .recipe-title-detail {
            font-size: 28px;
        }

        .recipe-meta-icons {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .card-box {
            padding: 24px;
        }
    }
</style>

<script>
    function toggleIngredient(element) {
        element.classList.toggle('checked');

        if (element.classList.contains('checked')) {
            element.style.transform = 'scale(0.98)';
            setTimeout(() => { element.style.transform = 'none'; }, 100);
        }
    }

    function toggleStep(element) {
        element.classList.toggle('checked');

        if (element.classList.contains('checked')) {
            element.style.transform = 'scale(0.99)';
            setTimeout(() => { element.style.transform = 'none'; }, 100);
        }
    }
</script>

<?= view('layout/footer') ?>
