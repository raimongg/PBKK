<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Kopi Nusantara') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        :root {
            --coffee-dark: #3b2314;
            --coffee-medium: #6f4e37;
            --coffee-warm: #a67c52;
            --coffee-cream: #f8f3ec;
            --coffee-gold: #d4a373;
        }
        body {
            background-color: var(--coffee-cream);
            color: #2c1e16;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        .navbar-coffee {
            background: linear-gradient(90deg, var(--coffee-dark) 0%, #52321e 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        }
        .hero-coffee {
            background: linear-gradient(135deg, #3b2314 0%, #6f4e37 60%, #8c5a3c 100%);
            color: #fff;
            border-radius: 0 0 2rem 2rem;
        }
        .btn-coffee {
            background-color: var(--coffee-medium);
            border-color: var(--coffee-medium);
            color: #fff;
        }
        .btn-coffee:hover {
            background-color: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: #fff;
        }
        .btn-outline-coffee {
            color: var(--coffee-dark);
            border-color: var(--coffee-medium);
        }
        .btn-outline-coffee:hover {
            background-color: var(--coffee-medium);
            color: #fff;
        }
        .text-coffee {
            color: var(--coffee-medium) !important;
        }
        .bg-coffee-dark {
            background-color: var(--coffee-dark) !important;
        }
        .card-menu {
            border: none;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-menu:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.75rem 1.5rem rgba(59, 35, 20, 0.15) !important;
        }
        .card-menu img {
            height: 200px;
            object-fit: cover;
        }
        .badge-coffee {
            background-color: var(--coffee-gold);
            color: #2c1e16;
        }
        .footer-coffee {
            background-color: var(--coffee-dark);
            color: #e6d7c8;
            flex-shrink: 0;
        }
    </style>
</head>
<body>

<?= view('partials/navbar') ?>

<main>
    <div class="container mt-3">
        <?= view('partials/alerts') ?>
    </div>
    <?= $this->renderSection('content') ?>
</main>

<?= view('partials/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
