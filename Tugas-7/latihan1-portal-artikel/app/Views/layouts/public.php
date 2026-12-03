<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= esc($title ?? 'Portal Artikel & Berita Kampus') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fc;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        .hero-banner {
            background: linear-gradient(135deg, #224abe 0%, #4e73df 55%, #36b9cc 100%);
            color: #ffffff;
            border-radius: 0.75rem;
        }
        .article-card {
            border: 0;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .article-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.75rem rgba(34, 74, 190, 0.14) !important;
        }
        .article-thumb {
            height: 200px;
            object-fit: cover;
            width: 100%;
            background-color: #eaecf4;
        }
        .category-pill {
            border-radius: 50rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .article-content {
            font-size: 1.05rem;
            line-height: 1.85;
            color: #2e3440;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

<?= $this->include('partials/navbar') ?>

<main class="py-4">
    <div class="container">
        <?= $this->include('partials/alerts') ?>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<?= $this->include('partials/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
