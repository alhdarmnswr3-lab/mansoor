<?php
$pageTitle = 'عن المؤسس';
require_once 'includes/header.php';
?>

<!-- Founder Hero Section -->
<section class="position-relative py-5 overflow-hidden">
    <div class="container position-relative z-index-2">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-8 text-center" data-aos="zoom-in">
                
                <!-- Profile Image with Glow Effect -->
                <div class="position-relative d-inline-block mb-4">
                    <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-accent rounded-circle blur-lg opacity-50" style="filter: blur(50px); z-index: -1;"></div>
                    <img src="assets/images/team/mansour.jpg" class="rounded-circle shadow-lg border border-4 border-warning object-fit-cover" width="280" height="280" alt="Mansour Al-Haddar" style="box-shadow: 0 0 40px rgba(255, 193, 7, 0.4);">
                </div>

                <h1 class="display-3 fw-bold mb-2">منصور الهدار</h1>
                <p class="fs-4 text-warning mb-4">مهندس برمجيات & رائد أعمال تقني</p>
                
                <p class="lead text-light opacity-75 mx-auto mb-5" style="max-width: 800px; line-height: 1.8;">
                    "أؤمن بأن الكود ليس مجرد أسطر مكتوبة، بل هو أداة لصناعة المستقبل. شغفي يكمن في تحويل المشاكل المعقدة إلى حلول برمجية ذكية وبسيطة تخدم الإنسان وتطور الأعمال."
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Bio & Journey -->
<section class="section-padding">
    <div class="container">
        <div class="row g-5 align-items-center glass p-5">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <h2 class="display-5 fw-bold mb-4 text-white">الرحلة والخبرة</h2>
                <div class="vstack gap-4">
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <span class="badge bg-warning text-dark rounded-pill fs-5 px-3">Start</span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold text-white">البداية والشغف</h5>
                            <p class="text-white-50">بدأت رحلتي مع عالم التقنية منذ الصغر، مدفوعاً بفضول لا يعرف حدوداً لفهم "كيف تعمل الأشياء". هذا الفضول تحول سريعاً إلى احتراف في هندسة البرمجيات.</p>
                        </div>
                    </div>
                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <span class="badge bg-primary text-white rounded-pill fs-5 px-3">Now</span>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-bold text-white">تأسيس "منصور تك"</h5>
                            <p class="text-white-50">اليوم، أقود فريقاً من المبدعين لبناء أنظمة ERP، تطبيقات ذكية، وحلول سحابية تخدم مئات العملاء، مع التركيز الصارم على الجودة والابتكار.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <!-- Abstract Tech Visual -->
                <div class="position-relative rounded-4 overflow-hidden border border-light border-opacity-10" style="min-height: 400px; background: rgba(0,0,0,0.3);">
                    <!-- We can use font icons to create a tech cloud -->
                    <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                        <i class="bi bi-cpu text-primary opacity-25" style="font-size: 10rem;"></i>
                    </div>
                    <div class="position-absolute top-0 start-0 p-4">
                        <i class="bi bi-code-slash text-warning fs-1 float-robot"></i>
                    </div>
                    <div class="position-absolute bottom-0 end-0 p-4">
                        <i class="bi bi-cloud-check text-info fs-1 float-robot" style="animation-delay: 1s;"></i>
                    </div>
                    <div class="position-absolute top-50 end-0 p-4">
                        <i class="bi bi-database text-success fs-1 float-robot" style="animation-delay: 2s;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Expertise Areas -->
<section class="section-padding">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-5" data-aos="fade-up">مجالات الخبرة</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6" data-aos="flip-left" data-aos-delay="0">
                <div class="glass-card p-4 h-100 hover-scale text-center">
                    <i class="bi bi-braces fs-1 text-warning mb-3 d-inline-block"></i>
                    <h4 class="text-white">Full-Stack Dev</h4>
                    <p class="text-white-50 small">بناء أنظمة متكاملة من الصفر (Backend & Frontend) بأحدث التقنيات.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6" data-aos="flip-left" data-aos-delay="100">
                <div class="glass-card p-4 h-100 hover-scale text-center">
                    <i class="bi bi-robot fs-1 text-info mb-3 d-inline-block"></i>
                    <h4 class="text-white">AI Solutions</h4>
                    <p class="text-white-50 small">دمج الذكاء الاصطناعي لتحسين كفاءة الأعمال وتحليل البيانات.</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6" data-aos="flip-left" data-aos-delay="200">
                <div class="glass-card p-4 h-100 hover-scale text-center">
                    <i class="bi bi-clouds fs-1 text-primary mb-3 d-inline-block"></i>
                    <h4 class="text-white">Cloud Architecture</h4>
                    <p class="text-white-50 small">تصميم بنية تحتية سحابية آمنة وقابلة للتوسع (Scalable).</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Personal CTA -->
<section class="py-5 mb-5 text-center">
    <div class="container glass p-5 border-warning border-2" data-aos="zoom-in">
        <h3 class="fw-bold mb-3">هل لديك فكرة مشروع؟</h3>
        <p class="lead text-light mb-4">أنا أستمع جيداً للأفكار العظيمة. دعنا نناقش كيف يمكنني مساعدتك في تحويلها لواقع.</p>
        <a href="contact.php" class="btn btn-warning text-dark fw-bold btn-lg rounded-pill px-5">تواصل معي شخصياً</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
