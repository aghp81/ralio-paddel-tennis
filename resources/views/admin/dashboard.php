<?php
ob_start();
$stats = $stats ?? [];
$roleCounts = $roleCounts ?? [];
$recentUsers = $recentUsers ?? [];
?>
<main class="admin-main">
    <div class="container admin-container">
        <div class="admin-heading">
            <div class="admin-heading-copy"><div class="section-kicker">مرکز کنترل Ralio</div><h1>داشبورد مدیریت</h1><p>وضعیت کاربران، نقش‌ها و درخواست‌های سیستم را از اینجا کنترل کن.</p></div>
            <div class="admin-heading-actions">
                <span class="admin-live-status"><i></i> سیستم فعال</span>
                <a class="btn btn-lime" href="/admin/users">مدیریت کاربران <span aria-hidden="true">←</span></a>
            </div>
        </div>

        <div class="admin-stat-grid">
            <article class="admin-stat"><div class="admin-stat-icon">♙</div><span>کاربران کل</span><strong><?= (int)($stats['users'] ?? 0) ?></strong><small>ثبت‌شده در سیستم</small></article>
            <article class="admin-stat admin-stat--lime"><div class="admin-stat-icon">✓</div><span>کاربران فعال</span><strong><?= (int)($stats['active_users'] ?? 0) ?></strong><small>حساب‌های قابل استفاده</small></article>
            <article class="admin-stat"><div class="admin-stat-icon">◎</div><span>مربی‌های منتظر تأیید</span><strong><?= (int)($stats['pending_coaches'] ?? 0) ?></strong><small>نیازمند بررسی مدارک</small></article>
            <article class="admin-stat"><div class="admin-stat-icon">⌂</div><span>باشگاه‌های منتظر تأیید</span><strong><?= (int)($stats['pending_clubs'] ?? 0) ?></strong><small>نیازمند بررسی اطلاعات</small></article>
        </div>

        <div class="admin-content-grid">
            <section class="admin-panel">
                <div class="admin-panel-heading"><div><div class="section-kicker">گزارش نقش‌ها</div><h2>توزیع کاربران</h2></div><a href="/admin/users">مشاهده کاربران ←</a></div>
                <div class="role-report-list">
                    <?php foreach ($roleCounts as $role): ?><div class="role-report-row"><span><?= htmlspecialchars((string)$role['title'], ENT_QUOTES, 'UTF-8') ?></span><div class="role-progress"><i style="width: <?= ((int)($stats['users'] ?? 0) > 0) ? min(100, ((int)$role['total'] / (int)$stats['users']) * 100) : 0 ?>%"></i></div><strong><?= (int)$role['total'] ?></strong></div><?php endforeach; ?>
                </div>
            </section>
            <section class="admin-panel">
                <div class="admin-panel-heading"><div><div class="section-kicker">آخرین فعالیت</div><h2>کاربران جدید</h2></div></div>
                <div class="recent-user-list">
                    <?php foreach ($recentUsers as $user): ?><div class="recent-user-row"><span class="recent-avatar">R</span><div><strong><?= htmlspecialchars((string)($user['display_name'] ?: 'بدون نام'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars((string)$user['phone'], ENT_QUOTES, 'UTF-8') ?></small></div><em><?= htmlspecialchars((string)($user['role_titles'] ?: 'بدون نقش'), ENT_QUOTES, 'UTF-8') ?></em></div><?php endforeach; ?>
                    <?php if ($recentUsers === []): ?><p class="empty-state">هنوز کاربری ثبت نشده است.</p><?php endif; ?>
                </div>
            </section>
        </div>

        <div class="admin-quick-grid">
            <a class="admin-quick-card" href="/admin/users"><span>♙</span><div><h3>کاربران و نقش‌ها</h3><p>نقش هر کاربر را تعیین و دسترسی‌ها را کنترل کن.</p></div><b>←</b></a>
            <a class="admin-quick-card" href="/admin"><span>✦</span><div><h3>گزارش سیستم</h3><p>آمار کاربران و وضعیت تأییدها را بررسی کن.</p></div><b>←</b></a>
            <a class="admin-quick-card" href="/admin"><span>⚙</span><div><h3>تنظیمات آینده</h3><p>محتوا، پیام‌ها و تنظیمات کسب‌وکار در این بخش قرار می‌گیرند.</p></div><b>←</b></a>
        </div>
    </div>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/../layouts/app.php';
