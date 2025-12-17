<?php
require_once 'includes/functions.php';

// Prepare Categories (Simulated or DB)
$categories = [
    ['name' => 'Web Development', 'count' => 12],
    ['name' => 'Artificial Intelligence', 'count' => 5],
    ['name' => 'Cloud Computing', 'count' => 8],
    ['name' => 'Cyber Security', 'count' => 3],
];

if (isset($_GET['id'])) {
    // ---------------- SINGLE POST VIEW ----------------
    $id = $_GET['id'];
    require_once 'config/db.php';
    $stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts LEFT JOIN users ON posts.author_id = users.id WHERE posts.id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();

    if (!$post) {
        header("Location: blog.php");
        exit;
    }

    $pageTitle = $post['title'];
    require_once 'includes/header.php';
    ?>
    
    <!-- Blog Post Header -->
    <div class="position-relative py-5">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-dark opacity-75 z-index-1"></div>
        <?php if($post['image']): ?>
            <div class="position-absolute top-0 start-0 w-100 h-100 z-index-0" style="background: url('<?php echo $post['image']; ?>') no-repeat center center/cover; filter: blur(10px);"></div>
        <?php endif; ?>
        
        <div class="container position-relative z-index-2 text-center py-5">
            <span class="badge bg-primary rounded-pill mb-3">Technology</span>
            <h1 class="display-4 fw-bold text-white mb-4"><?php echo htmlspecialchars($post['title']); ?></h1>
            <div class="d-inline-flex align-items-center text-white-50 gap-4">
                <span><i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($post['username'] ?? 'Mansour Al-Haddar'); ?></span>
                <span><i class="bi bi-calendar-event me-1"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                <span><i class="bi bi-eye me-1"></i> 1.2k Views</span>
            </div>
        </div>
    </div>

    <div class="container section-padding">
        <div class="row g-5">
            <!-- Main Content -->
            <div class="col-lg-8">
                <article class="glass p-5 rounded-4 border-0 shadow-sm">
                    <?php if($post['image']): ?>
                        <img src="<?php echo $post['image']; ?>" class="img-fluid rounded-4 mb-5 w-100 object-fit-cover shadow-lg" style="max-height: 400px;" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    <?php endif; ?>
                    
                    <div class="blog-content fs-5 lh-lg text-light opacity-90 text-justify">
                        <?php echo nl2br($post['content']); ?>
                    </div>

                    <!-- Tags -->
                    <div class="mt-5 pt-4 border-top border-light border-opacity-10">
                        <span class="text-muted me-2"><i class="bi bi-tags-fill"></i> Tags:</span>
                        <a href="#" class="badge bg-secondary text-decoration-none me-1">Coding</a>
                        <a href="#" class="badge bg-secondary text-decoration-none me-1">Tech</a>
                        <a href="#" class="badge bg-secondary text-decoration-none me-1">Future</a>
                    </div>
                </article>

                <!-- Author Card -->
                <div class="glass p-4 rounded-4 mt-4 d-flex align-items-center gap-4">
                    <img src="assets/images/team/mansour.jpg" class="rounded-circle border border-2 border-primary" width="80" height="80" alt="Mansour">
                    <div>
                        <h5 class="fw-bold text-white mb-1">بقلم: منصور الهدار</h5>
                        <p class="text-white-50 mb-0 small">مهندس برمجيات وخبير في الذكاء الاصطناعي. أكتب لأشارك الشغف والمعرفة.</p>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="d-flex justify-content-between mt-5">
                    <a href="blog.php" class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-arrow-right"></i> كل المقالات</a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 100px;">
                    <!-- Search Widget -->
                    <div class="glass p-4 rounded-4 mb-4">
                        <h5 class="fw-bold text-white mb-3">بحث</h5>
                        <form action="blog.php" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control bg-transparent text-white border-secondary" placeholder="عن ماذا تبحث؟">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </form>
                    </div>

                    <!-- Categories Widget -->
                    <div class="glass p-4 rounded-4 mb-4">
                        <h5 class="fw-bold text-white mb-3">التصنيفات</h5>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($categories as $cat): ?>
                            <li class="mb-2">
                                <a href="#" class="d-flex justify-content-between text-decoration-none text-white-50 hover-accent">
                                    <span><?php echo $cat['name']; ?></span>
                                    <span class="badge bg-dark rounded-pill"><?php echo $cat['count']; ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Newsletter Widget -->
                    <div class="glass p-4 rounded-4 text-center border-warning border-1 border">
                        <i class="bi bi-envelope-paper fs-1 text-warning mb-3"></i>
                        <h5 class="fw-bold text-white">النشرة البريدية</h5>
                        <p class="text-white-50 small mb-3">اشترك لتحصل على أحدث المقالات أسبوعياً</p>
                        <input type="email" class="form-control bg-transparent text-white border-secondary mb-2 text-center" placeholder="بريدك الإلكتروني">
                        <button class="btn btn-warning w-100 text-dark fw-bold rounded-pill">اشترك</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
} else {
    // ---------------- LIST VIEW ----------------
    $pageTitle = 'المدونة التقنية';
    require_once 'includes/header.php';
    $posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll();
    
    // Extract Featured Post (First one)
    $featured = !empty($posts) ? $posts[0] : null;
    $grid_posts = array_slice($posts, 1);
    ?>

    <!-- Blog Hero -->
    <div class="container section-padding pb-0">
        <div class="text-center mb-5" data-aos="fade-up">
            <h1 class="display-4 fw-bold">أفكار ورؤى <span class="text-gradient">تقنية</span></h1>
            <p class="lead text-light opacity-75">وجهتك الأولى لكل جديد في عالم البرمجة والذكاء الاصطناعي</p>
        </div>

        <?php if($featured): ?>
        <!-- Featured Post -->
        <div class="glass rounded-4 overflow-hidden mb-5 position-relative group" data-aos="zoom-in">
            <div class="row g-0">
                <div class="col-lg-7 position-relative overflow-hidden" style="min-height: 400px;">
                    <?php if($featured['image']): ?>
                        <img src="<?php echo $featured['image']; ?>" class="w-100 h-100 object-fit-cover transition-transform duration-500 group-hover-scale" alt="Featured">
                    <?php endif; ?>
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 bg-gradient-dark d-lg-none">
                        <!-- Mobile Title Overlay -->
                    </div>
                </div>
                <div class="col-lg-5 p-5 d-flex flex-column justify-content-center">
                    <span class="badge bg-warning text-dark align-self-start mb-3 rounded-pill px-3">مقال مميز ✨</span>
                    <small class="text-white-50 mb-2"><i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($featured['created_at'])); ?></small>
                    <h2 class="fw-bold mb-3"><a href="?id=<?php echo $featured['id']; ?>" class="text-white text-decoration-none hover-accent transition"><?php echo htmlspecialchars($featured['title']); ?></a></h2>
                    <p class="text-white-50 mb-4"><?php echo mb_substr(strip_tags($featured['content']), 0, 150) . '...'; ?></p>
                    <a href="?id=<?php echo $featured['id']; ?>" class="btn btn-outline-light rounded-pill px-4 align-self-start">اقرأ المقال كاملاً</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Blog Grid & Sidebar -->
    <div class="container section-padding">
        <div class="row g-5">
            <!-- Posts Grid -->
            <div class="col-lg-8">
                <h3 class="fw-bold text-white mb-4 border-bottom border-light border-opacity-10 pb-3">أحدث المقالات</h3>
                
                <div class="row g-4">
                    <?php if(empty($grid_posts) && !$featured): ?>
                        <div class="col-12 text-center py-5 text-muted">لا توجد مقالات منشورة بعد.</div>
                    <?php endif; ?>

                    <?php foreach ($grid_posts as $index => $post): ?>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="<?php echo ($index % 2) * 100; ?>">
                        <div class="glass-card h-100 border-0 hover-scale overflow-hidden rounded-4 d-flex flex-column">
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                <?php if($post['image']): ?>
                                    <img src="<?php echo $post['image']; ?>" class="w-100 h-100 object-fit-cover transition" alt="Post">
                                <?php else: ?>
                                    <div class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center"><i class="bi bi-file-text fs-1 text-secondary"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between small text-white-50 mb-2">
                                    <span><i class="bi bi-folder text-warning"></i> تقنية</span>
                                    <span><?php echo date('M d', strtotime($post['created_at'])); ?></span>
                                </div>
                                <h5 class="card-title fw-bold mb-3"><a href="?id=<?php echo $post['id']; ?>" class="text-white text-decoration-none stretched-link"><?php echo htmlspecialchars($post['title']); ?></a></h5>
                                <p class="card-text text-white-50 small flex-grow-1"><?php echo mb_substr(strip_tags($post['content']), 0, 80) . '...'; ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination (Static for now) -->
                <nav class="mt-5 d-flex justify-content-center">
                    <ul class="pagination pagination-md glass rounded-pill overflow-hidden">
                        <li class="page-item disabled"><a class="page-link bg-transparent text-white border-0" href="#">&laquo;</a></li>
                        <li class="page-item active"><a class="page-link bg-warning text-dark border-0" href="#">1</a></li>
                        <li class="page-item"><a class="page-link bg-transparent text-white border-0" href="#">2</a></li>
                        <li class="page-item"><a class="page-link bg-transparent text-white border-0" href="#">3</a></li>
                        <li class="page-item"><a class="page-link bg-transparent text-white border-0" href="#">&raquo;</a></li>
                    </ul>
                </nav>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="position-sticky" style="top: 100px;">
                    <!-- Search -->
                    <div class="glass p-4 rounded-4 mb-4">
                        <h5 class="fw-bold text-white mb-3">بحث</h5>
                        <form action="blog.php" method="GET">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-secondary text-white"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" placeholder="ابحث في المدونة...">
                            </div>
                        </form>
                    </div>

                    <!-- Categories -->
                    <div class="glass p-4 rounded-4 mb-4">
                        <h5 class="fw-bold text-white mb-3">التصنيفات</h5>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($categories as $cat): ?>
                            <li class="mb-2">
                                <a href="#" class="d-flex justify-content-between align-items-center text-decoration-none text-white-50 p-2 rounded hover-bg-white-10 transition">
                                    <span><i class="bi bi-hash text-warning me-1"></i> <?php echo $cat['name']; ?></span>
                                    <span class="badge bg-dark rounded-pill"><?php echo $cat['count']; ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Social Follow -->
                    <div class="glass p-4 rounded-4 text-center">
                        <h5 class="fw-bold text-white mb-3">تابعنا</h5>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="#" class="btn btn-outline-light rounded-circle"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle"><i class="bi bi-linkedin"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="btn btn-outline-light rounded-circle"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .group-hover-scale:hover { transform: scale(1.05); }
        .hover-bg-white-10:hover { background: rgba(255,255,255,0.1); color: white !important; }
        .text-justify { text-align: justify; }
    </style>

    <?php
}
require_once 'includes/footer.php';
?>
