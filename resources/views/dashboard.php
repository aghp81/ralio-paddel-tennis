<?php
use App\Core\Session;

ob_start();
?>
<main class="dashboard-main">
    <div class="container dashboard-container">
        <div class="dashboard-topbar">
            <div>
                <div class="section-kicker">داشبورد بازیکن</div>
                <h1>سلام، <?= htmlspecialchars((string)($user['display_name'] ?? 'بازیکن'), ENT_QUOTES, 'UTF-8') ?> 👋</h1>
                <p>از اینجا بازی بعدی‌ات را بساز.</p>
            </div>
            <form method="post" action="/logout">
                <input type="hidden" name="_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                <button class="btn btn-outline-light" type="submit">خروج</button>
            </form>
        </div>
        <div class="dashboard-role-row">
            <?php foreach (($roles ?? []) as $role): ?><span class="role-pill"><i></i><?= htmlspecialchars((string)$role['title'], ENT_QUOTES, 'UTF-8') ?></span><?php endforeach; ?>
            <a class="profile-shortcut" href="/profile">ویرایش پروفایل ←</a>
        </div>
        <div class="dashboard-grid">
            <article class="dashboard-tile dashboard-tile--lime"><span>⌂</span><h2>رزرو زمین</h2><p>زمین پدل یا تنیس پیدا کن.</p><a href="/#booking">شروع کن ←</a></article>
            <article class="dashboard-tile"><span>♧</span><h2>هم‌بازی</h2><p>با بازیکن هم‌سطح مچ شو.</p><a href="/#services">مشاهده ←</a></article>
            <article class="dashboard-tile"><span>♜</span><h2>مسابقات</h2><p>در لیگ‌ها و تورنومنت‌ها شرکت کن.</p><a href="/#services">به‌زودی ←</a></article>
        </div>
    </div>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/layouts/app.php';
