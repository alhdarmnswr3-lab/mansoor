<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Fetch Settings
$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$site_settings = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo htmlspecialchars($site_settings['site_name']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($site_settings['site_description']); ?>">
    
    <!-- Fonts: Cairo for Arabic -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <!-- Bootstrap RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Three.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<?php
// Determine current page for styling
$currentPage = basename($_SERVER['PHP_SELF'], ".php");
$pageClass = 'page-' . ($currentPage == 'index' ? 'home' : $currentPage);

// Map page to theme color (must match CSS)
$themeColors = [
    'home' => '#64ffda',
    'services' => '#00ff88',
    'projects' => '#d500f9',
    'contact' => '#ffd700',
    'about' => '#00b0ff'
];
$currentThemeColor = isset($themeColors[$currentPage]) ? $themeColors[$currentPage] : (isset($themeColors['home']) ? $themeColors['home'] : '#64ffda');
if($currentPage == 'index') $currentThemeColor = $themeColors['home'];
?>
<body class="overflow-x-hidden <?php echo $pageClass; ?>">
    <script>
        const PAGE_THEME_COLOR = "<?php echo $currentThemeColor; ?>";
    </script>
    
    <!-- Preloader -->
    <div id="preloader" class="position-fixed top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="z-index: 99999; transition: opacity 0.8s ease; background: linear-gradient(135deg, #f8f9fa 0%, #e2e8f0 100%);">
        <!-- Phase 1: Logo & Robot -->
        <div id="loader-content-1" class="text-center fade-content">
            <h1 class="fw-bold mb-4 display-4" style="letter-spacing: 2px; color: #1e293b;">
                <span style="color: #0284c7;">MANSOUR</span> AL-HADDAR
            </h1>
            <div class="robot-loader d-inline-block position-relative mb-4">
                <i class="bi bi-robot fs-1" style="font-size: 8rem !important; color: #0284c7; filter: drop-shadow(0 0 30px rgba(2, 132, 199, 0.3));"></i>
                <div class="loader-ring"></div>
            </div>
            <p class="lead opacity-75 mt-3" style="color: #64748b;">جاري تجهيز النظام الذكي...</p>
        </div>
        <h4 class="mt-4 fw-bold" style="color: #0284c7; font-family: 'Cairo', sans-serif;">جارِ التحميل...</h4>
    </div>

    <!-- 3D Background Canvas -->
    <div id="canvas-container"></div>



<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <?php if (!empty($site_settings['logo'])): ?>
                <img src="<?php echo $site_settings['logo']; ?>" alt="Logo">
            <?php else: ?>
                <?php echo htmlspecialchars($site_settings['site_name']); ?>
            <?php endif; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about.php">من نحن</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cv.php' ? 'active' : ''; ?>" href="cv.php">السيرة الذاتية</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>" href="services.php">خدماتنا</a></li>
                <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" href="projects.php">مشاريعنا</a></li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'blog' ? 'active' : ''; ?>" href="blog.php">المدونة</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($pageTitle == 'الاستضافة والدومينات') ? 'active' : ''; ?>" href="hosting.php">الاستضافة</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($pageTitle == 'العرض ثلاثي الأبعاد') ? 'active' : ''; ?>" href="infographic.php">الإنفوجرافيك</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'contact' ? 'active' : ''; ?>" href="contact.php">اتصل بنا</a>
                </li>
            </ul>
            <div class="d-flex">
                <a href="contact.php" class="btn btn-primary rounded-pill">اطلب عرض سعر</a>
            </div>
        </div>
    </div>
</nav>
