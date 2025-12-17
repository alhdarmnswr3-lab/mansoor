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

// Handle File Upload
function uploadImage($file) {
    $target_dir = "../assets/images/services/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return "assets/images/services/" . $new_filename;
    }
    return false;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit_service'])) {
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $icon = sanitize($_POST['icon']);
        
        if (empty($title)) {
            $error = 'عنوان الخدمة مطلوب';
        } else {
            $imagePath = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imagePath = uploadImage($_FILES['image']);
            }

            if ($action == 'add') {
                $stmt = $pdo->prepare("INSERT INTO services (title, description, icon, image) VALUES (?, ?, ?, ?)");
                $stmt->execute([$title, $description, $icon, $imagePath]);
                $success = 'تم إضافة الخدمة بنجاح';
                $action = 'list'; // Go back to list
            } elseif ($action == 'edit') {
                $id = $_POST['id'];
                $current_image = $_POST['current_image'];
                if ($imagePath) {
                    // Delete old image if exists
                    if ($current_image && file_exists("../" . $current_image)) unlink("../" . $current_image);
                } else {
                    $imagePath = $current_image;
                }
                
                $stmt = $pdo->prepare("UPDATE services SET title = ?, description = ?, icon = ?, image = ? WHERE id = ?");
                $stmt->execute([$title, $description, $icon, $imagePath, $id]);
                $success = 'تم تحديث الخدمة بنجاح';
                $action = 'list';
            }
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists("../" . $img)) unlink("../" . $img);
    
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    redirect('services.php?msg=deleted');
}

$pageTitle = 'إدارة الخدمات';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم حذف الخدمة بنجاح';



if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم حذف الخدمة بنجاح';

?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'إدارة الخدمات' : ($action == 'add' ? 'إضافة خدمة جديدة' : 'تعديل خدمة'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة خدمة</a>
    <?php else: ?>
        <a href="services.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
    <?php endif; ?>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
    <div class="table-responsive bg-white rounded shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>الصورة</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>الأيقونة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../<?php echo $row['image']; ?>" alt="service" width="50" height="50" class="rounded">
                        <?php else: ?>
                            <span class="text-muted">لا توجد صورة</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo substr(htmlspecialchars($row['description']), 0, 50) . '...'; ?></td>
                    <td><i class="bi <?php echo htmlspecialchars($row['icon']); ?>"></i> <?php echo htmlspecialchars($row['icon']); ?></td>
                    <td>
                        <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

<?php elseif ($action == 'add' || $action == 'edit'): 
    $service = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $service = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($service): ?>
                    <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $service['image']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label">عنوان الخدمة</label>
                    <input type="text" name="title" class="form-control" required value="<?php echo $service ? htmlspecialchars($service['title']) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">تفاصيل الخدمة</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo $service ? htmlspecialchars($service['description']) : ''; ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">رمز الأيقونة (Bootstrap Icons)</label>
                        <input type="text" name="icon" class="form-control" placeholder="bi-gear" value="<?php echo $service ? htmlspecialchars($service['icon']) : ''; ?>">
                        <div class="form-text">مثال: bi-gear, bi-code-slash</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">صورة الخدمة</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <?php if ($service && $service['image']): ?>
                            <div class="mt-2">
                                <img src="../<?php echo $service['image']; ?>" width="100" class="rounded">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" name="submit_service" class="btn btn-primary px-4"><?php echo $action == 'add' ? 'إضافة' : 'حفظ التعديلات'; ?></button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
