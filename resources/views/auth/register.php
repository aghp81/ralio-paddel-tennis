<?php
use App\Core\Session;

ob_start();
$errors = is_array($errors ?? null) ? $errors : [];
$old = is_array($old ?? null) ? $old : [];
?>
<main class="auth-main">
    <div class="auth-decoration auth-decoration--one"></div>
    <div class="auth-decoration auth-decoration--two"></div>
    <section class="auth-card auth-card--register">
        <div class="auth-card-header">
            <div class="auth-eyebrow"><span></span> به بازی ملحق شو</div>
            <h1>حساب Ralio بساز</h1>
            <p>شروع یک بازی بهتر، فقط چند قدم فاصله دارد.</p>
        </div>

        <?php if ($errors !== []): ?>
            <div class="auth-alert" role="alert">
                <?php foreach ($errors as $error): ?><div><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/register" class="auth-form">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
            <label for="display_name">نام نمایشی</label>
            <input id="display_name" name="display_name" type="text" autocomplete="name" value="<?= htmlspecialchars((string)($old['displayName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="نامی که بازیکن‌ها می‌بینند" required>

            <label for="phone">شماره موبایل</label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= htmlspecialchars((string)($old['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="مثلاً 09121234567" required>

            <label for="email">ایمیل <small>(اختیاری)</small></label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?= htmlspecialchars((string)($old['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com">

            <label for="password">رمز عبور</label>
            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="حداقل ۸ کاراکتر" required>

            <label for="password_confirmation">تکرار رمز عبور</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="رمز عبور را دوباره وارد کنید" required>

            <button class="btn btn-lime btn-lg w-100" type="submit">ساخت حساب <span aria-hidden="true">←</span></button>
        </form>

        <p class="auth-terms">با ثبت‌نام، با قوانین استفاده و حریم خصوصی Ralio موافقت می‌کنی.</p>
    </section>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/../layouts/guest.php';
