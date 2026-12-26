# Database migrations

Migrationهای MySQL با نام‌گذاری زیر اضافه می‌شوند:

```text
YYYYMMDDHHMMSS_description.sql
```

هر Migration باید قابل اجرای مجدد یا دارای کنترل اجرای یک‌باره باشد. تغییرات ساختاری دیتابیس در کد PHP پراکنده نشوند.

## نصب بدون SSH

برای هاست اشتراکی، ابتدا یک دیتابیس خالی در پنل هاست بسازید، سپس فایل زیر را در phpMyAdmin روی همان دیتابیس Import کنید:

```text
database/install.sql
```

این فایل شامل `CREATE DATABASE` یا `DROP TABLE` نیست تا روی دسترسی‌های محدود هاست هم قابل استفاده باشد.

اگر دیتابیس نسخه قبلی را قبلاً Import کرده‌اید، به‌جای نصب مجدد، فایل زیر را روی همان دیتابیس Import کنید:

```text
database/upgrade_20261226_roles_profiles.sql
```
