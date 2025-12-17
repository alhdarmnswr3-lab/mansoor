<?php
$pageTitle = 'فريق العمل';
require_once 'includes/header.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$error = '';
$success = '';

function uploadMemberImage($file) {
    if ($file['error'] !== 0) return false;
    $target_dir = "../assets/images/team/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $name = uniqid() . '.' . $ext;
    if (move_uploaded_file($file["tmp_name"], $target_dir . $name)) return "assets/images/team/" . $name;
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $role = sanitize($_POST['role']);
    $bio = sanitize($_POST['bio']);
    
    if (empty($name) || empty($role)) {
        $error = 'الاسم والمسمى الوظيفي مطلوبان';
    } else {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $imagePath = uploadMemberImage($_FILES['image']);
        }

        if ($action == 'add') {
            $stmt = $pdo->prepare("INSERT INTO team (name, role, bio, image) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $role, $bio, $imagePath]);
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
            $stmt = $pdo->prepare("UPDATE team SET name = ?, role = ?, bio = ?, image = ? WHERE id = ?");
            $stmt->execute([$name, $role, $bio, $imagePath, $id]);
            $success = 'تم التحديث بنجاح';
            $action = 'list';
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM team WHERE id = ?");
    $stmt->execute([$id]);
    redirect('team.php?msg=deleted');
}
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') $success = 'تم الحذف بنجاح';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><?php echo $action == 'list' ? 'فريق العمل' : ($action == 'add' ? 'إضافة عضو جديد' : 'تعديل بيانات'); ?></h1>
    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="btn btn-primary"><i class="bi bi-plus-lg"></i> إضافة عضو</a>
    <?php else: ?>
        <a href="team.php" class="btn btn-secondary"><i class="bi bi-arrow-right"></i> عودة</a>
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
                    <th>الاسم</th>
                    <th>الدور</th>
                    <th>نبذة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM team ORDER BY id ASC");
                while ($row = $stmt->fetch()):
                ?>
                <tr>
                    <td>
                        <?php if ($row['image']): ?>
                            <img src="../<?php echo $row['image']; ?>" width="50" height="50" class="rounded-circle object-fit-cover">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><?php echo substr(htmlspecialchars($row['bio']), 0, 50) . '...'; ?></td>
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
    $member = null;
    if ($action == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM team WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $member = $stmt->fetch();
    }
?>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <?php if ($member): ?>
                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $member['image']; ?>">
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo $member ? htmlspecialchars($member['name']) : ''; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المسمى الوظيفي</label>
                        <input type="text" name="role" class="form-control" required value="<?php echo $member ? htmlspecialchars($member['role']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">نبذة مختصرة</label>
                    <textarea name="bio" class="form-control" rows="4"><?php echo $member ? htmlspecialchars($member['bio']) : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">الصورة الشخصية</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if ($member && $member['image']): ?>
                        <div class="mt-2">
                            <img src="../<?php echo $member['image']; ?>" width="100" class="rounded">
                        </div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary px-4">حفظ</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
