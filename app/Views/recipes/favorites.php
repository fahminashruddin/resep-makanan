<?= view('recipes/layout_header', ['title' => $title]) ?>

<h1 class="page-title">Resep Favorit</h1>
<p class="lead">Daftar resep yang sudah disimpan secara lokal.</p>

<?php if ($favorites === []): ?>
    <div class="panel">
        <h2>Belum ada favorit</h2>
        <p class="muted">Buka detail resep lalu tekan tombol simpan favorit.</p>
    </div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($favorites as $favorite): ?>
            <article class="card">
                <?php if (! empty($favorite['image_url'])): ?>
                    <img class="recipe-image" src="<?= esc($favorite['image_url']) ?>" alt="<?= esc($favorite['recipe_name']) ?>">
                <?php else: ?>
                    <div class="recipe-placeholder">Favorit</div>
                <?php endif; ?>
                <div class="card-body">
                    <h2><?= esc($favorite['recipe_name']) ?></h2>
                    <p class="muted"><?= esc($favorite['source']) ?></p>
                    <div class="actions">
                        <a class="button" href="<?= site_url('resep/detail/' . rawurlencode($favorite['recipe_id'])) ?>">Detail</a>
                        <form action="<?= site_url('favorit/hapus/' . $favorite['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button class="button-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= view('recipes/layout_footer') ?>
