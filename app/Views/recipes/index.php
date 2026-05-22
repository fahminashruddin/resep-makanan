<?= view('recipes/layout_header', ['title' => $title]) ?>

<h1 class="page-title">ResepNusantara</h1>
<p class="lead">Cari resep masakan Indonesia dan simpan resep pilihan ke daftar favorit.</p>

<form class="search-form" action="<?= site_url('/') ?>" method="get">
    <input
        type="search"
        name="keyword"
        value="<?= esc($keyword) ?>"
        placeholder="Cari resep, misalnya nasi goreng"
        aria-label="Kata kunci pencarian"
    >
    <button type="submit">Cari</button>
</form>

<?php if ($keyword !== ''): ?>
    <p class="muted">Menampilkan <?= count($recipes) ?> hasil untuk "<?= esc($keyword) ?>".</p>
<?php endif; ?>

<?php if ($recipes === []): ?>
    <div class="panel">
        <h2>Belum ada resep</h2>
        <p class="muted">Coba gunakan kata kunci lain.</p>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($recipes as $recipe): ?>
            <article class="card">
                <?php if ($recipe['image_url'] !== ''): ?>
                    <img class="recipe-image" src="<?= esc($recipe['image_url']) ?>" alt="<?= esc($recipe['name']) ?>">
                <?php else: ?>
                    <div class="recipe-placeholder">Resep</div>
                <?php endif; ?>
                <div class="card-body">
                    <h2><?= esc($recipe['name']) ?></h2>
                    <?php if ($recipe['description'] !== ''): ?>
                        <p class="muted"><?= esc($recipe['description']) ?></p>
                    <?php endif; ?>
                    <a class="button" href="<?= site_url('resep/detail/' . rawurlencode($recipe['id'])) ?>">Lihat Detail</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= view('recipes/layout_footer') ?>
