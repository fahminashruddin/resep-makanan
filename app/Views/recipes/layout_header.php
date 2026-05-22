<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ResepNusantara') ?></title>
    <style>
        :root {
            color-scheme: light;
            --bg: #fffaf3;
            --surface: #ffffff;
            --text: #252018;
            --muted: #6f6558;
            --border: #eadfce;
            --primary: #b6381f;
            --primary-dark: #8f2a17;
            --accent: #2f6f4e;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.5;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        header {
            border-bottom: 1px solid var(--border);
            background: var(--surface);
        }

        .nav,
        main {
            width: min(1080px, calc(100% - 32px));
            margin: 0 auto;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 0;
        }

        .brand {
            color: var(--text);
            font-size: 1.25rem;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        main {
            padding: 32px 0 56px;
        }

        .page-title {
            margin: 0 0 8px;
            font-size: clamp(1.75rem, 3vw, 2.5rem);
        }

        .lead {
            margin: 0 0 24px;
            color: var(--muted);
        }

        .alert {
            margin: 0 0 16px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
        }

        .alert-success {
            border-color: #b8dcc8;
            color: #1e5b38;
        }

        .alert-error {
            border-color: #edb2a5;
            color: #8f2a17;
        }

        .alert-info {
            border-color: #c7d7ef;
            color: #274d80;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin: 0 0 24px;
        }

        input[type="search"] {
            min-width: 0;
            flex: 1;
            padding: 11px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font: inherit;
        }

        .button,
        button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 14px;
            border: 0;
            border-radius: 8px;
            background: var(--primary);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .button:hover,
        button:hover {
            background: var(--primary-dark);
            text-decoration: none;
        }

        .button-secondary {
            background: var(--accent);
        }

        .button-danger {
            background: #7f1d1d;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .card,
        .panel {
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            overflow: hidden;
        }

        .card-body,
        .panel {
            padding: 16px;
        }

        .recipe-image {
            display: block;
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            background: #eadfce;
        }

        .recipe-placeholder {
            display: grid;
            place-items: center;
            width: 100%;
            aspect-ratio: 16 / 10;
            background: #eadfce;
            color: var(--muted);
            font-weight: 700;
        }

        .card h2,
        .panel h2 {
            margin: 0 0 8px;
            font-size: 1.1rem;
        }

        .muted {
            color: var(--muted);
        }

        .stack {
            display: grid;
            gap: 16px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f7eddd;
        }

        @media (max-width: 640px) {
            .nav,
            .search-form {
                align-items: stretch;
                flex-direction: column;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
<header>
    <nav class="nav">
        <a class="brand" href="<?= site_url('/') ?>">ResepNusantara</a>
        <div class="nav-links">
            <a href="<?= site_url('/') ?>">Resep</a>
            <a href="<?= site_url('favorit') ?>">Favorit</a>
            <a href="<?= site_url('riwayat-pencarian') ?>">Riwayat Pencarian</a>
        </div>
    </nav>
</header>
<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="alert alert-info"><?= esc(session()->getFlashdata('info')) ?></div>
    <?php endif; ?>
