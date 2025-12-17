<?php
$pageTitle = 'السيرة الذاتية - منصور الهدار';
require_once 'includes/header.php';
?>

<!-- Print Styles -->
<style>
    @media print {
        body { background: #fff !important; color: #000 !important; }
        .glass, .glass-card { background: none !important; box-shadow: none !important; border: 1px solid #ddd !important; }
        .no-print { display: none !important; }
        .text-white, .text-light, .text-white-50 { color: #000 !important; }
        .bg-dark { background: #fff !important; }
        a { text-decoration: none !important; color: #000 !important; }
    }
</style>

<div class="container py-5">
    
    <!-- Actions Bar -->
    <div class="d-flex justify-content-end mb-4 no-print" data-aos="fade-down">
        <button onclick="window.print()" class="btn btn-outline-light rounded-pill px-4 me-2"><i class="bi bi-printer me-2"></i> طباعة / PDF</button>
        <a href="contact.php" class="btn btn-primary rounded-pill px-4"><i class="bi bi-envelope me-2"></i> تواصل معي</a>
    </div>

    <div class="row g-4">
        <!-- Sidebar (Personal Info & Skills) -->
        <div class="col-lg-4" data-aos="fade-left">
            <div class="glass p-4 rounded-4 h-100 position-sticky" style="top: 100px;">
                <!-- Profile Header -->
                <div class="text-center mb-5">
                    <img src="assets/images/team/mansour.jpg" class="rounded-circle border border-4 border-warning shadow-lg mb-3" width="180" height="180" style="object-fit: cover;" alt="Mansour">
                    <h2 class="fw-bold text-white mb-1">منصور الهدار</h2>
                    <p class="text-warning mb-3">Software Engineer & Entrepreneur</p>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-github"></i></a>
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle"><i class="bi bi-envelope"></i></a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="mb-5">
                    <h5 class="fw-bold text-white border-bottom border-light border-opacity-25 pb-2 mb-3">معلومات الاتصال</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-3"><i class="bi bi-geo-alt me-2 text-primary"></i> الرياض، المملكة العربية السعودية</li>
                        <li class="mb-3"><i class="bi bi-phone me-2 text-primary"></i> +966 50 000 0000</li>
                        <li class="mb-3"><i class="bi bi-envelope me-2 text-primary"></i> me@mansour.tech</li>
                        <li class="mb-3"><i class="bi bi-globe me-2 text-primary"></i> www.mansour.tech</li>
                    </ul>
                </div>

                <!-- Skills -->
                <div class="mb-5">
                    <h5 class="fw-bold text-white border-bottom border-light border-opacity-25 pb-2 mb-3">المهارات التقنية</h5>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between text-white-50 small mb-1">
                            <span>Full-Stack Development</span>
                            <span>95%</span>
                        </div>
                        <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: 95%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between text-white-50 small mb-1">
                            <span>Cloud Computing (AWS)</span>
                            <span>85%</span>
                        </div>
                        <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                            <div class="progress-bar bg-info" style="width: 85%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between text-white-50 small mb-1">
                            <span>AI & Machine Learning</span>
                            <span>80%</span>
                        </div>
                        <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                            <div class="progress-bar bg-danger" style="width: 80%"></div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="badge bg-dark border border-secondary text-light">PHP/Laravel</span>
                        <span class="badge bg-dark border border-secondary text-light">React.js</span>
                        <span class="badge bg-dark border border-secondary text-light">Python</span>
                        <span class="badge bg-dark border border-secondary text-light">Docker</span>
                        <span class="badge bg-dark border border-secondary text-light">SQL</span>
                    </div>
                </div>

                <!-- Languages -->
                <div>
                    <h5 class="fw-bold text-white border-bottom border-light border-opacity-25 pb-2 mb-3">اللغات</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="d-flex justify-content-between mb-2">
                            <span>العربية</span>
                            <span class="text-success">اللغة الأم</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>الإنجليزية</span>
                            <span class="text-info">متقدم (C1)</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content (Experience & Education) -->
        <div class="col-lg-8" data-aos="fade-right">
            
            <!-- Professional Summary -->
            <div class="glass p-5 rounded-4 mb-4">
                <h3 class="fw-bold text-white mb-3">ملخص مهني</h3>
                <p class="lead text-light opacity-75 text-justify" style="font-size: 1.1rem; line-height: 1.8;">
                    مهندس برمجيات ورائد أعمال تقني بخبرة تزيد عن 5 سنوات في بناء الحلول الرقمية المتكاملة. متخصص في تطوير أنظمة الويب المتقدمة ودمج تقنيات الذكاء الاصطناعي لتحسين كفاءة الأعمال. مؤسس "منصور تك"، وقد قمت بقيادة فرق تطويرية لإطلاق أكثر من 50 مشروعاً ناجحاً في قطاعات متنوعة. شغوف بالابتكار وتحويل الأفكار المعقدة إلى منتجات قابلة للاستخدام.
                </p>
            </div>

            <!-- Experience -->
            <div class="glass p-5 rounded-4 mb-4">
                <h3 class="fw-bold text-white mb-4"><i class="bi bi-briefcase text-warning me-2"></i> الخبرة العملية</h3>
                
                <div class="timeline-box position-relative border-start border-light border-opacity-10 ps-4 mb-4">
                    <span class="position-absolute top-0 start-0 translate-middle bg-warning rounded-circle p-2" style="left: -1px !important;"></span>
                    <h4 class="text-white fw-bold mb-1">Founder & CEO</h4>
                    <p class="text-primary mb-2">منصور تك | 2020 - الآن</p>
                    <ul class="text-white-50 mt-3 list-dash">
                        <li class="mb-2">تأسيس وقيادة الشركة لتصبح واحدة من أبرز مقدمي الحلول التقنية في المنطقة.</li>
                        <li class="mb-2">الإشراف على تطوير أنظمة ERP مخصصة لعملاء من كبرى الشركات.</li>
                        <li class="mb-2">بناء شراكات استراتيجية مع مزودي خدمات السحابة.</li>
                    </ul>
                </div>

                <div class="timeline-box position-relative border-start border-light border-opacity-10 ps-4 mb-4">
                    <span class="position-absolute top-0 start-0 translate-middle bg-primary rounded-circle p-2" style="left: -1px !important;"></span>
                    <h4 class="text-white fw-bold mb-1">Senior Full Stack Developer</h4>
                    <p class="text-primary mb-2">Tech Solutions Co. | 2018 - 2020</p>
                    <ul class="text-white-50 mt-3 list-dash">
                        <li class="mb-2">قيادة فريق التطوير لبناء تطبيقات ويب عالية الأداء باستخدام Laravel و Vue.js.</li>
                        <li class="mb-2">تحسين أداء قواعد البيانات وتقليل زمن الاستجابة بنسبة 40%.</li>
                    </ul>
                </div>
            </div>

            <!-- Education -->
            <div class="glass p-5 rounded-4 mb-4">
                <h3 class="fw-bold text-white mb-4"><i class="bi bi-mortarboard text-info me-2"></i> التعليم</h3>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white bg-opacity-10 rounded p-3 me-3">
                        <i class="bi bi-university fs-2 text-white"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-white mb-1">بكالوريوس هندسة برمجيات</h5>
                        <p class="text-primary mb-0">جامعة الملك فهد للبترول والمعادن | 2014 - 2018</p>
                        <small class="text-muted">معدل تراكمي: 3.75/4.00 (مع مرتبة الشرف)</small>
                    </div>
                </div>
            </div>

            <!-- Certifications -->
            <div class="glass p-5 rounded-4">
                <h3 class="fw-bold text-white mb-4"><i class="bi bi-award text-danger me-2"></i> الشهادات</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border border-light border-opacity-10 rounded p-3 d-flex align-items-center">
                            <i class="bi bi-patch-check-fill text-warning fs-3 me-3"></i>
                            <div>
                                <h6 class="text-white mb-1">AWS Certified Solutions Architect</h6>
                                <small class="text-muted">Amazon Web Services</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border border-light border-opacity-10 rounded p-3 d-flex align-items-center">
                            <i class="bi bi-patch-check-fill text-info fs-3 me-3"></i>
                            <div>
                                <h6 class="text-white mb-1">Google Professional Cloud Dev</h6>
                                <small class="text-muted">Google Cloud</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .list-dash { list-style-type: none; padding-left: 0; }
    .list-dash li::before { content: "- "; color: var(--accent-color); font-weight: bold; }
</style>

<?php require_once 'includes/footer.php'; ?>
