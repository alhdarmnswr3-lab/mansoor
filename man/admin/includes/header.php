<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireLogin();

$pageTitle = isset($pageTitle) ? $pageTitle : 'لوحة التحكم';

// Fetch Notifications Logic
$unread_msg_count = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn();
$latest_notifications = $pdo->query("SELECT * FROM messages WHERE status = 'new' ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - منصور الهدار لتقنية المعلومات</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<!-- Preloader -->
<div id="preloader">
    <h5 class="text-muted" style="font-family: 'Cairo', sans-serif;">جاري تجهيز النظام...</h5>
</div>

<div class="overlay" id="overlay"></div>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0 fw-bold text-white">منصور تك</h4>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> الرئيسية
            </a>
        </li>
        <li class="nav-item">
            <a href="services.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i> الخدمات
            </a>
        </li>
        <li class="nav-item">
            <a href="projects.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>">
                <i class="bi bi-briefcase"></i> المشاريع
            </a>
        </li>
        <li class="nav-item">
            <a href="blog.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>">
                <i class="bi bi-journal-text"></i> المدونة
            </a>
        </li>
        <li class="nav-item">
            <a href="testimonials.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'testimonials.php' ? 'active' : ''; ?>">
                <i class="bi bi-chat-quote"></i> آراء العملاء
            </a>
        </li>
        <li class="nav-item">
            <a href="subscribers.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'subscribers.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope"></i> القائمة البريدية
            </a>
        </li>
         <li class="nav-item">
            <a href="team.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'team.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> فريق العمل
            </a>
        </li>
        <li class="nav-item">
            <a href="messages.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
                <i class="bi bi-envelope-paper"></i> الرسائل
            </a>
        </li>
        <li class="nav-item">
            <a href="users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                <i class="bi bi-person-badge"></i> المستخدمين
            </a>
        </li>
        <li class="nav-item">
            <a href="settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <i class="bi bi-sliders"></i> الإعدادات
            </a>
        </li>
    </ul>
</nav>

<!-- Main Content -->
<div id="content">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <button class="btn btn-outline-secondary d-md-none" id="sidebarCollapse">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-center">
                    <!-- Theme Toggle -->
                    <li class="nav-item mx-2">
                        <button class="btn btn-link nav-link p-0" id="themeToggle" title="تبديل المظهر">
                            <i class="bi bi-moon-stars fs-5"></i>
                        </button>
                    </li>
                    
                    <!-- Notifications Dropdown -->
                    <li class="nav-item dropdown mx-3">
                        <a class="nav-link dropdown-toggle position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            <?php if ($unread_msg_count > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo $unread_msg_count; ?>
                                    <span class="visually-hidden">unread messages</span>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" aria-labelledby="notificationDropdown" style="min-width: 300px;">
                            <li><h6 class="dropdown-header fw-bold border-bottom py-2">الإشعارات</h6></li>
                            <?php foreach ($latest_notifications as $notif): ?>
                                <li>
                                    <a class="dropdown-item d-flex align-items-start py-2" href="messages.php">
                                        <div class="ms-2 text-primary"><i class="bi bi-envelope-fill"></i></div>
                                        <div>
                                            <p class="mb-0 fw-bold text-dark small"><?php echo htmlspecialchars($notif['subject']); ?></p>
                                            <small class="text-muted"><?php echo htmlspecialchars($notif['name']); ?></small>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <?php if ($unread_msg_count == 0): ?>
                                <li><p class="dropdown-item text-muted text-center small mb-0 py-3">لا توجد إشعارات جديدة</p></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-center text-primary border-top small fw-bold py-2" href="messages.php">عرض كل الرسائل</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['username']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="logout.php">تسجيل الخروج</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid main-container">


