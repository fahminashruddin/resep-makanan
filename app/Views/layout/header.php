<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ResepNusantara - Kuliner Tradisional Terbaik') ?></title>
    <meta name="description" content="Temukan dan masak resep makanan tradisional Indonesia yang lezat dan otentik dengan mudah.">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Inline Premium Styling (Vanilla CSS) -->
    <style>
        :root {
            --primary: #e05a36; /* Terracotta Orange */
            --primary-hover: #c44725;
            --primary-light: #fdf2ee;
            --secondary: #4a745c; /* Sage Green */
            --accent: #dda12e; /* Warm Yellow */
            --bg-main: #fcfbfa; /* Warm White */
            --bg-card: #ffffff;
            --text-main: #23201e;
            --text-muted: #6b6460;
            --border-color: #f0ebe4;
            --shadow-sm: 0 4px 6px rgba(224, 90, 54, 0.02);
            --shadow-md: 0 10px 25px rgba(224, 90, 54, 0.06);
            --shadow-lg: 0 20px 40px rgba(224, 90, 54, 0.12);
            --radius-lg: 20px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --transition-smooth: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: var(--font-family);
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Container */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Glassmorphism Header */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(252, 251, 250, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            transition: var(--transition-smooth);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        /* Logo Brand */
        .brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 10px;
        }

        .brand-icon {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(224, 90, 54, 0.3);
            color: white;
            font-weight: 800;
            font-size: 20px;
            transition: var(--transition-smooth);
        }

        .brand:hover .brand-icon {
            transform: rotate(-10deg) scale(1.05);
        }

        .brand-text {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .brand-tagline {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-top: -2px;
            display: block;
        }

        /* Navigation Links */
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 32px;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-main);
            font-size: 15px;
            font-weight: 600;
            position: relative;
            padding: 8px 0;
            transition: var(--transition-smooth);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary);
            transition: var(--transition-smooth);
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Call To Action Button */
        .btn-cta {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition-smooth);
            box-shadow: 0 4px 12px rgba(224, 90, 54, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cta:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(224, 90, 54, 0.3);
        }

        .btn-cta:active {
            transform: translateY(0);
        }

        /* Hamburger Menu (Mobile) */
        .menu-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            border: none;
            background: transparent;
            padding: 4px;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background-color: var(--text-main);
            border-radius: 3px;
            transition: var(--transition-smooth);
        }

        /* Animation for page loading */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none; /* Can expand to drawer if needed, but for simplicity of responsive design we hide or collapse */
            }
            
            .menu-toggle {
                display: flex;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container navbar">
        <a href="<?= base_url() ?>" class="brand">
            <div class="brand-icon"> Nusantara 👨‍🍳</div>
            <div>
                <span class="brand-text">ResepNusantara</span>
                <span class="brand-tagline">Kuliner Legendaris Indonesia</span>
            </div>
        </a>
        <nav>
            <ul class="nav-menu">
                <li><a href="<?= base_url() ?>" class="nav-link">Beranda</a></li>
                <li><a href="<?= base_url() ?>?search=Nasi" class="nav-link">Nasi Goreng</a></li>
                <li><a href="<?= base_url() ?>?search=Sate" class="nav-link">Sate</a></li>
                <li><a href="<?= base_url('favorit') ?>" class="nav-link">Favorit</a></li>
                <li><a href="<?= base_url('riwayat-pencarian') ?>" class="nav-link">Riwayat</a></li>
                <li><a href="https://food-api-v10.vercel.app/api/recipes" target="_blank" class="btn-cta">
                    API Status
                </a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="fade-in">
