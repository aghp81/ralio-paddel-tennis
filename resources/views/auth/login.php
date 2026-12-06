<?php
use App\Core\Session;

ob_start();
$errors = is_array($errors ?? null) ? $errors : [];
$old = is_array($old ?? null) ? $old : [];
?>
<main class="auth-main">
    <div class="auth-decoration auth-decoration--one"></div>
    <div class="auth-decoration auth-decoration--two"></div>
    <section class="auth-card">
        <div class="auth-card-header">
            <div class="auth-eyebrow"><span></span> خوش برگشتی</div>
            <h1>وارد Ralio شو</h1>
            <p>بازی بعدی‌ات منتظر توست.</p>
        </div>

        <?php if ($errors !== []): ?>
            <div class="auth-alert" role="alert">
                <?php foreach ($errors as $error): ?><div><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/login" class="auth-form">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <label for="login">شماره موبایل یا ایمیل</label>
            <input id="login" name="login" type="text" autocomplete="username" value="<?= htmlspecialchars((string)($old['login'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="مثلاً 09121234567" required>

            <div class="form-label-row"><label for="password">رمز عبور</label><a href="#forgot">فراموشی رمز؟</a></div>
            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="رمز عبور خود را وارد کنید" required>

            <button class="btn btn-lime btn-lg w-100" type="submit">ورود به حساب <span aria-hidden="true">←</span></button>
        </form>

        <div class="auth-divider"><span>یا</span></div>
        <p class="auth-switch">حساب کاربری نداری؟ <a href="/register">ثبت‌نام کن</a></p>
    </section>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/../layouts/guest.php';
