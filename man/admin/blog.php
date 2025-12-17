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

function uploadPostImage($file) {
    $target_dir = "../assets/images/blog/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $name = uniqid() . '.' . $ext;
    if (move_uploaded_file($file["tmp_name"], $target_dir . $name)) return "assets/images/blog/" . $name;
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    // Note: We don't sanitize content too strictly to allow some HTML, or usage of a rich text editor later.
    // For now, basic cleaning.
    $content = $_POST['content']; 
    
    if (empty($title)) {
        $error = 'عنوان المقال مطلوب';
    } else {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $imagePath = uploadPostImage($_FILES['image']);
        }

        if ($action == 'add') {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, author_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $content, $imagePath, $_SESSION['user_id']]);
            $success = 'تم نشر المقال بنجاح';
            $action = 'list';
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $current_image = $_POST['current_image'];
            if ($imagePath) {
                if ($current_image && file_exists("../" . $current_image)) unlink("../" . $current_image);
            } else {
                $imagePath = $current_image;
            }
            
            $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ?");
            $stmt->execute([$title, $content, $imagePath, $id]);
            $success = 'تم تحديث المقال بنجاح';
            $action = 'list';
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    redirect('blog.php?msg=deleted');
}

$pageTitle = 'إدارة المدونة';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم حذف المقال';



?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'إدارة المدونة' : ($action == 'add' ? 'إضافة مقال جديد' : 'تعديل مقال'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة مقال</a>
    <?php else: ?>
        <a href="blog.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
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
                    <th>العنوان</th>
                    <th>تاريخ النشر</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../<?php echo $row['image']; ?>" width="50" height="50" class="rounded object-fit-cover">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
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
    $post = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $post = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($post): ?>
                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $post['image']; ?>">
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label">عنوان المقال</label>
                    <input type="text" name="title" class="form-control" required value="<?php echo $post ? htmlspecialchars($post['title']) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">المحتوى</label>
                    <textarea name="content" class="form-control" rows="10" required><?php echo $post ? htmlspecialchars($post['content']) : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">صورة بارزة</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($post && $post['image']): ?>
                        <div class="mt-2">
                            <img src="../<?php echo $post['image']; ?>" width="100" class="rounded">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary px-4">نشر</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
