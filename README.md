# Ralio Padel & Tennis

نسخه اولیه پلتفرم رزرو زمین، پیدا کردن هم‌بازی، مربی و مسابقات پدل و تنیس.

## وضعیت فعلی

- PHP 8.2+
- MySQL به‌عنوان دیتابیس هدف
- Bootstrap 5 RTL برای وب
- مسیرهای وب و API جدا
- PSR-4 autoload با Composer
- معماری ماژولار و آماده اتصال اپلیکیشن Android/iOS
- دیتابیس اولیه قابل Import از phpMyAdmin
- ثبت‌نام، ورود، خروج و داشبورد اولیه کاربر
- RBAC اولیه با نقش‌های بازیکن، مربی، مدیر باشگاه، کارمند باشگاه، برگزارکننده، مدیر سیستم و مدیر ارشد
- پروفایل عمومی کاربر و ساختار پروفایل‌های تخصصی بازیکن، مربی، برگزارکننده و باشگاه
- داشبورد نقش‌محور برای کاربر، مربی، باشگاه، برگزارکننده و مدیریت سیستم
- مدیریت نقش کاربران و گزارش‌های پایه در داشبورد ادمین

## اجرای محلی

1. فایل `.env.example` را به `.env` کپی کنید و مشخصات MySQL را تنظیم کنید.
2. اگر Composer در دسترس است، اجرا کنید:

```bash
composer dump-autoload
```

3. سرور توسعه را اجرا کنید:

```bash
php -S localhost:8000 -t public public/index.php
```

4. صفحات زیر را بررسی کنید:

```text
http://localhost:8000/
http://localhost:8000/api/v1/health
http://localhost:8000/login
http://localhost:8000/register
```

## نصب دیتابیس بدون SSH

1. در پنل هاست یک دیتابیس خالی و یک کاربر MySQL بسازید.
2. در phpMyAdmin همان دیتابیس را انتخاب کنید.
3. فایل `database/install.sql` را Import کنید.
4. فایل `.env.example` را به `.env` تبدیل کنید و مشخصات دیتابیس را وارد کنید.

فایل SQL شامل `CREATE DATABASE` یا `DROP TABLE` نیست و برای Import در دسترسی‌های محدود هاست آماده شده است.

## احراز هویت اولیه

مسیرهای وب فعلی:

```text
GET  /login
POST /login
GET  /register
POST /register
POST /logout
GET  /dashboard
GET  /profile
POST /profile
GET  /admin
GET  /admin/users
POST /admin/users/roles
```

رمزها با `password_hash` ذخیره می‌شوند، فرم‌ها CSRF Token دارند و کاربر جدید با نقش `player` ساخته می‌شود.

## نقش‌های کاربری

```text
player        بازیکن؛ رزرو، هم‌بازی و درخواست مربی
coach         مربی؛ مدیریت پروفایل و خدمات مربیگری
club_manager  مدیر باشگاه؛ مدیریت باشگاه و رزروهای آن
club_staff    کارمند باشگاه؛ عملیات پذیرش و رزرو
organizer     برگزارکننده؛ ساخت و مدیریت مسابقات
admin         مدیر سیستم؛ مدیریت کاربران و محتوا
super_admin   مدیر ارشد؛ دسترسی کامل سیستم
```

## داشبورد مدیریت

داشبورد ادمین از مسیر `/admin` و مدیریت نقش کاربران از مسیر `/admin/users` در دسترس است. تغییر نقش‌ها در جدول `audit_logs` ثبت می‌شود. برای حفظ امنیت، نقش `super_admin` فقط توسط یک `super_admin` قابل اختصاص است.

اگر نقش مدیر ارشد را مستقیماً در phpMyAdmin تغییر داده‌اید، ابتدا فایل `database/upgrade_20261226_roles_profiles.sql` را Import کنید و سپس در صورت نیاز فایل `database/promote_user_to_super_admin.sql` را با شماره موبایل کاربر اجرا کنید. بعد از آن یک‌بار از حساب خارج و دوباره وارد شوید.

## قرارداد توسعه

- تغییرات هر مرحله در یک Commit مستقل ثبت می‌شوند.
- منطق کسب‌وکار در Controller قرار نمی‌گیرد.
- API با پیشوند `/api/v1` توسعه پیدا می‌کند.
- Migrationها در `database/migrations` نگهداری می‌شوند.
- اطلاعات حساس و فایل `.env` نباید Commit شوند.
