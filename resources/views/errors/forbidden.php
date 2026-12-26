<?php
ob_start();
?>
<main class="auth-main">
    <section class="auth-card text-center">
        <div class="auth-eyebrow justify-content-center"><span></span> دسترسی محدود <span></span></div>
        <h1>اجازه دسترسی ندارید</h1>
        <p class="text-secondary mt-3">این بخش فقط برای نقش‌های مجاز سیستم در دسترس است.</p>
        <a class="btn btn-lime mt-3" href="/dashboard">بازگشت به داشبورد</a>
    </section>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/../layouts/guest.php';
