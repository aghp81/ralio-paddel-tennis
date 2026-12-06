<?php
/** @var string $pageTitle */
/** @var string $content */
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Ralio', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body { background: #f7f8fa; }
        .hero { background: linear-gradient(135deg, #12372a, #2e7d5b); color: #fff; }
        .feature-card { height: 100%; border: 0; box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,.06); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container py-2">
        <a class="navbar-brand fw-bold text-success" href="/">Ralio</a>
        <span class="text-secondary small">پدل و تنیس ایران</span>
    </div>
</nav>

<?= $content ?>

<footer class="border-top bg-white mt-5 py-4">
    <div class="container text-center text-secondary small">
        نسخه اولیه پلتفرم Ralio — آماده توسعه وب و اپلیکیشن موبایل
    </div>
</footer>
</body>
</html>
