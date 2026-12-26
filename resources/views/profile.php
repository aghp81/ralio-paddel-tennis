<?php
use App\Core\Session;

ob_start();
$roles = is_array($roles ?? null) ? $roles : [];
$cities = is_array($cities ?? null) ? $cities : [];
$errors = is_array($errors ?? null) ? $errors : [];
?>
<main class="profile-main">
    <div class="container profile-container">
        <div class="profile-heading">
            <div>
                <div class="section-kicker">حساب کاربری</div>
                <h1>پروفایل من</h1>
                <p>اطلاعاتی که بازیکن‌ها و مربی‌ها از تو می‌بینند.</p>
            </div>
            <a class="btn btn-outline-light" href="/dashboard">بازگشت به داشبورد</a>
        </div>

        <?php if (is_string($success ?? null) && $success !== ''): ?><div class="profile-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($errors !== []): ?><div class="auth-alert"><?php foreach ($errors as $error): ?><div><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?></div><?php endif; ?>

        <div class="profile-layout">
            <section class="profile-card profile-card--form">
                <div class="profile-card-title"><span class="profile-avatar">R</span><div><h2><?= htmlspecialchars((string)($user['display_name'] ?? 'بازیکن'), ENT_QUOTES, 'UTF-8') ?></h2><small><?= htmlspecialchars((string)($user['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></small></div></div>
                <form method="post" action="/profile" class="auth-form">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <label for="display_name">نام نمایشی</label>
                    <input id="display_name" name="display_name" value="<?= htmlspecialchars((string)($user['display_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="email">ایمیل</label>
                    <input id="email" value="<?= htmlspecialchars((string)($user['email'] ?? 'ثبت نشده'), ENT_QUOTES, 'UTF-8') ?>" disabled>

                    <label for="city_id">شهر</label>
                    <select id="city_id" name="city_id" class="profile-select">
                        <option value="">انتخاب شهر</option>
                        <?php foreach ($cities as $city): ?><option value="<?= htmlspecialchars((string)$city['id'], ENT_QUOTES, 'UTF-8') ?>" <?= (($user['city_id'] ?? '') === $city['id']) ? 'selected' : '' ?>><?= htmlspecialchars((string)$city['name_fa'], ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                    </select>

                    <label for="bio">درباره من</label>
                    <textarea id="bio" name="bio" rows="4" maxlength="1000" placeholder="سطح بازی، سبک بازی یا هدف تمرینی‌ات را بنویس..."><?= htmlspecialchars((string)($user['bio'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

                    <button class="btn btn-lime btn-lg" type="submit">ذخیره تغییرات <span aria-hidden="true">←</span></button>
                </form>
            </section>

            <aside class="profile-side">
                <section class="profile-card">
                    <div class="section-kicker">نقش‌های من</div>
                    <h2>دسترسی‌ها</h2>
                    <div class="role-list">
                        <?php foreach ($roles as $role): ?><span class="role-pill"><i></i><?= htmlspecialchars((string)$role['title'], ENT_QUOTES, 'UTF-8') ?></span><?php endforeach; ?>
                    </div>
                </section>
                <section class="profile-card profile-card--next">
                    <span class="profile-mini-icon">✦</span>
                    <h2>پروفایل حرفه‌ای بساز</h2>
                    <p>سطح بازی‌ات را ثبت کن تا برای پیدا کردن هم‌بازی و لیگ‌ها آماده باشی.</p>
                    <a href="/#services">امکانات Ralio <span aria-hidden="true">←</span></a>
                </section>
            </aside>
        </div>
    </div>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/layouts/app.php';
