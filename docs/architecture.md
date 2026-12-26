# معماری نسخه اولیه Ralio

## هدف

این نسخه با PHP و MySQL برای وب ساخته می‌شود، اما API از ابتدا بخشی مستقل از برنامه است تا اپلیکیشن Android و iOS بعداً بدون بازنویسی منطق کسب‌وکار به آن متصل شوند.

## اصول

- وب و موبایل فقط از API نسخه‌بندی‌شده استفاده می‌کنند.
- منطق کسب‌وکار داخل Controllerها نوشته نمی‌شود؛ هر قابلیت در ماژول مستقل قرار می‌گیرد.
- دیتابیس MySQL با Migrationهای نسخه‌بندی‌شده مدیریت می‌شود.
- شناسه‌های اصلی UUID یا شناسه‌های پایدار هستند و در API افشا می‌شوند.
- زمان‌ها در UTC ذخیره و در رابط کاربری به منطقه زمانی کاربر نمایش داده می‌شوند.
- مبلغ‌ها به‌صورت عدد صحیح و همراه با واحد پول ذخیره می‌شوند.
- اطلاعات مالی و رزرو دارای Audit Log هستند.
- فایل‌های رسانه‌ای خارج از دیتابیس نگهداری و فقط metadata آن‌ها ذخیره می‌شود.

## ساختار لایه‌ای

```text
Presentation: routes, controllers, views, API resources
Application: use cases and validation
Domain: business rules and entities
Infrastructure: PDO repositories, storage, notifications
```

## ماژول‌های آینده

```text
Identity
Users
Sports
Clubs
Courts
Booking
Payments
Matchmaking
Coaches
Competitions
Social
Content
Notifications
```

## نقش‌های کاربری و پروفایل‌ها

نقش‌ها در جدول‌های `roles` و `user_roles` نگهداری می‌شوند و دسترسی‌ها در `permissions` و `role_permissions` قرار دارند.

```text
player        پروفایل بازیکن، رزرو، هم‌بازی و درخواست مربی
coach         پروفایل مربی، خدمات آموزشی و وضعیت تأیید
club_manager  مالک یا مدیر باشگاه و مدیریت رزروها
club_staff    پذیرش و عملیات روزانه باشگاه
organizer     ساخت و مدیریت لیگ و تورنومنت
admin         مدیریت کاربران، محتوا و تنظیمات
super_admin   دسترسی کامل سیستم
```

اطلاعات عمومی همه کاربران در `user_profiles` ذخیره می‌شود. اطلاعات تخصصی در جداول زیر جدا نگه داشته می‌شوند:

```text
player_profiles
coach_profiles
coach_sports
organizer_profiles
clubs
club_members
```

این تفکیک اجازه می‌دهد نقش یک کاربر در آینده تغییر کند یا یک کاربر چند نقش داشته باشد، بدون اینکه ساختار پروفایل عمومی یا اطلاعات اصلی کاربر شکسته شود.

در نسخه اول، فقط هسته HTTP، صفحه اصلی و health endpoint ساخته شده است. در مرحله بعد، Migrationهای MySQL و ماژول Identity/Users اضافه می‌شوند.

## قرارداد API اولیه

```text
GET /api/v1/health
```

تمام endpointهای آینده باید زیر `/api/v1` قرار بگیرند. تغییرات ناسازگار باید در نسخه جدید API ارائه شوند.
