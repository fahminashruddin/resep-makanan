<?= view('layout/header') ?>

<div class="container database-page">
    <div class="section-header">
        <h1 class="section-title">Riwayat Pencarian</h1>
        <div class="section-line"></div>
        <p class="page-helper">Setiap pencarian valid disimpan dengan jumlah hasil yang ditemukan.</p>
    </div>

    <?php if (empty($histories)): ?>
        <div class="empty-state">
            <div class="empty-icon">Riwayat</div>
            <h3>Belum ada riwayat pencarian</h3>
            <p>Riwayat akan muncul setelah pengguna mencari resep.</p>
            <a href="<?= base_url() ?>" class="btn-cta">Mulai Mencari</a>
        </div>
    <?php else: ?>
        <div class="table-card">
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

    .table-card {
        background-color: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        overflow-x: auto;
        box-shadow: var(--shadow-sm);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        padding: 16px 18px;
        border-bottom: 1px solid var(--border-color);
        text-align: left;
        vertical-align: top;
        font-size: 14px;
    }

    th {
        background-color: var(--primary-light);
        color: var(--text-main);
        font-weight: 800;
    }

    tr:last-child td {
        border-bottom: 0;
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
