<?php
$pageTitle = 'مركز البيانات والإحصائيات';
require_once 'includes/header.php';
?>

<!-- Three.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Hero Section with 3D Background -->
<section class="position-relative py-5 overflow-hidden text-center bg-black" style="min-height: 500px;">
    <!-- 3D Canvas Container -->
    <div id="hero-canvas" class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 0; opacity: 0.6;"></div>
    
    <div class="container position-relative z-index-2 py-5 d-flex flex-column align-items-center justify-content-center h-100">
        <h1 class="display-3 fw-bold mb-4 text-white" style="text-shadow: 0 0 20px rgba(0,255,136,0.5);">
            بيانات تحاكي <span class="text-warning">المستقبل</span>
        </h1>
        <p class="lead text-light opacity-75 mx-auto mb-5" style="max-width: 800px;">
            نحول الأرقام المعقدة إلى رؤى بصرية مذهلة تساعدك على اتخاذ القرارات الصحيحة.
        </p>
        <div class="d-flex gap-3">
            <a href="#stats" class="btn btn-outline-success rounded-pill px-5 fw-bold hover-scale"><i class="bi bi-graph-up me-2"></i> الإحصائيات</a>
            <a href="#timeline" class="btn btn-outline-info rounded-pill px-5 fw-bold hover-scale"><i class="bi bi-clock-history me-2"></i> مسيرة التطور</a>
        </div>
    </div>
</section>

<!-- Stats Dashboard (Chart.js) -->
<section id="stats" class="section-padding bg-black border-top border-secondary border-opacity-25">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2 class="text-white">نمو متسارع</h2>
            <p class="text-white-50">أرقام تعكس ثقة عملائنا وتطور خدماتنا</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- Line Chart -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="glass p-4 rounded-4 h-100">
                    <h5 class="text-white mb-4"><i class="bi bi-activity text-success me-2"></i> نمو المشاريع السنوي</h5>
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
            
            <!-- Doughnut Chart -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="glass p-4 rounded-4 h-100">
                    <h5 class="text-white mb-4"><i class="bi bi-pie-chart text-info me-2"></i> توزيع التقنيات المستخدمة</h5>
                    <div style="height: 250px; display: flex; justify-content: center;">
                        <canvas id="techChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Counter Cards -->
        <div class="row g-4 mt-4">
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="0">
                <div class="glass-card p-4 text-center border-bottom border-4 border-warning">
                    <h1 class="display-4 fw-bold text-white counter" data-target="50">0</h1>
                    <span class="text-white-50 small">مشروع مكتمل</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="glass-card p-4 text-center border-bottom border-4 border-info">
                    <h1 class="display-4 fw-bold text-white counter" data-target="120">0</h1>
                    <span class="text-white-50 small">خادم سحابي</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="glass-card p-4 text-center border-bottom border-4 border-danger">
                    <h1 class="display-4 fw-bold text-white counter" data-target="15000">0</h1>
                    <span class="text-white-50 small">ساعة برمجة</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="glass-card p-4 text-center border-bottom border-4 border-success">
                    <h1 class="display-4 fw-bold text-white counter" data-target="99">0</h1>
                    <span class="text-white-50 small">% نسبة الرضا</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Roadmap Timeline -->
<section id="timeline" class="section-padding bg-black position-relative overflow-hidden">
    <!-- Center Line -->
    <div class="position-absolute top-0 start-50 translate-middle-x h-100 opacity-25" style="width: 2px; background: linear-gradient(to bottom, transparent, #0d6efd, transparent);"></div>

    <div class="container">
        <h2 class="text-center text-white mb-5" data-aos="fade-down">مسيرة منصور تك</h2>
        
        <!-- 2020 -->
        <div class="row align-items-center mb-5 timeline-item" data-aos="fade-right">
            <div class="col-lg-5 order-lg-1 text-lg-end text-center">
                <div class="glass p-4 rounded-4 hover-glow-blue border-end border-4 border-primary">
                    <h3 class="text-white fw-bold">2020</h3>
                    <h5 class="text-primary">التأسيس والانطلاق</h5>
                    <p class="text-white-50 small">بداية الرحلة برؤية طموحة لتقديم حلول برمجية مبتكرة في السوق المحلي.</p>
                </div>
            </div>
            <div class="col-lg-2 order-lg-2 text-center my-3 my-lg-0">
                <div class="timeline-dot bg-primary shadow-box-blue">
                    <i class="bi bi-flag-fill text-white"></i>
                </div>
            </div>
            <div class="col-lg-5 order-lg-3"></div>
        </div>

        <!-- 2022 -->
        <div class="row align-items-center mb-5 timeline-item" data-aos="fade-left">
            <div class="col-lg-5 order-lg-3 text-lg-start text-center">
                <div class="glass p-4 rounded-4 hover-glow-green border-start border-4 border-success">
                    <h3 class="text-white fw-bold">2022</h3>
                    <h5 class="text-success">التوسع وبناء الفريق</h5>
                    <p class="text-white-50 small">انضمام نخبة من المطورين وافتتاح قسم الحلول السحابية (Cloud Solutions).</p>
                </div>
            </div>
            <div class="col-lg-2 order-lg-2 text-center my-3 my-lg-0">
                <div class="timeline-dot bg-success shadow-box-green">
                    <i class="bi bi-people-fill text-white"></i>
                </div>
            </div>
            <div class="col-lg-5 order-lg-1"></div>
        </div>

        <!-- 2024 -->
        <div class="row align-items-center timeline-item" data-aos="fade-up">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="glass p-5 rounded-circle border border-warning border-opacity-50 position-relative overflow-hidden group">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-warning opacity-10 pulse-bg"></div>
                    <h2 class="fw-bold text-warning mb-2">2024 - المستقبل</h2>
                    <h4 class="text-white mb-3">عصر الذكاء الاصطناعي</h4>
                    <p class="text-white-50 mb-4">إطلاق خدمات الـ AI Chatbots وتحليل البيانات المتقدمة لعملائنا.</p>
                    <a href="contact.php" class="btn btn-warning rounded-pill px-4 fw-bold text-dark hover-scale">كن شريكنا القادم</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// --- Three.js Animated Globe/Network ---
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('hero-canvas');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    container.appendChild(renderer.domElement);

    // Create Particles (Stars/Nodes)
    const geometry = new THREE.BufferGeometry();
    const count = 1000;
    const positions = new Float32Array(count * 3);
    
    for(let i = 0; i < count * 3; i++) {
        positions[i] = (Math.random() - 0.5) * 20; // Spread range
    }
    
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    const material = new THREE.PointsMaterial({ size: 0.05, color: 0x00ff88 });
    const particles = new THREE.Points(geometry, material);
    scene.add(particles);

    camera.position.z = 5;

    function animate() {
        requestAnimationFrame(animate);
        particles.rotation.x += 0.0005;
        particles.rotation.y += 0.001;
        renderer.render(scene, camera);
    }
    animate();

    // Handle Resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
});

// --- Chart.js Config ---
// Growth Chart
const ctxGrowth = document.getElementById('growthChart').getContext('2d');
new Chart(ctxGrowth, {
    type: 'line',
    data: {
        labels: ['2020', '2021', '2022', '2023', '2024'],
        datasets: [{
            label: 'المشاريع المنجزة',
            data: [5, 12, 25, 40, 65],
            borderColor: '#00ff88',
            backgroundColor: 'rgba(0, 255, 136, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: 'white' } }
        },
        scales: {
            y: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } },
            x: { ticks: { color: 'white' }, grid: { color: 'rgba(255,255,255,0.1)' } }
        }
    }
});

// Tech Stack Chart
const ctxTech = document.getElementById('techChart').getContext('2d');
new Chart(ctxTech, {
    type: 'doughnut',
    data: {
        labels: ['Web App', 'Mobile', 'AI/ML', 'Cloud'],
        datasets: [{
            data: [40, 25, 20, 15],
            backgroundColor: ['#0d6efd', '#ffc107', '#dc3545', '#0dcaf0'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { color: 'white', padding: 20 } }
        }
    }
});

// --- Counters Animation ---
const counters = document.querySelectorAll('.counter');
const speed = 200;
counters.forEach(counter => {
    const updateCount = () => {
        const target = +counter.getAttribute('data-target');
        const count = +counter.innerText;
        const inc = target / speed;
        if (count < target) {
            counter.innerText = Math.ceil(count + inc);
            setTimeout(updateCount, 20);
        } else {
            counter.innerText = target;
        }
    };
    // Trigger when in view (simple implementation)
    updateCount();
});
</script>

<style>
/* Custom Infographic Styles */
.bg-black { background-color: #050505; }
.timeline-dot {
    width: 60px; height: 60px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto; border: 4px solid #fff;
}
.hover-glow-blue:hover { box-shadow: 0 0 30px rgba(13, 202, 240, 0.3); }
.hover-glow-green:hover { box-shadow: 0 0 30px rgba(25, 135, 84, 0.3); }

/* Pulse Animation */
@keyframes pulse-bg {
    0% { transform: scale(1); opacity: 0.1; }
    50% { transform: scale(1.5); opacity: 0.05; }
    100% { transform: scale(1); opacity: 0.1; }
}
.pulse-bg { animation: pulse-bg 4s infinite; }
</style>

<?php require_once 'includes/footer.php'; ?>
