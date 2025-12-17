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

function uploadClientImage($file) {
    if ($file['error'] !== 0) return false;
    $target_dir = "../assets/images/testimonials/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $name = uniqid() . '.' . $ext;
    if (move_uploaded_file($file["tmp_name"], $target_dir . $name)) return "assets/images/testimonials/" . $name;
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_name = sanitize($_POST['client_name']);
    $role = sanitize($_POST['role']);
    $feedback = sanitize($_POST['feedback']);
    
    if (empty($client_name) || empty($feedback)) {
        $error = 'الاسم والرأي مطلوبان';
    } else {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $imagePath = uploadClientImage($_FILES['image']);
        }

        if ($action == 'add') {
            $stmt = $pdo->prepare("INSERT INTO testimonials (client_name, role, feedback, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$client_name, $role, $feedback, $imagePath]);
            $success = 'تم الإضافة بنجاح';
            $action = 'list';
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $current_image = $_POST['current_image'];
            if ($imagePath) {
                if ($current_image && file_exists("../" . $current_image)) unlink("../" . $current_image);
            } else {
                $imagePath = $current_image;
            }
            $stmt = $pdo->prepare("UPDATE testimonials SET client_name = ?, role = ?, feedback = ?, image = ? WHERE id = ?");
            $stmt->execute([$client_name, $role, $feedback, $imagePath, $id]);
            $success = 'تم التحديث بنجاح';
            $action = 'list';
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    redirect('testimonials.php?msg=deleted');
}

$pageTitle = 'آراء العملاء';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم الحذف بنجاح';


?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'آراء العملاء' : ($action == 'add' ? 'إضافة رأي جديد' : 'تعديل رأي'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة جديد</a>
    <?php else: ?>
        <a href="testimonials.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
    <?php endif; ?>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

<?php if ($action == 'list'): ?>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الصورة</th>
                    <th>العميل</th>
                    <th>الصفة/الدور</th>
                    <th>الرأي</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY id DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../<?php echo $row['image']; ?>" width="40" height="40" class="rounded-circle">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['client_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo substr(htmlspecialchars($row['feedback']), 0, 50) . '...'; ?></td>
                    <td>
                        <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('تأكيد الحذف؟')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action == 'add' || $action == 'edit'): 
    $item = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $item = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($item): ?>
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $item['image']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">اسم العميل</label>
                        <input type="text" name="client_name" class="form-control" required value="<?php echo $item ? htmlspecialchars($item['client_name']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المسمى الوظيفي / الدور</label>
                        <input type="text" name="role" class="form-control" placeholder="مثال: المدير التنفيذي لشركة..." value="<?php echo $item ? htmlspecialchars($item['role']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">نص الرأي</label>
                    <textarea name="feedback" class="form-control" rows="4" required><?php echo $item ? htmlspecialchars($item['feedback']) : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">صورة العميل (اختياري)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($item && $item['image']): ?>
                        <div class="mt-2">
                            <img src="../<?php echo $item['image']; ?>" width="60" class="rounded-circle">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary px-4">حفظ</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
