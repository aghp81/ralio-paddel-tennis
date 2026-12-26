<?php
use App\Core\Session;

ob_start();
?>
<main class="dashboard-main dashboard-main--<?= htmlspecialchars((string)($dashboardType ?? 'player'), ENT_QUOTES, 'UTF-8') ?>">
    <div class="container dashboard-container">
        <div class="dashboard-topbar">
            <div>
                <div class="section-kicker"><?= htmlspecialchars((string)($dashboardTitle ?? 'داشبورد'), ENT_QUOTES, 'UTF-8') ?></div>
                <h1>سلام، <?= htmlspecialchars((string)($user['display_name'] ?? 'کاربر'), ENT_QUOTES, 'UTF-8') ?> 👋</h1>
                <p><?= htmlspecialchars((string)($dashboardDescription ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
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
            <?php foreach (($dashboardCards ?? []) as $index => $card): ?>
                <article class="dashboard-tile <?= $index === 0 ? 'dashboard-tile--lime' : '' ?>"><span><?= htmlspecialchars((string)$card['icon'], ENT_QUOTES, 'UTF-8') ?></span><h2><?= htmlspecialchars((string)$card['title'], ENT_QUOTES, 'UTF-8') ?></h2><p><?= htmlspecialchars((string)$card['description'], ENT_QUOTES, 'UTF-8') ?></p><a href="<?= htmlspecialchars((string)$card['href'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string)$card['action'], ENT_QUOTES, 'UTF-8') ?> ←</a></article>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/layouts/app.php';
