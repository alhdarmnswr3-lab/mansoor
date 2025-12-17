<?php
$pageTitle = 'اتصل بنا';
require_once 'includes/header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'الرجاء ملء جميع الحقول المطلوبة';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success = 'تم إرسال رسالتك بنجاح. سنقوم بالرد عليك في أقرب وقت.';
        } else {
            $error = 'حدث خطأ أثناء الإرسال. يرجى المحاولة لاحقاً.';
        }
    }
}
?>

<div class="position-relative text-center py-5 mb-5">
    <div class="position-absolute top-0 start-0 w-100 h-100 glass z-index-1"></div>
    <div class="container position-relative z-index-2">
        <h1 class="fw-bold mb-3" data-aos="zoom-in">اتصل بنا</h1>
        <p class="lead text-light" data-aos="fade-up" data-aos-delay="100">نحن هنا للإجابة على استفساراتك ومساعدتك</p>
    </div>
</div>

<div class="container section-padding">
    <div class="row">
        <!-- Contact Info -->
        <div class="col-md-5 mb-5 mb-md-0" data-aos="fade-right">
            <h3 class="fw-bold mb-4">معلومات التواصل</h3>
            <p class="text-muted mb-4 lead">لا تتردد في زيارتنا أو الاتصال بنا عبر القنوات التالية:</p>
            
            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt-fill fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h5 class="fw-bold">العنوان</h5>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($site_settings['address']); ?></p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 50px; height: 50px;">
                        <i class="bi bi-envelope-fill fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h5 class="fw-bold">البريد الإلكتروني</h5>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($site_settings['email']); ?></p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="flex-shrink-0">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-lg" style="width: 50px; height: 50px;">
                        <i class="bi bi-telephone-fill fs-4"></i>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h5 class="fw-bold">رقم الهاتف</h5>
                    <p class="text-muted mb-0"><?php echo htmlspecialchars($site_settings['phone']); ?></p>
                </div>
            </div>

            <div class="mt-5">
                <h5 class="fw-bold mb-3">تابعنا على:</h5>
                <div class="social-icons">
                    <?php if(!empty($site_settings['facebook'])): ?><a href="<?php echo htmlspecialchars($site_settings['facebook']); ?>" class="glass-icon"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['twitter'])): ?><a href="<?php echo htmlspecialchars($site_settings['twitter']); ?>" class="glass-icon"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['linkedin'])): ?><a href="<?php echo htmlspecialchars($site_settings['linkedin']); ?>" class="glass-icon"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['instagram'])): ?><a href="<?php echo htmlspecialchars($site_settings['instagram']); ?>" class="glass-icon"><i class="bi bi-instagram"></i></a><?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-md-7" data-aos="fade-left" data-aos-delay="200">
            <div class="glass p-5">
                <h3 class="fw-bold mb-4">أرسل لنا رسالة</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div><?php echo $success; ?></div>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-light">الاسم الكامل</label>
                            <input type="text" name="name" class="form-control bg-transparent text-white border-secondary form-control-lg focus-glass" required placeholder="الاسم هنا..">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-light">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control bg-transparent text-white border-secondary form-control-lg focus-glass" required placeholder="EX: name@domain.com">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">الموضوع</label>
                        <input type="text" name="subject" class="form-control bg-transparent text-white border-secondary form-control-lg focus-glass" value="<?php echo isset($_GET['service']) ? 'طلب خدمة: ' . htmlspecialchars($_GET['service']) : ''; ?>" placeholder="عنوان الرسالة">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-light">الرسالة</label>
                        <textarea name="message" class="form-control bg-transparent text-white border-secondary form-control-lg focus-glass" rows="5" required placeholder="اكتب استفسارك هنا بالتفصيل..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-gradient btn-lg w-100 rounded-pill mt-2 fw-bold shadow-lg">إرسال الرسالة</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
