<!-- Footer -->
<!-- Footer -->
<footer class="glass border-top border-light border-opacity-10 mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <h5 class="fw-bold text-white mb-4">
                    <?php if (!empty($site_settings['logo'])): ?>
                        <img src="<?php echo $site_settings['logo']; ?>" alt="Logo" height="40">
                    <?php else: ?>
                        <?php echo htmlspecialchars($site_settings['site_name']); ?>
                    <?php endif; ?>
                </h5>
                <p class="text-light opacity-75"><?php echo htmlspecialchars($site_settings['site_description']); ?></p>
                <div class="social-icons mt-4">
                    <?php if(!empty($site_settings['facebook'])): ?><a href="<?php echo htmlspecialchars($site_settings['facebook']); ?>" class="glass-icon"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['twitter'])): ?><a href="<?php echo htmlspecialchars($site_settings['twitter']); ?>" class="glass-icon"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['linkedin'])): ?><a href="<?php echo htmlspecialchars($site_settings['linkedin']); ?>" class="glass-icon"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if(!empty($site_settings['instagram'])): ?><a href="<?php echo htmlspecialchars($site_settings['instagram']); ?>" class="glass-icon"><i class="bi bi-instagram"></i></a><?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="100">
                <h5 class="text-warning fw-bold mb-4">روابط سريعة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>الرئيسية</a></li>
                    <li class="mb-2"><a href="services.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>خدماتنا</a></li>
                    <li class="mb-2"><a href="projects.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>المشاريع</a></li>
                    <li class="mb-2"><a href="blog.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>المدونة</a></li>
                </ul>
            </div>

            <div class="col-md-2 mb-4" data-aos="fade-up" data-aos-delay="200">
                <h5 class="text-warning fw-bold mb-4">الشركة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="about.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>من نحن</a></li>
                    <li class="mb-2"><a href="contact.php" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>اتصل بنا</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none hover-accent"><i class="bi bi-chevron-left text-warning fs-6 ms-2"></i>سياسة الخصوصية</a></li>
                </ul>
            </div>
            
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <h5 class="text-warning fw-bold mb-4">تواصل معنا</h5>
                <ul class="list-unstyled text-light">
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-geo-alt-fill text-warning fs-5 ms-3"></i> <?php echo htmlspecialchars($site_settings['address']); ?></li>
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-envelope-fill text-warning fs-5 ms-3"></i> <?php echo htmlspecialchars($site_settings['email']); ?></li>
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-telephone-fill text-warning fs-5 ms-3"></i> <span dir="ltr"><?php echo htmlspecialchars($site_settings['phone']); ?></span></li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25 my-4">
        <div class="row align-items-center">
             <div class="col-md-6 text-center text-md-end">
                <p class="mb-0 text-light opacity-75">&copy; <?php echo date('Y'); ?> <strong><?php echo htmlspecialchars($site_settings['site_name']); ?></strong>. جميع الحقوق محفوظة.</p>
             </div>
             <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-light opacity-50 small">Developed with <i class="bi bi-heart-fill text-danger"></i> & PHP</p>
             </div>
        </div>
    </div>
    
    <!-- Scroll To Top -->
    <button id="scrollToTop" class="btn btn-warning rounded-circle shadow-lg position-fixed bottom-0 end-0 m-4 d-none" style="z-index: 999; width: 50px; height: 50px;">
        <i class="bi bi-arrow-up fw-bold"></i>
    </button>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- AI Chatbot Widget -->
    <div class="chat-widget-btn" id="chatBtn">
        <i class="bi bi-robot"></i>
    </div>

    <div class="chat-window d-flex flex-column" id="chatWindow">
        <div class="chat-header">
            <div class="d-flex align-items-center">
                <i class="bi bi-robot fs-4 me-2 text-accent"></i>
                <span class="fw-bold text-white">المساعد الذكي</span>
            </div>
            <button class="btn btn-sm text-white" id="closeChat"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-message bot">
                مرحباً! أنا المساعد الذكي الخاص بشركة منصور. كيف يمكنني مساعدتك في حجز دومين أو بناء موقعك القادم؟ 🚀
            </div>
        </div>
        <div class="chat-input-area">
            <input type="text" class="chat-input" id="chatInput" placeholder="اكتب رسالتك هنا...">
            <button class="btn btn-primary rounded-circle" id="sendBtn"><i class="bi bi-send-fill"></i></button>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/three-background.js"></script>
    <script src="assets/js/typewriter.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/ai-chat.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>
</body>
</html>
