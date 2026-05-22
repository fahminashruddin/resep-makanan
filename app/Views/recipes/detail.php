<?= view('recipes/layout_header', ['title' => $title]) ?>

<article class="stack">
    <div>
        <h1 class="page-title"><?= esc($recipe['name']) ?></h1>
        <p class="lead"><?= esc($recipe['description'] ?: 'Detail resep dari Indonesia Food API.') ?></p>
    </div>

    <?php if ($recipe['image_url'] !== ''): ?>
        <img class="recipe-image panel" src="<?= esc($recipe['image_url']) ?>" alt="<?= esc($recipe['name']) ?>">
    <?php endif; ?>

    <section class="panel">
        <h2>Bahan</h2>
        <?php if ($recipe['ingredients'] === []): ?>
            <p class="muted">Bahan belum tersedia.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($recipe['ingredients'] as $ingredient): ?>
                    <li><?= esc($ingredient) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Cara Membuat</h2>
        <?php if ($recipe['steps'] === []): ?>
            <p class="muted">Langkah memasak belum tersedia.</p>
        <?php else: ?>
            <ol>
                <?php foreach ($recipe['steps'] as $step): ?>
                    <li><?= esc($step) ?></li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </section>

    <div class="actions">
        <form action="<?= site_url('favorit/simpan') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="recipe_id" value="<?= esc($recipe['id']) ?>">
            <input type="hidden" name="recipe_name" value="<?= esc($recipe['name']) ?>">
            <input type="hidden" name="image_url" value="<?= esc($recipe['image_url']) ?>">
            <button type="submit">Simpan Favorit</button>
        </form>
        <a class="button button-secondary" href="<?= site_url('/') ?>">Kembali ke Resep</a>
    </div>
</article>

<?= view('recipes/layout_footer') ?>
