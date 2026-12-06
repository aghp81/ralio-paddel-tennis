<?php
ob_start();
?>
<main>
    <section class="hero-section">
        <div class="hero-glow hero-glow--one"></div>
        <div class="hero-glow hero-glow--two"></div>
        <div class="container hero-container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 hero-copy">
                    <div class="eyebrow"><span></span> پلتفرم ورزش‌های راکتی ایران</div>
                    <h1>پیدا کن.<br><em>مچ شو.</em><br>بازی کن.</h1>
                    <p class="hero-lead">زمین، هم‌بازی، مربی و مسابقه؛ همه‌چیز برای بازی بعدی تو در یک جا.</p>
                    <div class="hero-actions">
                        <a href="#booking" class="btn btn-lime btn-lg">همین حالا شروع کن <span aria-hidden="true">←</span></a>
                        <a href="#services" class="text-link">بیشتر درباره Ralio <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="hero-proof">
                        <div class="avatar-stack" aria-hidden="true"><i>م</i><i>س</i><i>ک</i><i>+</i></div>
                        <div><strong>همراه بازیکن‌های فعال</strong><small>پدل و تنیس را با هم تجربه کن</small></div>
                    </div>
                </div>

                <div class="col-lg-6 hero-visual-wrap">
                    <div class="hero-orbit hero-orbit--one"></div>
                    <div class="hero-orbit hero-orbit--two"></div>
                    <div class="phone-shell" aria-label="پیش‌نمایش اپلیکیشن Ralio">
                        <div class="phone-notch"></div>
                        <div class="phone-screen">
                            <div class="phone-status"><span>9:41</span><span>● ◌ ▰</span></div>
                            <div class="phone-brand">Ralio<span>●</span></div>
                            <div class="phone-tagline">Find <b>•</b> Match <b>•</b> Play</div>
                            <div class="court-scene">
                                <div class="court-sky"></div>
                                <div class="court-fence"></div>
                                <div class="court-lines"></div>
                                <div class="court-racket" aria-hidden="true"></div>
                                <div class="court-ball" aria-hidden="true"></div>
                            </div>
                            <div class="phone-search-card">
                                <div><small>دنبال چی هستی؟</small><strong>رزرو زمین پدل</strong></div>
                                <span>⌕</span>
                            </div>
                            <div class="phone-shortcuts">
                                <div><span>⌂</span><small>زمین‌ها</small></div>
                                <div><span>♧</span><small>هم‌بازی</small></div>
                                <div><span>♜</span><small>مسابقات</small></div>
                            </div>
                        </div>
                    </div>
                    <div class="floating-card floating-card--players"><span class="floating-icon">✦</span><div><strong>۱۲۴</strong><small>بازیکن نزدیک تو</small></div></div>
                    <div class="floating-card floating-card--match"><span class="floating-icon">✓</span><div><strong>مچ جدید!</strong><small>سطح بازی مشابه تو</small></div></div>
                </div>
            </div>
        </div>
    </section>

    <section id="booking" class="booking-section">
        <div class="container">
            <div class="booking-panel">
                <div>
                    <div class="section-kicker">اولین قدم بازی بعدی</div>
                    <h2>زمینت را همین حالا پیدا کن</h2>
                    <p>شهر و ورزش را انتخاب کن تا نزدیک‌ترین زمین‌های آماده را ببینی.</p>
                </div>
                <div class="booking-form">
                    <select class="form-select form-select-lg" aria-label="ورزش"><option>پدل</option><option>تنیس</option></select>
                    <select class="form-select form-select-lg" aria-label="شهر"><option>تهران</option><option>مشهد</option><option>شیراز</option></select>
                    <button class="btn btn-lime btn-lg" type="button">جست‌وجوی زمین <span aria-hidden="true">←</span></button>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services-section">
        <div class="container">
            <div class="section-heading">
                <div><div class="section-kicker">همه برای بازی بهتر</div><h2>تو فقط بازی را انتخاب کن</h2></div>
                <p>Ralio کمک می‌کند سریع‌تر وارد زمین شوی و آدم‌های درست را برای بازی پیدا کنی.</p>
            </div>
            <div class="row g-4">
            <?php foreach ([
                ['01', 'رزرو زمین', 'تقویم لحظه‌ای زمین‌های پدل و تنیس را ببین و بدون تماس رزرو کن.', '↗'],
                ['02', 'هم‌بازی پیدا کن', 'با بازیکنان هم‌سطح در شهر خودت آشنا شو و بازی بساز.', '♧'],
                ['03', 'مربی انتخاب کن', 'مربی مناسب سطح و هدفت را پیدا کن و تمرینت را بچین.', '✦'],
                ['04', 'مسابقه بده', 'در لیگ‌ها و تورنومنت‌ها شرکت کن و رتبه بگیر.', '♜'],
            ] as [$number, $title, $description, $icon]): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="service-card">
                        <div class="service-top"><span><?= $number ?></span><b><?= $icon ?></b></div>
                        <h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="#booking" aria-label="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">بیشتر <span aria-hidden="true">←</span></a>
                    </article>
                </div>
            <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="steps-section">
        <div class="container">
            <div class="steps-card">
                <div class="section-kicker">سه حرکت تا شروع بازی</div>
                <h2>بازی بعدی‌ات نزدیک‌تر از چیزی است که فکر می‌کنی.</h2>
                <div class="steps-grid">
                    <?php foreach ([
                        ['۱', 'انتخاب کن', 'ورزش، شهر و سطح بازی‌ات را مشخص کن.'],
                        ['۲', 'مچ شو', 'زمین، مربی یا بازیکن مناسب را پیدا کن.'],
                        ['۳', 'بازی کن', 'قرار بگذار، امتیاز بگیر و بهتر شو.'],
                    ] as [$number, $title, $description]): ?>
                        <div class="step-item"><span><?= $number ?></span><div><h3><?= $title ?></h3><p><?= $description ?></p></div></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section id="magazine" class="magazine-section">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div><div class="section-kicker">از مجله Ralio</div><h2>برای بازی بعدی آماده شو</h2></div>
            <a href="#magazine" class="text-link">مشاهده همه مقاله‌ها <span aria-hidden="true">←</span></a>
        </div>
    </section>
</main>
<?php
$content = (string)ob_get_clean();
require __DIR__ . '/layouts/app.php';
