<?php
$pageTitle = 'خدماتنا التقنية';
require_once 'includes/header.php';

// Services Array (Ideally this could be fetched from DB, but defining here for custom UI control if needed)
$services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
?>

<!-- Services Hero -->
<section class="position-relative py-5 overflow-hidden text-center">
    <div class="container position-relative z-index-2 py-5">
        <h1 class="display-3 fw-bold mb-3" data-aos="zoom-in">نحول التحديات إلى <span class="text-warning">حلول ذكية</span></h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width: 700px;" data-aos="fade-up" data-aos-delay="100">
            نقدم حزمة متكاملة من الخدمات الرقمية التي تغطي كل جانب من جوانب مشروعك، من الفكرة الأولية وحتى الإطلاق والنجاح.
        </p>
    </div>
</section>

<!-- Process Workflow Section (How We Work) -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>كيف نعمل؟</h2>
            <p>منهجية علمية تضمن نجاح مشروعك من المحاولة الأولى</p>
        </div>
        <div class="row g-4 text-center position-relative">
            <!-- Connecting Line -->
            <div class="d-none d-lg-block position-absolute start-0 end-0 top-50 translate-middle-y border-top border-2 border-warning opacity-50 z-index-0" style="width: 80%; margin: 0 auto; border-style: dashed !important;"></div>
            
            <div class="col-lg-3 col-md-6 position-relative z-index-1" data-aos="fade-up" data-aos-delay="0">
                <div class="glass p-4 rounded-circle d-inline-block mb-3 border border-warning shadow-lg" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-lightbulb fs-1 text-warning"></i>
                </div>
                <h5 class="fw-bold text-white">1. التخطيط</h5>
                <p class="small text-white-50">تحليل المتطلبات ودراسة الجدوى التقنية.</p>
            </div>
            <div class="col-lg-3 col-md-6 position-relative z-index-1" data-aos="fade-up" data-aos-delay="150">
                <div class="glass p-4 rounded-circle d-inline-block mb-3 border border-info shadow-lg" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-pencil-square fs-1 text-info"></i>
                </div>
                <h5 class="fw-bold text-white">2. التصميم</h5>
                <p class="small text-white-50">تجربة مستخدم (UX) جذابة وواجهة عصرية.</p>
            </div>
            <div class="col-lg-3 col-md-6 position-relative z-index-1" data-aos="fade-up" data-aos-delay="300">
                <div class="glass p-4 rounded-circle d-inline-block mb-3 border border-success shadow-lg" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-code-slash fs-1 text-success"></i>
                </div>
                <h5 class="fw-bold text-white">3. التطوير</h5>
                <p class="small text-white-50">برمجة نظيفة باستخدام أحدث التقنيات.</p>
            </div>
            <div class="col-lg-3 col-md-6 position-relative z-index-1" data-aos="fade-up" data-aos-delay="450">
                <div class="glass p-4 rounded-circle d-inline-block mb-3 border border-danger shadow-lg" style="width: 120px; height: 120px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-rocket-takeoff fs-1 text-danger"></i>
                </div>
                <h5 class="fw-bold text-white">4. الإطلاق</h5>
                <p class="small text-white-50">نشر المشروع والدعم الفني المستمر.</p>
            </div>
        </div>
    </div>
</section>

<!-- Detailed Services Grid -->
<section class="section-padding">
    <div class="container">
        <h2 class="display-6 fw-bold mb-5 text-center text-white" data-aos="zoom-in">حلولنا المفصلة</h2>
        <div class="row g-4">
            <?php foreach ($services as $index => $service): ?>
            <div class="col-md-4 mb-4" data-aos="flip-right" data-aos-delay="<?php echo ($index % 3 + 1) * 100; ?>">
                <div class="glass-card h-100 p-4 d-flex flex-column hover-scale" style="transition: all 0.3s ease;">
                    <div class="mb-4 text-center">
                        <?php if($service['image']): ?>
                             <img src="<?php echo $service['image']; ?>" class="rounded shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" alt="<?php echo htmlspecialchars($service['title']); ?>">
                        <?php else: ?>
                            <div class="d-inline-flex bg-white bg-opacity-10 rounded-circle p-3">
                                <i class="bi <?php echo htmlspecialchars($service['icon']); ?> fs-1 text-accent"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h4 class="fw-bold text-center mb-3 text-white"><?php echo htmlspecialchars($service['title']); ?></h4>
                    <p class="text-white-50 flex-grow-1 text-center" style="font-size: 0.95rem; line-height: 1.6;">
                        <?php echo htmlspecialchars($service['description']); ?>
                    </p>
                    <div class="mt-4 text-center">
                        <a href="contact.php?service=<?php echo urlencode($service['title']); ?>" class="btn btn-outline-light rounded-pill w-100 fw-bold">
                            اطلب الخدمة <i class="bi bi-arrow-left ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Technologies We Use -->
<section class="py-5">
    <div class="container glass p-4 text-center">
        <p class="text-warning fw-bold mb-4">نفخر باستخدام أحدث التقنيات</p>
        <div class="d-flex flex-wrap justify-content-center gap-4 align-items-center opacity-75">
            <i class="bi bi-filetype-html fs-2 text-white" title="HTML5"></i>
            <i class="bi bi-filetype-css fs-2 text-white" title="CSS3"></i>
            <i class="bi bi-filetype-js fs-2 text-warning" title="JavaScript"></i>
            <i class="bi bi-filetype-php fs-2 text-primary" title="PHP"></i>
            <i class="bi bi-database fs-2 text-info" title="MySQL"></i>
            <i class="bi bi-bootstrap fs-2 text-white" title="Bootstrap"></i>
            <i class="bi bi-wordpress fs-2 text-white" title="WordPress"></i>
            <span class="fw-bold fs-4 text-white">Laravel</span>
            <span class="fw-bold fs-4 text-white">React</span>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-padding text-center">
    <div class="container" data-aos="zoom-in-up">
        <h2 class="fw-bold mb-4">هل مشروعك فريد من نوعه؟</h2>
        <p class="lead text-white-50 mb-4">نحن نعشق التحديات المعقدة. تواصل معنا لنبني حلاً خصيصاً لك.</p>
        <a href="contact.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">تواصل مع الخبراء</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
