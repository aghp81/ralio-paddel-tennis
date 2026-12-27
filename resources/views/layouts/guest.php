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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="ralio-page auth-page">
    <nav class="ralio-nav auth-nav">
        <div class="container nav-inner">
            <a class="brand-lockup" href="/" aria-label="Ralio">
                <span class="brand-mark" aria-hidden="true">R</span>
                <span class="brand-word">Ralio</span>
            </a>
            <a class="login-link" href="<?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'register') ? '/login' : '/register' ?>">
                <?= str_contains($_SERVER['REQUEST_URI'] ?? '', 'register') ? 'قبلاً حساب داری؟ ورود' : 'حساب نداری؟ ثبت‌نام' ?>
            </a>
        </div>
    </nav>

    <?= $content ?>
</body>
</html>
