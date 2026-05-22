<?= view('recipes/layout_header', ['title' => $title]) ?>

<h1 class="page-title">Riwayat Pencarian</h1>
<p class="lead">Pencarian valid disimpan dengan jumlah hasil yang ditemukan.</p>

<?php if ($histories === []): ?>
    <div class="panel">
        <h2>Belum ada riwayat</h2>
        <p class="muted">Riwayat akan muncul setelah pengguna mencari resep.</p>
    </div>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Keyword</th>
                <th>Jumlah Hasil</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($histories as $history): ?>
                <tr>
                    <td><?= esc($history['keyword']) ?></td>
                    <td><?= esc((string) $history['result_count']) ?></td>
                    <td><?= esc($history['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?= view('recipes/layout_footer') ?>
