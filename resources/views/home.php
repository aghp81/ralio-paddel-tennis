<?php
ob_start();
?>
<main>
    <section class="hero py-5">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge text-bg-light mb-3">نسخه اولیه</span>
                    <h1 class="display-5 fw-bold">راحت‌تر بازی کن؛ زمین، هم‌بازی و مربی پیدا کن.</h1>
                    <p class="lead mt-3 mb-4">رزرو زمین پدل و تنیس، پیدا کردن بازیکن هم‌سطح و شرکت در مسابقات، در یک پلتفرم.</p>
                    <a href="#features" class="btn btn-light btn-lg">مشاهده امکانات</a>
                </div>
                <div class="col-lg-5">
                    <div class="bg-white text-dark rounded-4 p-4 shadow">
                        <h2 class="h5">شروع جست‌وجو</h2>
                        <div class="row g-2 mt-2">
                            <div class="col-6"><select class="form-select"><option>پدل</option><option>تنیس</option></select></div>
                            <div class="col-6"><select class="form-select"><option>تهران</option><option>مشهد</option></select></div>
                            <div class="col-12"><button class="btn btn-success w-100" type="button">جست‌وجوی زمین</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="container py-5">
        <div class="row g-4">
            <?php foreach ([
                ['رزرو آنلاین زمین', 'تقویم لحظه‌ای زمین‌های پدل و تنیس را ببین و رزروت را ثبت کن.'],
                ['پیدا کردن هم‌بازی', 'با بازیکنان هم‌سطح در شهر خودت آشنا شو و بازی بساز.'],
                ['مربی مناسب', 'مربی‌های تأییدشده را بر اساس ورزش، شهر و هدف تمرینی پیدا کن.'],
                ['لیگ و مسابقات', 'در تورنومنت‌ها و لیگ‌های ماهانه شرکت کن و رتبه بگیر.'],
            ] as [$title, $description]): ?>
                <div class="col-md-6 col-xl-3">
                    <div class="card feature-card p-3">
                        <div class="card-body">
                            <h2 class="h5 text-success"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="text-secondary mb-0"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/layouts/app.php';
