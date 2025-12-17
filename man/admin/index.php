<?php
$pageTitle = 'الرئيسية';
require_once 'includes/header.php';

// Get counts
$services_count = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$projects_count = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$messages_count = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn();
$posts_count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();

// Recent Activity (New Messages)
$recent_messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Smart Greeting Logic
$hour = date('H');
if ($hour >= 5 && $hour < 12) {
    $greeting = "صباح الخير";
    $icon = "bi-brightness-alt-high";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = "مساء الخير";
    $icon = "bi-sun";
} else {
    $greeting = "مساء الخير";
    $icon = "bi-moon-stars"; // Evening
}
?>

<!-- Smart Greeting Widget -->
<div class="alert bg-white shadow-sm border-0 mb-4 d-flex align-items-center" role="alert">
    <div class="display-6 text-primary me-3 ps-2">
        <i class="bi <?php echo $icon; ?>"></i>
    </div>
    <div>
        <h4 class="alert-heading fw-bold mb-1"><?php echo $greeting; ?>، <?php echo $_SESSION['username']; ?>!</h4>
        <p class="mb-0 text-muted">
            لديك <strong class="text-danger"><?php echo $messages_count; ?></strong> رسائل جديدة تتطلب انتباهك اليوم.
            <?php if ($messages_count > 0): ?>
                <a href="messages.php" class="text-decoration-none fw-bold">الانتقال للرسائل &larr;</a>
            <?php else: ?>
                ممتاز! كل شيء تحت السيطرة.
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">الخدمات</h6>
                        <h2 class="mt-2 mb-0"><?php echo $services_count; ?></h2>
                    </div>
                    <i class="bi bi-gear fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">المشاريع</h6>
                        <h2 class="mt-2 mb-0"><?php echo $projects_count; ?></h2>
                    </div>
                    <i class="bi bi-briefcase fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">رسائل جديدة</h6>
                        <h2 class="mt-2 mb-0"><?php echo $messages_count; ?></h2>
                    </div>
                    <i class="bi bi-envelope fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">المقالات</h6>
                        <h2 class="mt-2 mb-0"><?php echo $posts_count; ?></h2>
                    </div>
                    <i class="bi bi-journal-text fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Chart -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">نظرة عامة على البيانات</h5>
            </div>
            <div class="card-body">
                <canvas id="statsChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('statsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['الخدمات', 'المشاريع', 'الرسائل', 'المقالات'],
            datasets: [{
                label: 'الإحصائيات',
                data: [<?php echo $services_count; ?>, <?php echo $projects_count; ?>, <?php echo $messages_count; ?>, <?php echo $posts_count; ?>],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(153, 102, 255, 0.6)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            responsive: true
        }
    });
});
</script>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">آخر الرسائل الواردة</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>الموضوع</th>
                                <th>التاريخ</th>
                                <th>الحالة</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_messages as $msg): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($msg['created_at'])); ?></td>
                                <td>
                                    <?php if($msg['status'] == 'new'): ?>
                                        <span class="badge bg-danger">جديد</span>
                                    <?php elseif($msg['status'] == 'read'): ?>
                                        <span class="badge bg-secondary">مقروء</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">تم الرد</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_messages)) echo '<tr><td colspan="4" class="text-center">لا توجد رسائل حديثة</td></tr>'; ?>
                        </tbody>
                    </table>
                </div>
                <a href="messages.php" class="btn btn-sm btn-outline-primary mt-2">عرض كل الرسائل</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
