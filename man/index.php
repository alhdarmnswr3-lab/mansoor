<?php
$pageTitle = 'الرئيسية';
require_once 'includes/header.php';

// Fetch Data for Home Page
$services = $pdo->query("SELECT * FROM services ORDER BY created_at DESC LIMIT 3")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 3")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 5")->fetchAll();
$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center text-center">
    <div class="container position-relative z-index-2">
        <h1 class="display-2 fw-bold mb-4">
            المستقبل يبدأ <span class="text-gradient-animate">بسطر كود</span>
        </h1>
        
        <!-- Typewriter Effect -->
        <div class="mb-5 h3 text-warning font-monospace" style="direction: ltr;">
            <span id="code-typewriter" class="typewriter-text"></span><span class="cursor-blink">|</span>
        </div>

        <p class="lead mb-5 mx-auto glass p-3 rounded-pill d-inline-block border border-light border-opacity-10" style="max-width: 800px; backdrop-filter: blur(5px);" data-aos="fade-up" data-aos-delay="200">
            نحن لا نبني مجرد مواقع، نحن نبني <strong>منصات رقمية ذكية</strong> تقود أعمالك نحو الريادة.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="400">
            <a href="contact.php" class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">ابـدأ مشـروعك</a>
            <a href="services.php" class="btn btn-outline-primary btn-lg rounded-pill px-5">استكشف خدماتنا</a>
        </div>
    </div>
</section>

<!-- AI Revolution Section (New) -->
<section class="section-padding position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-dark opacity-50"></div>
    <div class="container position-relative z-index-2">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">جديد: الذكاء الاصطناعي 🤖</div>
                <h2 class="display-5 fw-bold mb-4">نصنع المستقبل بذكاء</h2>
                <p class="lead mb-4">
                    في منصور تك، ندمج أحدث خوارزميات الذكاء الاصطناعي (AI) والتعلم العميق (Deep Learning) في أنظمتنا لتقديم حلول تتجاوز التوقعات.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-3 fs-5"><i class="bi bi-check-circle-fill text-warning me-2"></i> شات بوت ذكي يفهم عملائك (مثل الذي تراه هنا!)</li>
                    <li class="mb-3 fs-5"><i class="bi bi-check-circle-fill text-warning me-2"></i> تحليل بيانات ضخم للتنبؤ بالسوق.</li>
                    <li class="mb-3 fs-5"><i class="bi bi-check-circle-fill text-warning me-2"></i> أتمتة المهام لزيادة الإنتاجية 300%.</li>
                </ul>
                <a href="#ai-chat" class="btn btn-outline-warning rounded-pill mt-3 px-4 hover-scale" onclick="document.getElementById('chatBtn').click()">جرب الذكاء الاصطناعي الآن</a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="glass-card p-4 text-center mb-3 hover-scale">
                            <i class="bi bi-cpu fs-1 text-info mb-3"></i>
                            <h5 class="fw-bold">Machine Learning</h5>
                        </div>
                        <div class="glass-card p-4 text-center hover-scale">
                            <i class="bi bi-chat-dots fs-1 text-warning mb-3"></i>
                            <h5 class="fw-bold">NLP & Chatbots</h5>
                        </div>
                    </div>
                    <div class="col-6 mt-5">
                        <div class="glass-card p-4 text-center mb-3 hover-scale">
                            <i class="bi bi-graph-up-arrow fs-1 text-success mb-3"></i>
                            <h5 class="fw-bold">Predictive AI</h5>
                        </div>
                        <div class="glass-card p-4 text-center hover-scale">
                            <i class="bi bi-shield-lock fs-1 text-danger mb-3"></i>
                            <h5 class="fw-bold">AI Security</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Brief -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center glass p-5">
            <div class="col-md-5 mb-4 mb-md-0 text-center" data-aos="fade-right">
                <div class="position-relative d-inline-block">
                     <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-accent rounded-circle blur-lg opacity-50" style="filter: blur(40px); z-index: 0;"></div>
                     <img src="assets/images/team/mansour.jpg" alt="Mansour Al-Haddar" class="img-fluid rounded-circle shadow-lg border border-3 border-secondary position-relative z-index-2" style="width: 300px; height: 300px; object-fit: cover;">
                </div>
            </div>
            <div class="col-md-7" data-aos="fade-left" data-aos-delay="200">
                <h4 class="text-primary fw-bold text-uppercase mb-2">من نحن</h4>
                <h2 class="mb-4 fw-bold">شغف بالتقنية.. وريادة في الابتكار</h2>
                <p class="lead">أنا <strong>منصور الهدار</strong>، وفريقي المحترف، نكرس خبراتنا لتمكين رؤيتك الرقمية. نحن لا نكتب الكود فقط، بل نبني حلولاً تصنع فارقاً حقيقياً في أعمالك.</p>
                <div class="row mt-4">
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-check fs-2 text-warning me-3"></i>
                            <div>
                                <h5 class="fw-bold mb-0">حماية وأمان</h5>
                                <small class="text-muted">أعلى معايير الأمن السيبراني</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-lightning-charge fs-2 text-warning me-3"></i>
                            <div>
                                <h5 class="fw-bold mb-0 text-white">سرعة وأداء</h5>
                                <small class="text-muted">تقنيات حديثة وسريعة</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-headset fs-2 text-warning me-3"></i>
                            <div>
                                <h5 class="fw-bold mb-0 text-white">دعم 24/7</h5>
                                <small class="text-muted">فريقنا دائماً بجانبك</small>
                            </div>
                        </div>
                    </div>
                     <div class="col-6 mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-award fs-2 text-warning me-3"></i>
                            <div>
                                <h5 class="fw-bold mb-0 text-white">جودة عالمية</h5>
                                <small class="text-muted">نلتزم بأفضل الممارسات</small>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="about.php" class="btn btn-outline-light mt-4 rounded-pill px-4">تعرف علينا أكثر</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>خدماتنا</h2>
            <p class="mt-2">نقدم مجموعة واسعة من الخدمات التقنية المتكاملة</p>
        </div>
        <div class="row">
            <?php foreach ($services as $index => $service): ?>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                <div class="glass-card p-4 text-center h-100">
                    <div class="service-icon mb-3">
                        <i class="bi <?php echo htmlspecialchars($service['icon']); ?> fs-1"></i>
                    </div>
                    <h4><?php echo htmlspecialchars($service['title']); ?></h4>
                    <p class="text-muted mt-3"><?php echo substr(htmlspecialchars($service['description']), 0, 100) . '...'; ?></p>
                    <a href="services.php" class="text-primary fw-bold text-decoration-none">المزيد <i class="bi bi-arrow-left"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="services.php" class="btn btn-outline-light px-4 rounded-pill">عرض جميع الخدمات</a>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>أحدث مشاريعنا</h2>
            <p class="mt-2">نفخر بما قدمناه لعملائنا من نجاحات</p>
        </div>
        <div class="row">
            <?php foreach ($projects as $index => $project): ?>
            <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                <div class="glass-card h-100 project-card position-relative">
                    <?php if($project['image']): ?>
                        <div class="overflow-hidden">
                            <img src="<?php echo $project['image']; ?>" class="card-img-top project-img" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        </div>
                    <?php endif; ?>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($project['title']); ?></h5>
                        <p class="text-primary small mb-3"><?php echo htmlspecialchars($project['client']); ?></p>
                        <p class="card-text text-light small"><?php echo substr(htmlspecialchars($project['description']), 0, 80) . '...'; ?></p>
                        <?php if($project['link']): ?>
                            <a href="<?php echo htmlspecialchars($project['link']); ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100 mt-3 rounded-pill">زيارة المشروع</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="projects.php" class="btn btn-outline-light px-4 rounded-pill">عرض معرض الأعمال</a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-transparent text-white text-center">
    <div class="container glass p-5">
        <div class="row">
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in">
                <h2 class="display-4 fw-bold text-warning" data-goal="50">0+</h2>
                <p class="mb-0 fs-5 text-light">مشروع ناجح</p>
            </div>
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in" data-aos-delay="100">
                <h2 class="display-4 fw-bold text-warning" data-goal="30">0+</h2>
                <p class="mb-0 fs-5 text-light">عميل سعيد</p>
            </div>
            <div class="col-md-3 mb-4 mb-md-0" data-aos="zoom-in" data-aos-delay="200">
                <h2 class="display-4 fw-bold text-warning" data-goal="5">0+</h2>
                <p class="mb-0 fs-5 text-light">سنوات خبرة</p>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <h2 class="display-4 fw-bold text-warning" data-goal="24">0</h2>
                <p class="mb-0 fs-5 text-light">دعم فني (ساعة/يوم)</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>قالوا عنا</h2>
            <p class="mt-2">آراء عملائنا وشركاء النجاح</p>
        </div>
        <div class="glass p-5 position-relative" data-aos="fade-up">
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($testimonials as $index => $item): ?>
                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                        <div class="row justify-content-center">
                            <div class="col-md-8 text-center">
                                <?php if ($item['image']): ?>
                                    <img src="<?php echo $item['image']; ?>" class="rounded-circle mb-4 object-fit-cover shadow-lg border border-3 border-warning" width="100" height="100" alt="Client">
                                <?php else: ?>
                                    <div class="rounded-circle bg-dark text-warning d-flex align-items-center justify-content-center mx-auto mb-4 shadow-lg border border-3 border-warning" style="width: 100px; height: 100px; font-size: 2rem;">
                                        <?php echo mb_substr($item['client_name'], 0, 1); ?>
                                    </div>
                                <?php endif; ?>
                                <figure>
                                    <blockquote class="blockquote">
                                        <p class="fs-5 mb-4 text-light">"<?php echo htmlspecialchars($item['feedback']); ?>"</p>
                                    </blockquote>
                                    <figcaption class="blockquote-footer mt-2 fs-6">
                                        <strong class="text-warning"><?php echo htmlspecialchars($item['client_name']); ?></strong> <br>
                                        <cite title="Source Title" class="text-light"><?php echo htmlspecialchars($item['role']); ?></cite>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if(empty($testimonials)): ?>
                        <div class="text-center text-muted">لا توجد آراء حالياً</div>
                    <?php endif; ?>
                </div>
                <?php if(count($testimonials) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-warning rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">السابق</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-warning rounded-circle p-2" aria-hidden="true"></span>
                        <span class="visually-hidden">التالي</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Latest Blog Posts -->
<section class="section-padding">
    <div class="container">
        <div class="section-title" data-aos="fade-up">
            <h2>مدونتنا التقنية</h2>
            <p class="mt-2">أحدث المقالات والأخبار في عالم التكنولوجيا</p>
        </div>
        <div class="row">
            <?php foreach ($posts as $post): ?>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="glass-card h-100 border-0 shadow-lg overflow-hidden">
                    <?php if($post['image']): ?>
                        <img src="<?php echo $post['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    <?php endif; ?>
                    <div class="card-body p-4">
                        <small class="text-primary d-block mb-2"><i class="bi bi-calendar"></i> <?php echo date('Y-m-d', strtotime($post['created_at'])); ?></small>
                        <h5 class="card-title"><a href="blog.php?id=<?php echo $post['id']; ?>" class="text-decoration-none text-white"><?php echo htmlspecialchars($post['title']); ?></a></h5>
                        <p class="card-text text-muted"><?php echo substr(strip_tags($post['content']), 0, 100) . '...'; ?></p>
                        <a href="blog.php?id=<?php echo $post['id']; ?>" class="btn btn-sm btn-link p-0 text-warning">اقرأ المزيد &larr;</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Tech Stack Marquee -->
<div class="marquee-container glass border-top border-bottom border-light border-opacity-10 my-5">
    <div class="marquee-content">
        <span class="tech-item"><i class="bi bi-code-slash text-warning"></i> PHP 8.2</span>
        <span class="tech-item"><i class="bi bi-database text-info"></i> MySQL</span>
        <span class="tech-item"><i class="bi bi-filetype-js text-warning"></i> JavaScript</span>
        <span class="tech-item"><i class="bi bi-bootstrap text-primary"></i> Bootstrap 5</span>
        <span class="tech-item"><i class="bi bi-wordpress text-white"></i> WordPress</span>
        <span class="tech-item"><i class="bi bi-cart text-success"></i> Laravel</span>
        <span class="tech-item"><i class="bi bi-android2 text-success"></i> Android Dev</span>
        <span class="tech-item"><i class="bi bi-apple text-white"></i> iOS Apps</span>
        <span class="tech-item"><i class="bi bi-hdd-network text-info"></i> Cloud Hosting</span>
        <!-- Repeating for continuous feeling -->
        <span class="tech-item"><i class="bi bi-code-slash text-warning"></i> PHP 8.2</span>
        <span class="tech-item"><i class="bi bi-database text-info"></i> MySQL</span>
        <span class="tech-item"><i class="bi bi-filetype-js text-warning"></i> JavaScript</span>
        <span class="tech-item"><i class="bi bi-bootstrap text-primary"></i> Bootstrap 5</span>
    </div>
</div>

<!-- Call to Action (CTA) -->
<section class="cta-section py-5 text-center position-relative my-5">
    <div class="cta-glow top-0 start-0"></div>
    <div class="cta-glow bottom-0 end-0 bg-primary"></div>
    <div class="container position-relative z-index-2">
        <div class="glass p-5 border-2 border-warning shadow-lg" data-aos="zoom-in">
            <h2 class="display-4 fw-bold mb-3">هل أنت مستعد لبدء مشروعك القادم؟</h2>
            <p class="lead text-light mb-4">دعنا نساعدك في تحويل فكرتك إلى واقع بمستوى عالمي من الجودة والاحترافية.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="contact.php" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold text-dark hover-scale">تواصل معنا الآن</a>
                <a href="projects.php" class="btn btn-outline-light btn-lg rounded-pill px-5">شاهد أعمالنا</a>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-transparent text-white text-center">
    <div class="container glass p-5" data-aos="zoom-in-up">
        <h3 class="mb-3 fw-bold">اشترك في قائمتنا البريدية</h3>
        <p class="mb-4 text-muted">احصل على أحدث الأخبار والعروض الحصرية</p>
        <form class="row justify-content-center g-2" action="index.php" method="POST">
            <div class="col-md-4">
                <input type="email" class="form-control bg-transparent text-white border-light placeholder-light" name="subscribe_email" placeholder="البريد الإلكتروني" required style="color: white;">
            </div>
            <div class="col-auto">
                <button type="submit" name="manage_newsletter" class="btn btn-warning px-4 text-dark fw-bold">اشترك الآن</button>
            </div>
        </form>
        <?php
        if (isset($_POST['manage_newsletter'])) {
            $email = sanitize($_POST['subscribe_email']);
            try {
                $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
                $stmt->execute([$email]);
                echo '<div class="alert alert-success mt-3 d-inline-block">تم الاشتراك بنجاح!</div>';
            } catch (Exception $e) {
                // Ignore duplicates silently or show message
                echo '<div class="alert alert-info mt-3 d-inline-block">أنت مشترك بالفعل أو حدث خطأ.</div>';
            }
        }
        ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

