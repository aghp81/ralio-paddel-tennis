<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\AuditLogRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;

final class AdminController
{
    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly RoleRepository $roles = new RoleRepository(),
        private readonly AuditLogRepository $auditLogs = new AuditLogRepository(),
    ) {
    }

    public function index(Request $request, array $parameters = []): Response
    {
        $guard = $this->guard();

        if ($guard !== null) {
            return $guard;
        }

        return Response::html(View::render('admin.dashboard', [
            'pageTitle' => 'مدیریت سیستم | Ralio',
            'stats' => [
                'users' => $this->users->countAll(),
                'active_users' => $this->users->countByStatus('active'),
                'pending_coaches' => $this->users->countPendingCoaches(),
                'pending_clubs' => $this->users->countPendingClubs(),
            ],
            'roleCounts' => $this->roles->userCounts(),
            'recentUsers' => array_slice($this->users->adminList(), 0, 8),
        ]));
    }

    public function users(Request $request, array $parameters = []): Response
    {
        $guard = $this->guard();

        if ($guard !== null) {
            return $guard;
        }

        return Response::html(View::render('admin.users', [
            'pageTitle' => 'مدیریت کاربران | Ralio',
            'users' => $this->users->adminList(),
            'roles' => $this->roles->allRoles(),
            'success' => Session::pullFlash('admin_success'),
            'errors' => Session::pullFlash('admin_errors', []),
        ]));
    }

    public function updateRoles(Request $request, array $parameters = []): Response
    {
        $guard = $this->guard();

        if ($guard !== null) {
            return $guard;
        }

        if (!Csrf::valid($request->input('_token'))) {
            return $this->adminError('درخواست نامعتبر است.');
        }

        $userId = trim((string)$request->input('user_id'));
        $submittedRoles = $request->input('roles', []);
        $submittedRoles = is_array($submittedRoles) ? array_map('strval', $submittedRoles) : [];
        $allowedRoles = array_map(static fn (array $role): string => (string)$role['code'], $this->roles->allRoles());
        $roleCodes = array_values(array_intersect($submittedRoles, $allowedRoles));

        if ($userId === '') {
            return $this->adminError('کاربر انتخاب نشده است.');
        }

        if ($roleCodes === []) {
            $roleCodes = ['player'];
        }

        // Only a super admin can grant super_admin. This prevents a normal admin
        // from escalating another account beyond their own authority.
        if (in_array('super_admin', $roleCodes, true) && !Auth::hasRole('super_admin')) {
            return $this->adminError('فقط مدیر ارشد می‌تواند نقش مدیر ارشد را اختصاص دهد.');
        }

        // Prevent an administrator from accidentally removing their own last admin role.
        if ($userId === Auth::id() && !array_intersect(['admin', 'super_admin'], $roleCodes)) {
            return $this->adminError('نمی‌توانید آخرین نقش مدیریتی حساب خودتان را حذف کنید.');
        }

        $this->roles->replaceUserRoles($userId, $roleCodes);
        $this->auditLogs->record(Auth::id(), 'user.roles_updated', 'user', $userId, ['roles' => $roleCodes]);
        Session::flash('admin_success', 'نقش‌های کاربر با موفقیت به‌روزرسانی شد.');

        return Response::redirect('/admin/users');
    }

    private function guard(): ?Response
    {
        if (!Auth::check()) {
            return Response::redirect('/login');
        }

        if (!Auth::hasPermission('user.manage')) {
            return Response::html(View::render('errors.forbidden', [
                'pageTitle' => 'دسترسی غیرمجاز | Ralio',
            ]), 403);
        }

        return null;
    }

    private function adminError(string $message): Response
    {
        Session::flash('admin_errors', [$message]);

        return Response::redirect('/admin/users');
    }
}
