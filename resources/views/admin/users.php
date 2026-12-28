<?php
use App\Core\Session;

ob_start();
$users = $users ?? [];
$roles = $roles ?? [];
$errors = is_array($errors ?? null) ? $errors : [];
$statusLabels = ['active' => 'فعال', 'inactive' => 'غیرفعال', 'suspended' => 'مسدود'];
?>
<main class="admin-main">
    <div class="container admin-container">
        <div class="admin-heading"><div class="admin-heading-copy"><div class="section-kicker">کنترل دسترسی</div><h1>مدیریت کاربران و نقش‌ها</h1><p>نقش‌های هر حساب را با دقت تنظیم کن؛ تغییرات در Audit Log ثبت می‌شوند.</p></div><a class="btn btn-outline-light admin-back-button" href="/admin">← بازگشت به داشبورد</a></div>
        <?php if (is_string($success ?? null) && $success !== ''): ?><div class="profile-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <?php if ($errors !== []): ?><div class="auth-alert"><?php foreach ($errors as $error): ?><div><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></div><?php endforeach; ?></div><?php endif; ?>

        <section class="admin-panel user-management-panel">
            <div class="admin-table-heading"><div><div class="section-kicker">فهرست حساب‌ها</div><h2>کاربران سامانه</h2></div><span class="admin-count-badge"><?= count($users) ?> کاربر</span></div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead><tr><th>کاربر</th><th>وضعیت</th><th>تاریخ عضویت</th><th>نقش‌ها</th><th>ذخیره</th></tr></thead>
                    <tbody>
                    <?php foreach ($users as $user): $assigned = array_filter(explode(',', (string)$user['role_codes'])); ?>
                        <tr>
                            <td data-label="کاربر"><strong><?= htmlspecialchars((string)($user['display_name'] ?: 'بدون نام'), ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars((string)$user['phone'], ENT_QUOTES, 'UTF-8') ?><?= $user['email'] ? ' · ' . htmlspecialchars((string)$user['email'], ENT_QUOTES, 'UTF-8') : '' ?></small></td>
                            <td data-label="وضعیت"><span class="status-pill status-pill--<?= $user['status'] === 'active' ? 'active' : 'muted' ?>"><?= htmlspecialchars($statusLabels[$user['status']] ?? (string)$user['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="تاریخ عضویت" class="admin-date-cell"><?= htmlspecialchars((string)$user['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="نقش‌ها" colspan="2">
                                <form method="post" action="/admin/users/roles" class="role-edit-form">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="user_id" value="<?= htmlspecialchars((string)$user['id'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="role-checkboxes"><?php foreach ($roles as $role): ?><label><input type="checkbox" name="roles[]" value="<?= htmlspecialchars((string)$role['code'], ENT_QUOTES, 'UTF-8') ?>" <?= in_array($role['code'], $assigned, true) ? 'checked' : '' ?>><span><?= htmlspecialchars((string)$role['title'], ENT_QUOTES, 'UTF-8') ?></span></label><?php endforeach; ?></div>
                                    <button class="btn btn-lime btn-sm" type="submit">ذخیره نقش‌ها</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($users === []): ?><tr><td colspan="5" class="empty-state">کاربری برای نمایش وجود ندارد.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/../layouts/app.php';
