<?php
$pageTitle = 'الاستضافة والدومينات';
require_once 'includes/header.php';
?>

<!-- Hero Section with Rocket -->
<div class="position-relative text-center py-5 mb-5 overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 glass z-index-1"></div>
    <div class="container position-relative z-index-2">
        <div class="rocket-container mb-4">
            <div class="rocket">🚀</div>
        </div>
        <h1 class="fw-bold mb-3 display-4 text-white" data-aos="zoom-in">أطلق موقعك للعالم</h1>
        <p class="lead text-light mb-5" data-aos="fade-up">احجز نطاقك الخاص واستضف موقعك على أقوى الخوادم السحابية</p>
        
        <!-- Domain Search -->
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <div class="col-md-8">
                <div class="domain-search-wrapper d-flex p-2">
                    <input type="text" class="form-control bg-transparent border-0 text-white shadow-none fs-5 ps-4" placeholder="ابحث عن الدومين (مثال: myproject.com)">
                    <button class="btn btn-primary rounded-pill px-5 fw-bold ms-2">بحث</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pricing Section -->
<div class="container section-padding">
    <div class="section-title" data-aos="fade-up">
        <h2>باقات الاستضافة</h2>
        <p class="mt-2 text-muted">اختر الخطة المناسبة لانطلاقة مشروعك</p>
    </div>
    
    <div class="row align-items-center">
        <!-- Basic Plan -->
        <div class="col-lg-4 mb-4" data-aos="fade-right">
            <div class="glass-card pricing-table h-100 p-4 text-center">
                <h3 class="fw-bold text-light">الانطلاق</h3>
                <div class="display-4 fw-bold text-primary my-3">$5</div>
                <p class="text-muted">للمواقع الشخصية الصغيرة</p>
                <hr class="border-secondary my-4">
                <ul class="list-unstyled text-light text-start mx-auto" style="max-width: 200px;">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> مساحة 10 جيجا</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> بريد إلكتروني واحد</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> دومين مجاني</li>
                    <li class="mb-3"><i class="bi bi-dash-circle text-muted me-2"></i> دعم فني محدود</li>
                </ul>
                <a href="contact.php?plan=basic" class="btn btn-outline-light w-100 rounded-pill mt-4">احجز الآن</a>
            </div>
        </div>

        <!-- Pro Plan (Featured) -->
        <div class="col-lg-4 mb-4" data-aos="flip-up">
            <div class="glass-card pricing-table featured p-5 text-center position-relative bg-gradient-dark">
                <div class="position-absolute top-0 start-50 translate-middle">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">الأكثر مبيعاً</span>
                </div>
                <h3 class="fw-bold text-white">المحترفين</h3>
                <div class="display-3 fw-bold text-accent my-3">$15</div>
                <p class="text-light opacity-75">للشركات والمتاجر الإلكترونية</p>
                <hr class="border-light opacity-25 my-4">
                <ul class="list-unstyled text-white text-start mx-auto" style="max-width: 200px;">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-accent me-2"></i> مساحة غير محدودة</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-accent me-2"></i> بريد إلكتروني غير محدود</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-accent me-2"></i> دومين .com مجاني</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-accent me-2"></i> شهادة SSL مجانية</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-accent me-2"></i> دعم فني VIP</li>
                </ul>
                <a href="contact.php?plan=pro" class="btn btn-primary w-100 btn-lg rounded-pill mt-4 shadow-lg">احجز الآن 🚀</a>
            </div>
        </div>

        <!-- Enterprise Plan -->
        <div class="col-lg-4 mb-4" data-aos="fade-left">
            <div class="glass-card pricing-table h-100 p-4 text-center">
                <h3 class="fw-bold text-light">الشركات</h3>
                <div class="display-4 fw-bold text-primary my-3">$45</div>
                <p class="text-muted">للمشاريع الكبرى والتطبيقات</p>
                <hr class="border-secondary my-4">
                <ul class="list-unstyled text-light text-start mx-auto" style="max-width: 200px;">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> خادم خاص (VPS)</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> موارد مخصصة</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> نسخ احتياطي يومي</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-success me-2"></i> مدير حساب خاص</li>
                </ul>
                <a href="contact.php?plan=enterprise" class="btn btn-outline-light w-100 rounded-pill mt-4">تواصل معنا</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
