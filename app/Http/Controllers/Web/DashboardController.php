<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;

final class DashboardController
{
    public function __construct(
        private readonly UserRepository $users = new UserRepository(),
        private readonly RoleRepository $roles = new RoleRepository(),
    )
    {
    }

    public function index(Request $request, array $parameters = []): Response
    {
        if (!Auth::check()) {
            return Response::redirect('/login');
        }

        $user = Auth::id() !== null ? $this->users->findById((string)Auth::id()) : null;

        if ($user === null) {
            Auth::logout();
            return Response::redirect('/login');
        }

        $roles = $this->roles->forUser((string)Auth::id());
        $roleCodes = array_map(static fn (array $role): string => (string)$role['code'], $roles);

        if (array_intersect(['admin', 'super_admin'], $roleCodes) !== []) {
            return Response::redirect('/admin');
        }

        [$dashboardType, $dashboardTitle, $dashboardDescription, $dashboardCards] = $this->dashboardFor($roleCodes);

        return Response::html(View::render('dashboard', [
            'pageTitle' => 'داشبورد | Ralio',
            'user' => $user,
            'roles' => $roles,
            'dashboardType' => $dashboardType,
            'dashboardTitle' => $dashboardTitle,
            'dashboardDescription' => $dashboardDescription,
            'dashboardCards' => $dashboardCards,
        ]));
    }

    private function dashboardFor(array $roleCodes): array
    {
        if (in_array('coach', $roleCodes, true)) {
            return ['coach', 'داشبورد مربی', 'کلاس‌ها، شاگردها و پروفایل مربی‌گری‌ات را مدیریت کن.', [
                ['icon' => '✦', 'title' => 'پروفایل مربی', 'description' => 'مدارک، سابقه و وضعیت تأیید پروفایل را تکمیل کن.', 'action' => 'ویرایش پروفایل', 'href' => '/profile'],
                ['icon' => '♧', 'title' => 'درخواست‌های کلاس', 'description' => 'درخواست‌های شاگردان در این بخش نمایش داده می‌شوند.', 'action' => 'به‌زودی', 'href' => '#'],
                ['icon' => '▣', 'title' => 'برنامه تمرین', 'description' => 'زمان‌های آزاد و کلاس‌های آینده را مدیریت کن.', 'action' => 'به‌زودی', 'href' => '#'],
            ]];
        }

        if (array_intersect(['club_manager', 'club_staff'], $roleCodes) !== []) {
            return ['club', 'داشبورد باشگاه', 'زمین‌ها، رزروها و پذیرش باشگاه را از یکجا مدیریت کن.', [
                ['icon' => '⌂', 'title' => 'اطلاعات باشگاه', 'description' => 'پروفایل باشگاه و اطلاعات تماس را تکمیل کن.', 'action' => 'به‌زودی', 'href' => '#'],
                ['icon' => '▦', 'title' => 'رزروهای امروز', 'description' => 'تقویم زمین‌ها و رزروهای امروز در این بخش قرار می‌گیرد.', 'action' => 'به‌زودی', 'href' => '#'],
                ['icon' => '₽', 'title' => 'گزارش درآمد', 'description' => 'گزارش مالی و تسویه‌حساب باشگاه را ببین.', 'action' => 'به‌زودی', 'href' => '#'],
            ]];
        }

        if (in_array('organizer', $roleCodes, true)) {
            return ['organizer', 'داشبورد برگزارکننده', 'مسابقه و لیگ بساز و شرکت‌کننده‌ها را مدیریت کن.', [
                ['icon' => '♜', 'title' => 'مسابقات من', 'description' => 'لیگ‌ها و تورنومنت‌های ایجادشده را مدیریت کن.', 'action' => 'به‌زودی', 'href' => '#'],
                ['icon' => '＋', 'title' => 'ساخت مسابقه', 'description' => 'یک مسابقه جدید برای بازیکن‌ها ایجاد کن.', 'action' => 'به‌زودی', 'href' => '#'],
                ['icon' => '◒', 'title' => 'گزارش نتایج', 'description' => 'نتایج و جدول امتیازات را بررسی کن.', 'action' => 'به‌زودی', 'href' => '#'],
            ]];
        }

        return ['player', 'داشبورد بازیکن', 'رزرو زمین، هم‌بازی و مسابقه بعدی‌ات را پیدا کن.', [
            ['icon' => '⌂', 'title' => 'رزرو زمین', 'description' => 'زمین پدل یا تنیس پیدا کن و سانس خودت را رزرو کن.', 'action' => 'شروع رزرو', 'href' => '/#booking'],
            ['icon' => '♧', 'title' => 'پیدا کردن هم‌بازی', 'description' => 'با بازیکنان هم‌سطح در شهر خودت مچ شو.', 'action' => 'مشاهده بازیکن‌ها', 'href' => '/#services'],
            ['icon' => '♜', 'title' => 'مسابقات و لیگ‌ها', 'description' => 'در تورنومنت‌ها شرکت کن و رتبه بگیر.', 'action' => 'به‌زودی', 'href' => '#'],
        ]];
    }
}
