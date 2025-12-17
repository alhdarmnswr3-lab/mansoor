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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $role = 'admin'; // For now only admins
    
    if (empty($username) || empty($email)) {
        $error = 'البيانات مطلوبة';
    } else {
        if ($action == 'add') {
            $password = $_POST['password'];
            if (empty($password)) {
                $error = 'كلمة المرور مطلوبة';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                try {
                    $stmt->execute([$username, $email, $hashed_password, $role]);
                    $success = 'تم إضافة المستخدم بنجاح';
                    $action = 'list';
                } catch(PDOException $e) {
                    $error = 'خطأ: اسم المستخدم أو البريد موجود مسبقاً';
                }
            }
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $password = $_POST['password'];
            
            $sql = "UPDATE users SET username = ?, email = ?";
            $params = [$username, $email];
            
            if (!empty($password)) {
                $sql .= ", password = ?";
                $params[] = password_hash($password, PASSWORD_DEFAULT);
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $id;
            
            $stmt = $pdo->prepare($sql);
            try {
                $stmt->execute($params);
                $success = 'تم تحديث المستخدم بنجاح';
                $action = 'list';
            } catch(PDOException $e) {
                $error = 'خطأ في التحديث';
            }
        }
    }
}

if (isset($_GET['delete'])) {
    if ($_GET['delete'] == $_SESSION['user_id']) {
        $error = 'لا يمكنك حذف حسابك الحالي';
    } else {
        $id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        redirect('users.php?msg=deleted');
    }
}

$pageTitle = 'إدارة المستخدمين';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم الحذف بنجاح';



?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'إدارة المستخدمين' : ($action == 'add' ? 'إضافة مستخدم' : 'تعديل مستخدم'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة مستخدم</a>
    <?php else: ?>
        <a href="users.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
    <?php endif; ?>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

<?php if ($action == 'list'): ?>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>اسم المستخدم</th>
                    <th>البريد الإلكتروني</th>
                    <th>الدور</th>
                    <th>تاريخ التسجيل</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><span class="badge bg-info"><?php echo htmlspecialchars($row['role']); ?></span></td>
                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <?php if($row['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('تأكيد الحذف؟')"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action == 'add' || $action == 'edit'): 
    $user = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $user = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST">
                <?php if ($user): ?>
                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input type="text" name="username" class="form-control" required value="<?php echo $user ? htmlspecialchars($user['username']) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور <?php echo $user ? '(اتركها فارغة إذا لم ترد التغيير)' : ''; ?></label>
                    <input type="password" name="password" class="form-control" <?php echo $user ? '' : 'required'; ?>>
                </div>

                <button type="submit" class="btn btn-primary px-4">حفظ</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
