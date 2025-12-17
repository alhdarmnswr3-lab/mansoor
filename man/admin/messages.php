<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
requireLogin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$error = '';
$success = '';

// Handle Status Update
if (isset($_GET['mark']) && isset($_GET['id'])) {
    $status = $_GET['mark'];
    $id = $_GET['id'];
    $stmt = $pdo->prepare("UPDATE messages SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    redirect('messages.php?msg=updated');
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    redirect('messages.php?msg=deleted');
}

$pageTitle = 'الرسائل الواردة';
require_once 'includes/header.php';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') $success = 'تم حذف الرسالة';
    if ($_GET['msg'] == 'updated') $success = 'تم تحديث حالة الرسالة';
}



if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') $success = 'تم حذف الرسالة';
    if ($_GET['msg'] == 'updated') $success = 'تم تحديث حالة الرسالة';
}

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'view' ? 'عرض الرسالة' : 'الرسائل الواردة'; ?></h1>
    <?php if ($action == 'view'): ?>
        <a href="messages.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

<?php if ($action == 'list'): ?>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الموضوع</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
                while ($row = $stmt->fetch()):
                    $rowClass = $row['status'] == 'new' ? 'fw-bold' : '';
                ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><a href="mailto:<?php echo htmlspecialchars($row['email']); ?>"><?php echo htmlspecialchars($row['email']); ?></a></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                    <td>
                        <?php if($row['status'] == 'new'): ?>
                            <span class="badge bg-danger">جديد</span>
                        <?php elseif($row['status'] == 'read'): ?>
                            <span class="badge bg-secondary">مقروء</span>
                        <?php else: ?>
                            <span class="badge bg-success">تم الرد</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?action=view&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('تأكيد الحذف؟')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action == 'view' && isset($_GET['id'])): 
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $msg = $stmt->fetch();
    
    // Mark as read if new
    if ($msg['status'] == 'new') {
        $pdo->prepare("UPDATE messages SET status = 'read' WHERE id = ?")->execute([$msg['id']]);
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between">
                <strong><?php echo htmlspecialchars($msg['subject']); ?></strong>
                <span class="text-muted"><?php echo date('Y-m-d H:i', strtotime($msg['created_at'])); ?></span>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="text-muted small">من:</label>
                <div><?php echo htmlspecialchars($msg['name']); ?> &lt;<?php echo htmlspecialchars($msg['email']); ?>&gt;</div>
            </div>
            <hr>
            <div class="mb-4" style="white-space: pre-wrap;"><?php echo htmlspecialchars($msg['message']); ?></div>
            
            <div class="d-flex gap-2">
                <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="btn btn-primary"><i class="bi bi-reply"></i> رد عبر البريد</a>
                <?php if ($msg['status'] != 'replied'): ?>
                    <a href="?mark=replied&id=<?php echo $msg['id']; ?>" class="btn btn-outline-success">تمييز كـ "تم الرد"</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
