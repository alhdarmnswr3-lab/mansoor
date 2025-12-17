<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireLogin();

$success = '';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM subscribers WHERE id = ?");
    $stmt->execute([$id]);
    redirect('subscribers.php?msg=deleted');
}

// Handle Newsletter Sending
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_newsletter'])) {
    $subject = sanitize($_POST['subject']);
    $message = $_POST['message']; // Allow HTML or newlines
    
    if (empty($subject) || empty($message)) {
        $error = 'الرجاء كتابة العنوان والرسالة';
    } else {
        // Fetch all emails
        $stmt = $pdo->query("SELECT email FROM subscribers");
        $emails = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if ($emails) {
            $sender_email = getSetting($pdo, 'email') ?: 'info@mysite.com';
            $site_name = getSetting($pdo, 'site_name') ?: 'Mansour Tech';
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: $site_name <$sender_email>" . "\r\n";
            
            $count = 0;
            foreach ($emails as $to) {
                // In a real scenario, you might want to use a proper library like PHPMailer
                // and send in batches to avoid timeout/spam issues.
                if(mail($to, $subject, nl2br($message), $headers)) {
                    $count++;
                }
            }
            $success = "تم إرسال النشرة إلى $count مشترك بنجاح";
        } else {
            $error = 'لا يوجد مشتركين في القائمة';
        }
    }
}

$pageTitle = 'القائمة البريدية';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم الحذف بنجاح';


?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">القائمة البريدية</h1>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if (isset($error) && $error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

<!-- Newsletter Form -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-primary"><i class="bi bi-send"></i> إرسال نشرة بريدية</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">عنوان الرسالة</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">نص الرسالة</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
                <div class="form-text">يمكنك كتابة نص عادي أو HTML بسيط.</div>
            </div>
            <button type="submit" name="send_newsletter" class="btn btn-primary px-4">
                <i class="bi bi-envelope-check"></i> إرسال للجميع
            </button>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>البريد الإلكتروني</th>
                        <th>تاريخ الاشتراك</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM subscribers ORDER BY created_at DESC");
                    while ($row = $stmt->fetch()):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('تأكيد الحذف؟')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
