<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireLogin();

$success = '';
$error = '';

function uploadLogo($file) {
    if ($file['error'] !== 0) return false;
    $target_dir = "../assets/images/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $name = "logo." . $ext;
    if (move_uploaded_file($file["tmp_name"], $target_dir . $name)) return "assets/images/" . $name;
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_name = sanitize($_POST['site_name']);
    $site_description = sanitize($_POST['site_description']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $facebook = sanitize($_POST['facebook']);
    $twitter = sanitize($_POST['twitter']);
    $linkedin = sanitize($_POST['linkedin']);
    $instagram = sanitize($_POST['instagram']);
    $whatsapp = sanitize($_POST['whatsapp']);
    
    // New Fields (sanitize sparingly for scripts)
    $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
    $seo_keywords = sanitize($_POST['seo_keywords']);
    $header_scripts = $_POST['header_scripts'];
    $footer_scripts = $_POST['footer_scripts'];
    
    $logoPath = $_POST['current_logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        $logoPath = uploadLogo($_FILES['logo']);
    }

    $stmt = $pdo->prepare("UPDATE settings SET 
        site_name = ?, site_description = ?, email = ?, phone = ?, address = ?, 
        facebook = ?, twitter = ?, linkedin = ?, instagram = ?, whatsapp = ?, logo = ?,
        maintenance_mode = ?, seo_keywords = ?, header_scripts = ?, footer_scripts = ?
        WHERE id = 1");
    
    if ($stmt->execute([
        $site_name, $site_description, $email, $phone, $address, 
        $facebook, $twitter, $linkedin, $instagram, $whatsapp, $logoPath,
        $maintenance_mode, $seo_keywords, $header_scripts, $footer_scripts
    ])) {
        $success = 'تم تحديث الإعدادات بنجاح';
    } else {
        $error = 'حدث خطأ أثناء التحديث';
    }

}

$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$settings = $stmt->fetch();
if (!$settings) {
    // Insert default if empty (should be handled by schema, but safety check)
    $pdo->exec("INSERT INTO settings (id, site_name) VALUES (1, 'Mansour Tech')");
    $settings = ['site_name' => 'Mansour Tech', 'logo' => ''];
    // Re-fetch to get full structure keys
    $settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch();
}

$pageTitle = 'إعدادات الموقع';
require_once 'includes/header.php';


?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">إعدادات الموقع</h1>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-bottom-0 pb-0">
        <ul class="nav nav-tabs card-header-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#general" role="tab">عام</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#contact" role="tab">التواصل</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#social" role="tab">السوشيال ميديا</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#management" role="tab">إدارة الموقع</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="current_logo" value="<?php echo htmlspecialchars($settings['logo'] ?? ''); ?>">

            <div class="tab-content pt-3">
                <!-- General Tab -->
                <div class="tab-pane fade show active" id="general" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اسم الموقع</label>
                            <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الشعار (Logo)</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <?php if (!empty($settings['logo'])): ?>
                                <div class="mt-2 text-center bg-light p-2 rounded border">
                                    <img src="../<?php echo $settings['logo']; ?>" height="60" alt="Logo">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">وصف الموقع (Meta Description)</label>
                        <textarea name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                    </div>
                </div>

                <!-- Contact Tab -->
                <div class="tab-pane fade" id="contact" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Social Tab -->
                <div class="tab-pane fade" id="social" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-facebook text-primary"></i></span>
                                <input type="url" name="facebook" class="form-control" placeholder="رابط الفيسبوك" value="<?php echo htmlspecialchars($settings['facebook'] ?? ''); ?>">
                            </div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-twitter text-info"></i></span>
                                <input type="url" name="twitter" class="form-control" placeholder="رابط تويتر" value="<?php echo htmlspecialchars($settings['twitter'] ?? ''); ?>">
                            </div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-linkedin text-primary"></i></span>
                                <input type="url" name="linkedin" class="form-control" placeholder="رابط لينكد إن" value="<?php echo htmlspecialchars($settings['linkedin'] ?? ''); ?>">
                            </div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-instagram text-danger"></i></span>
                                <input type="url" name="instagram" class="form-control" placeholder="رابط انستجرام" value="<?php echo htmlspecialchars($settings['instagram'] ?? ''); ?>">
                            </div>
                        </div>
                         <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-whatsapp text-success"></i></span>
                                <input type="text" name="whatsapp" class="form-control" placeholder="رقم الواتساب" value="<?php echo htmlspecialchars($settings['whatsapp'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Management Tab -->
                <div class="tab-pane fade" id="management" role="tabpanel">
                    <div class="mb-4 form-check form-switch p-3 bg-light rounded border">
                        <label class="form-check-label fw-bold me-5" for="maintenance_mode">وضع الصيانة</label>
                        <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" <?php echo isset($settings['maintenance_mode']) && $settings['maintenance_mode'] ? 'checked' : ''; ?>>
                        <small class="d-block text-muted mt-1">تفعيل هذا الخيار سيجعل الموقع غير متاح للزوار.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الكلمات المفتاحية (SEO Keywords)</label>
                        <input type="text" name="seo_keywords" class="form-control" placeholder="محاماة, استشارات, تقنية..." value="<?php echo htmlspecialchars($settings['seo_keywords'] ?? ''); ?>">
                        <div class="form-text">افصل بين الكلمات بفاصلة.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">أكواد الهيدر (Header Scripts)</label>
                            <textarea name="header_scripts" class="form-control font-monospace" rows="5" placeholder="<script>...</script>"><?php echo htmlspecialchars($settings['header_scripts'] ?? ''); ?></textarea>
                            <div class="form-text">مثل Google Analytics</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">أكواد الفوتر (Footer Scripts)</label>
                            <textarea name="footer_scripts" class="form-control font-monospace" rows="5" placeholder="<script>...</script>"><?php echo htmlspecialchars($settings['footer_scripts'] ?? ''); ?></textarea>
                            <div class="form-text">مثل أكواد الشات</div>
                        </div>
                    </div>
                </div>

            </div>

            <hr class="my-4">
            <button type="submit" class="btn btn-primary px-5"><i class="bi bi-save"></i> حفظ الإعدادات</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php require_once 'includes/footer.php'; ?>
