<?php
/** @var string $pageTitle */
/** @var string $content */
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isAdminArea = str_starts_with($currentPath, '/admin');
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Ralio', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="Ralio؛ برای پیدا کردن زمین، هم‌بازی، مربی و مسابقات پدل و تنیس.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="ralio-page<?= $isAdminArea ? ' ralio-admin-page' : '' ?>">
<nav class="ralio-nav<?= $isAdminArea ? ' ralio-nav--admin' : '' ?>">
    <div class="container nav-inner">
        <a class="brand-lockup" href="/" aria-label="Ralio">
            <span class="brand-mark" aria-hidden="true">R</span>
            <span class="brand-word">Ralio</span>
        </a>

        <?php if ($isAdminArea): ?>
            <div class="admin-nav-links d-none d-md-flex" aria-label="ناوبری مدیریت">
                <a class="<?= $currentPath === '/admin' ? 'is-active' : '' ?>" href="/admin">نمای کلی</a>
                <a class="<?= $currentPath === '/admin/users' ? 'is-active' : '' ?>" href="/admin/users">کاربران و نقش‌ها</a>
            </div>
            <span class="admin-nav-label d-none d-lg-inline-flex">پنل مدیریت</span>
        <?php else: ?>
            <div class="nav-links d-none d-lg-flex">
                <a href="#booking">رزرو زمین</a>
                <a href="#services">خدمات</a>
                <a href="#how-it-works">چطور کار می‌کند؟</a>
                <a href="#magazine">مجله</a>
            </div>
        <?php endif; ?>

        <div class="nav-actions">
            <?php if (\App\Core\Auth::check()): ?>
                <?php if (\App\Core\Auth::isAdmin()): ?><a class="login-link d-none d-sm-inline-flex" href="/admin">مدیریت</a><?php endif; ?>
                <a class="login-link d-none d-sm-inline-flex" href="/dashboard">داشبورد</a>
                <form method="post" action="/logout" class="d-inline-flex">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(\App\Core\Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-lime btn-sm px-3" type="submit">خروج</button>
                </form>
            <?php else: ?>
                <a class="login-link d-none d-sm-inline-flex" href="/login">ورود</a>
                <a class="btn btn-lime btn-sm px-3" href="/register">شروع کن <span aria-hidden="true">←</span></a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<?= $content ?>

<footer class="ralio-footer">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <div class="brand-lockup brand-lockup--footer">
            <span class="brand-mark" aria-hidden="true">R</span>
            <span class="brand-word">Ralio</span>
        </div>
        <div class="footer-copy">Find <span>•</span> Match <span>•</span> Play</div>
        <div class="footer-copy">© <?= date('Y') ?> Ralio</div>
    </div>
</footer>
</body>
</html>
