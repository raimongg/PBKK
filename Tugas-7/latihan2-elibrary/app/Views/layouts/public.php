<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'E-Library Digital') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f4f7fb;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        .navbar-elibrary {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            box-shadow: 0 2px 12px rgba(30, 58, 138, 0.2);
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #3b82f6 100%);
            color: #fff;
            padding: 4rem 0 3.5rem;
        }
        .book-card {
            border: none;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.75rem rgba(30, 58, 138, 0.14) !important;
        }
        .book-cover-thumb {
            height: 240px;
            width: 100%;
            object-fit: cover;
            background-color: #e2e8f0;
        }
        .category-pill-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            text-decoration: none !important;
            color: #1e293b;
            background: #fff;
        }
        .category-pill-card:hover {
            border-color: #2563eb;
            box-shadow: 0 0.5rem 1rem rgba(37, 99, 235, 0.12);
            transform: translateY(-2px);
            color: #1d4ed8;
        }
        .footer-elibrary {
            background-color: #0f172a;
            color: #cbd5e1;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <?= $this->include('partials/navbar') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
