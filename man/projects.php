<?php
$pageTitle = 'أعمالنا ومشاريعنا';
require_once 'includes/header.php';

// Fetch projects
$projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();

// Simulate categories for demo purposes (unless added to DB later)
$categories = ['Web Development', 'Mobile App', 'UI/UX Design', 'AI Solution'];
?>

<!-- Projects Hero -->
<section class="position-relative py-5 overflow-hidden text-center">
    <!-- Abstract BG Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-dark opacity-75"></div>
    <div class="position-absolute top-50 start-0 translate-middle-y opacity-25">
        <i class="bi bi-grid-3x3-gap-fill text-primary" style="font-size: 15rem; transform: rotate(45deg);"></i>
    </div>

    <div class="container position-relative z-index-2 py-5">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-bold">PORTFOLIO</span>
        <h1 class="display-3 fw-bold mb-3" data-aos="fade-up">إنجازات نفخر بها</h1>
        <p class="lead text-light opacity-75 mx-auto" style="max-width: 700px;" data-aos="fade-up" data-aos-delay="100">
            تصفح معرض أعمالنا الرقمية. كل مشروع هنا هو قصة نجاح كتبناها سطراً بسطر مع عملائنا.
        </p>
    </div>
</section>

<!-- Filter Tabs (JS Logic Added Inline for Simplicity) -->
<section class="section-padding pb-0">
    <div class="container text-center" data-aos="fade-up">
        <div class="d-inline-flex gap-2 glass p-2 rounded-pill mb-5 overflow-x-auto" style="max-width: 100%; white-space: nowrap;">
            <button class="btn btn-warning rounded-pill px-4 fw-bold filter-btn active" data-filter="all">الكل</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="web">مواقع ويب</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="app">تطبيقات</button>
            <button class="btn btn-outline-light rounded-pill px-4 filter-btn" data-filter="ai">ذكاء اصطناعي</button>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="section-padding pt-0">
    <div class="container">
        <div class="row g-4" id="projects-grid">
            <?php foreach ($projects as $index => $project): 
                // Assign logic generic category for demo filtering
                $cat_class = 'web'; // Default
                if($index % 3 == 1) $cat_class = 'app';
                if($index % 3 == 2) $cat_class = 'ai';
            ?>
            <div class="col-lg-4 col-md-6 project-item <?php echo $cat_class; ?>" data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                <div class="glass-card h-100 overflow-hidden position-relative group hover-scale-lg">
                    <!-- Image -->
                    <div class="position-relative overflow-hidden" style="height: 250px;">
                        <?php if($project['image']): ?>
                            <img src="<?php echo $project['image']; ?>" class="w-100 h-100 object-fit-cover transition-transform duration-500" alt="<?php echo htmlspecialchars($project['title']); ?>">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Overlay -->
                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-75 d-flex flex-column align-items-center justify-content-center opacity-0 hover-opacity transition-opacity duration-300 backdrop-blur-sm">
                            <a href="<?php echo htmlspecialchars($project['link'] ?? '#'); ?>" target="_blank" class="btn btn-warning rounded-pill fw-bold px-4 mb-3 transform-y-20 group-hover-transform-y-0 transition-transform duration-300">
                                <i class="bi bi-eye me-2"></i> معاينة
                            </a>
                            <span class="text-white small"><?php echo htmlspecialchars($project['client']); ?></span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold text-white mb-0"><?php echo htmlspecialchars($project['title']); ?></h5>
                            <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1 small">
                                <?php echo ($cat_class == 'ai') ? 'AI Tech' : (($cat_class == 'app') ? 'Mobile App' : 'Website'); ?>
                            </span>
                        </div>
                        <p class="text-white-50 small mb-3 line-clamp-2"><?php echo htmlspecialchars($project['description']); ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top border-light border-opacity-10">
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> <?php echo date('M Y', strtotime($project['created_at'])); ?></small>
                            <a href="#" class="text-accent text-decoration-none small fw-bold">التفاصيل <i class="bi bi-arrow-left"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if(empty($projects)): ?>
            <div class="text-center py-5">
                <p class="text-muted fs-4">لا توجد مشاريع مضافة حالياً.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Success Stats -->
<section class="py-5 bg-gradient-dark">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <h2 class="display-4 fw-bold text-warning">100%</h2>
                <p class="text-white-50">رضا العملاء</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <h2 class="display-4 fw-bold text-warning">50+</h2>
                <p class="text-white-50">مشروع منجز</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <h2 class="display-4 fw-bold text-warning">1M+</h2>
                <p class="text-white-50">سطر كود</p>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <h2 class="display-4 fw-bold text-warning">24h</h2>
                <p class="text-white-50">متوسط زمن الرد</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding text-center">
    <div class="container glass p-5 border-warning border-2 rounded-4" data-aos="zoom-in">
        <h2 class="fw-bold mb-4">مشروعك القادم يبدأ هنا</h2>
        <p class="lead text-white-50 mb-4">هل أنت جاهز لتكون قصة نجاحنا التالية؟</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="contact.php" class="btn btn-warning btn-lg rounded-pill px-5 text-dark fw-bold">ابدأ الآن</a>
            <a href="services.php" class="btn btn-outline-light btn-lg rounded-pill px-5">خدماتنا</a>
        </div>
    </div>
</section>

<style>
/* Utilities for Project Cards */
.hover-opacity:hover { opacity: 1 !important; }
.backdrop-blur-sm { backdrop-filter: blur(4px); }
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.hover-scale-lg:hover { transform: translateY(-10px); }

/* Animation Utils */
.transition-transform { transition: transform 0.5s ease; }
.transition-opacity { transition: opacity 0.3s ease; }
.group:hover .group-hover-transform-y-0 { transform: translateY(0); }
.transform-y-20 { transform: translateY(20px); }
.group:hover .card-img-top { transform: scale(1.1); }
</style>

<script>
// Simple Filter Logic
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('.filter-btn');
    const items = document.querySelectorAll('.project-item');

    filters.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class
            filters.forEach(b => {
                b.classList.remove('btn-warning', 'fw-bold', 'active');
                b.classList.add('btn-outline-light');
            });
            // Add active class
            btn.classList.remove('btn-outline-light');
            btn.classList.add('btn-warning', 'fw-bold', 'active');

            const filter = btn.getAttribute('data-filter');

            items.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
