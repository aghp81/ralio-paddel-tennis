# Ralio Padel & Tennis

نسخه اولیه پلتفرم رزرو زمین، پیدا کردن هم‌بازی، مربی و مسابقات پدل و تنیس.

## وضعیت فعلی

- PHP 8.2+
- MySQL به‌عنوان دیتابیس هدف
- Bootstrap 5 RTL برای وب
- مسیرهای وب و API جدا
- PSR-4 autoload با Composer
- معماری ماژولار و آماده اتصال اپلیکیشن Android/iOS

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
```

## قرارداد توسعه

- تغییرات هر مرحله در یک Commit مستقل ثبت می‌شوند.
- منطق کسب‌وکار در Controller قرار نمی‌گیرد.
- API با پیشوند `/api/v1` توسعه پیدا می‌کند.
- Migrationها در `database/migrations` نگهداری می‌شوند.
- اطلاعات حساس و فایل `.env` نباید Commit شوند.
