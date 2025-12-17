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

function uploadProjectImage($file) {
    $target_dir = "../assets/images/projects/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return "assets/images/projects/" . $new_filename;
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $client = sanitize($_POST['client']);
    $completion_date = sanitize($_POST['completion_date']);
    $link = sanitize($_POST['link']);
    
    if (empty($title)) {
        $error = 'عنوان المشروع مطلوب';
    } else {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $imagePath = uploadProjectImage($_FILES['image']);
        }

        if ($action == 'add') {
            $stmt = $pdo->prepare("INSERT INTO projects (title, description, client, completion_date, link, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $client, $completion_date, $link, $imagePath]);
            $success = 'تم إضافة المشروع بنجاح';
            $action = 'list';
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $current_image = $_POST['current_image'];
            if ($imagePath) {
                if ($current_image && file_exists("../" . $current_image)) unlink("../" . $current_image);
            } else {
                $imagePath = $current_image;
            }
            
            $stmt = $pdo->prepare("UPDATE projects SET title = ?, description = ?, client = ?, completion_date = ?, link = ?, image = ? WHERE id = ?");
            $stmt->execute([$title, $description, $client, $completion_date, $link, $imagePath, $id]);
            $success = 'تم تحديث المشروع بنجاح';
            $action = 'list';
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists("../" . $img)) unlink("../" . $img);
    
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    redirect('projects.php?msg=deleted');
}

$pageTitle = 'إدارة المشاريع';
require_once 'includes/header.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم حذف المشروع بنجاح';



if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم حذف المشروع بنجاح';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'إدارة المشاريع' : ($action == 'add' ? 'إضافة مشروع جديد' : 'تعديل مشروع'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة مشروع</a>
    <?php else: ?>
        <a href="projects.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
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
                    <th>اسم المشروع</th>
                    <th>العميل</th>
                    <th>التاريخ</th>
                    <th>رابط</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../<?php echo $row['image']; ?>" width="50" height="50" class="rounded object-fit-cover">
                        <?php else: ?>
                            <span class="text-muted">--</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['client']); ?></td>
                    <td><?php echo htmlspecialchars($row['completion_date']); ?></td>
                    <td>
                        <?php if($row['link']): ?>
                            <a href="<?php echo htmlspecialchars($row['link']); ?>" target="_blank"><i class="bi bi-link-45deg"></i></a>
                        <?php endif; ?>
                    </td>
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
    $project = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $project = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($project): ?>
                    <input type="hidden" name="id" value="<?php echo $project['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $project['image']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">اسم المشروع</label>
                        <input type="text" name="title" class="form-control" required value="<?php echo $project ? htmlspecialchars($project['title']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">العميل</label>
                        <input type="text" name="client" class="form-control" value="<?php echo $project ? htmlspecialchars($project['client']) : ''; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف المشروع</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo $project ? htmlspecialchars($project['description']) : ''; ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">تاريخ الإنجاز</label>
                        <input type="date" name="completion_date" class="form-control" value="<?php echo $project ? htmlspecialchars($project['completion_date']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">رابط المشروع</label>
                        <input type="url" name="link" class="form-control" placeholder="https://" value="<?php echo $project ? htmlspecialchars($project['link']) : ''; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">صورة المشروع</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($project && $project['image']): ?>
                        <div class="mt-2">
                            <img src="../<?php echo $project['image']; ?>" width="100" class="rounded">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" name="submit_project" class="btn btn-primary px-4">حفظ</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
