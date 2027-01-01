<?php
/** @var array<string, mixed> $appInfo */
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape((string) $appInfo['title']) ?></title>
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --surface-soft: #263449;
            --border: #334155;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --success: #22c55e;
            --success-bg: rgba(34, 197, 94, 0.14);
            --warn: #f59e0b;
            --warn-bg: rgba(245, 158, 11, 0.14);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: radial-gradient(circle at top right, #172554 0%, var(--bg) 48%, #020617 100%);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            padding: 32px 20px 56px;
        }
        .container { max-width: 1040px; margin: 0 auto; }
        .hero {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.96), rgba(15, 23, 42, 0.96));
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        .eyebrow { color: var(--accent); font-size: 0.78rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 8px; }
        h1 { font-size: clamp(1.6rem, 3vw, 2.25rem); font-weight: 800; letter-spacing: -0.02em; margin-bottom: 8px; }
        .subtitle { color: var(--muted); max-width: 660px; font-size: 0.98rem; }
        .status-pill {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--success-bg); color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.35);
            padding: 10px 18px; border-radius: 999px; font-weight: 700; font-size: 0.9rem; white-space: nowrap;
        }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--success); box-shadow: 0 0 12px var(--success); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .card { background: rgba(30, 41, 59, 0.88); border: 1px solid var(--border); border-radius: 16px; padding: 20px 22px; }
        .metric-label { color: var(--muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; }
        .metric-value { font-size: 1.15rem; font-weight: 700; color: var(--text); word-break: break-word; }
        .section-title { font-size: 1.1rem; font-weight: 700; margin-bottom: 14px; color: var(--text); }
        .pipeline-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 24px; }
        .stage { background: var(--surface-soft); border: 1px solid var(--border); border-left: 4px solid var(--accent); border-radius: 12px; padding: 16px; }
        .stage-name { font-size: 0.78rem; color: var(--accent); font-weight: 700; text-transform: uppercase; margin-bottom: 4px; }
        .stage-tool { font-size: 1rem; font-weight: 700; margin-bottom: 6px; }
        .stage-detail { font-size: 0.86rem; color: var(--muted); }
        .ext-list { display: flex; flex-wrap: wrap; gap: 10px; }
        .ext-badge { padding: 6px 14px; border-radius: 999px; font-size: 0.84rem; font-weight: 600; border: 1px solid transparent; }
        .ext-ok { background: var(--success-bg); color: #86efac; border-color: rgba(34, 197, 94, 0.3); }
        .ext-miss { background: var(--warn-bg); color: #fcd34d; border-color: rgba(245, 158, 11, 0.3); }
        footer { margin-top: 28px; text-align: center; color: var(--muted); font-size: 0.85rem; }
        code { background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border); border-radius: 6px; padding: 2px 6px; font-family: Consolas, "Courier New", monospace; font-size: 0.85em; color: #bae6fd; }
    </style>
</head>
<body>
    <main class="container">
        <header class="hero">
            <div>
                <div class="eyebrow">Cloud Computing &bull; Continuous Integration / Deployment</div>
                <h1><?= $escape((string) $appInfo['title']) ?></h1>
                <p class="subtitle"><?= $escape((string) $appInfo['subtitle']) ?></p>
            </div>
            <div class="status-pill">
                <span class="status-dot" aria-hidden="true"></span>
                <span><?= $escape((string) $appInfo['status']) ?> &bull; <?= $escape(strtoupper((string) $appInfo['environment'])) ?></span>
            </div>
        </header>
        <section class="grid" aria-label="Informasi Runtime Server">
            <article class="card">
                <div class="metric-label">Versi PHP Runtime</div>
                <div class="metric-value">PHP <?= $escape((string) $appInfo['php_version']) ?></div>
            </article>
            <article class="card">
                <div class="metric-label">Hostname Server</div>
                <div class="metric-value"><?= $escape((string) $appInfo['hostname']) ?></div>
            </article>
            <article class="card">
                <div class="metric-label">Sistem Operasi</div>
                <div class="metric-value"><?= $escape((string) $appInfo['os']) ?></div>
            </article>
            <article class="card">
                <div class="metric-label">Waktu Akses (WIB)</div>
                <div class="metric-value"><?= $escape((string) $appInfo['deployed_at']) ?></div>
            </article>
        </section>
        <section class="card" style="margin-bottom: 24px;">
            <h2 class="section-title">Alur Pipeline CI/CD (GitHub Actions &rarr; FTP Shared Hosting)</h2>
            <div class="pipeline-grid">
                <?php foreach ($appInfo['pipeline'] as $item): ?>
                    <div class="stage">
                        <div class="stage-name"><?= $escape((string) $item['stage']) ?></div>
                        <div class="stage-tool"><?= $escape((string) $item['tool']) ?></div>
                        <div class="stage-detail"><?= $escape((string) $item['detail']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="subtitle" style="max-width: none; font-size: 0.88rem;">
                Web Server: <code><?= $escape((string) $appInfo['server_software']) ?></code> &nbsp;|&nbsp;
                Mode SAPI: <code><?= $escape((string) $appInfo['sapi']) ?></code> &nbsp;|&nbsp;
                Autoloader: <code>PSR-4 (Composer)</code>
            </p>
        </section>
        <section class="card">
            <h2 class="section-title">Status Ekstensi PHP Server</h2>
            <div class="ext-list">
                <?php foreach ($appInfo['extensions'] as $extName => $isLoaded): ?>
                    <span class="ext-badge <?= $isLoaded ? 'ext-ok' : 'ext-miss' ?>">
                        <?= $escape((string) $extName) ?>: <?= $isLoaded ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </section>
        <footer>
            Di-deploy secara otomatis menggunakan workflow <code>.github/workflows/deploy.yml</code> melalui protokol FTP (<code>lftp</code>).
        </footer>
    </main>
</body>
</html>
