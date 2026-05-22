</main>

<footer>
    <div class="footer-content">
        <div class="container footer-grid">
            <div class="footer-brand">
                <span class="footer-logo">ResepNusantara 👩‍🍳</span>
                <p class="footer-desc">
                    Melestarikan kekayaan kuliner khas Indonesia melalui resep-resep autentik Nusantara yang mudah dipelajari dan dipraktikkan.
                </p>
            </div>
            
            <div class="footer-status-section">
                <span class="footer-title">Koneksi Layanan Data</span>
                <?php if (isset($isFallback) && $isFallback): ?>
                    <div class="status-badge status-fallback">
                        <span class="status-dot"></span>
                        Fallback Mode (Lokal)
                    </div>
                    <p class="status-msg">
                        Mengakses database lokal berkualitas tinggi karena server <strong>Indonesia Food API</strong> sedang luring (offline).
                    </p>
                <?php else: ?>
                    <div class="status-badge status-live">
                        <span class="status-dot"></span>
                        Live API (Aktif)
                    </div>
                    <p class="status-msg">
                        Terhubung langsung ke layanan database online <strong>Indonesia Food API</strong>.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container footer-bottom-flex">
            <p class="copyright">
                &copy; <?= date('Y') ?> <strong>ResepNusantara</strong>. Hak Cipta Dilindungi Undang-Undang.
            </p>
            <p class="developer">
                Developed with ❤️ using <strong>CodeIgniter 4</strong>
            </p>
        </div>
    </div>
</footer>

<style>
    /* Footer Styling */
    footer {
        background-color: #1a1716;
        color: #dcd7d4;
        margin-top: auto;
        border-top: 4px solid var(--primary);
    }

    .footer-content {
        padding: 60px 0 40px;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 60px;
    }

    .footer-brand {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .footer-logo {
        font-size: 22px;
        font-weight: 800;
        color: white;
    }

    .footer-desc {
        color: #a49e9a;
        max-width: 480px;
        font-size: 14px;
        line-height: 1.7;
    }

    .footer-title {
        display: block;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: white;
        margin-bottom: 16px;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .status-fallback {
        background-color: rgba(221, 161, 46, 0.15);
        color: var(--accent);
        border: 1px solid rgba(221, 161, 46, 0.3);
    }

    .status-fallback .status-dot {
        background-color: var(--accent);
        box-shadow: 0 0 10px var(--accent);
        animation: pulse 1.8s infinite;
    }

    .status-live {
        background-color: rgba(74, 116, 92, 0.15);
        color: #6fb08b;
        border: 1px solid rgba(74, 116, 92, 0.3);
    }

    .status-live .status-dot {
        background-color: #6fb08b;
        box-shadow: 0 0 10px #6fb08b;
    }

    .status-msg {
        font-size: 13px;
        color: #a49e9a;
        line-height: 1.6;
    }

    /* Footer Bottom */
    .footer-bottom {
        background-color: #12100f;
        padding: 24px 0;
        border-top: 1px solid #282422;
        font-size: 13px;
        color: #8c8580;
    }

    .footer-bottom-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .footer-bottom strong {
        color: #dcd7d4;
    }

    @keyframes pulse {
        0% {
            transform: scale(0.9);
            opacity: 0.6;
        }
        50% {
            transform: scale(1.2);
            opacity: 1;
        }
        100% {
            transform: scale(0.9);
            opacity: 0.6;
        }
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        
        .footer-bottom-flex {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
</body>
</html>
