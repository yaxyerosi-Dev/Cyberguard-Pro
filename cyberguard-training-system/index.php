<?php
require_once __DIR__ . '/includes/auth.php';

$stmt = $pdo->query('SELECT COUNT(*) FROM users WHERE role = "user"');
$totalUsers = (int)$stmt->fetchColumn();
$stmt = $pdo->query('SELECT COUNT(*) FROM courses WHERE status = "active"');
$totalCourses = (int)$stmt->fetchColumn();
$stmt = $pdo->query('SELECT COUNT(*) FROM certificates');
$totalCertificates = (int)$stmt->fetchColumn();
$stmt = $pdo->query('SELECT COUNT(*) FROM enrollments');
$totalEnrollments = (int)$stmt->fetchColumn();

$stmt = $pdo->query('SELECT * FROM courses WHERE status = "active" ORDER BY created_at DESC LIMIT 6');
$popularCourses = $stmt->fetchAll();

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand"><i class="fas fa-shield-halved"></i> CyberGuard</a>
        <button class="nav-toggle" aria-label="Menu"><i class="fas fa-bars"></i></button>
        <ul class="navbar-nav">
            <li><a href="#features">Features</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
            <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
        <div class="navbar-actions">
            <button class="theme-toggle btn-icon" id="themeToggle"><i class="fas fa-moon"></i></button>
            <?php if (isLoggedIn()): ?>
                <a href="<?= isAdmin() ? BASE_URL.'/admin/dashboard.php' : BASE_URL.'/user/dashboard.php' ?>" class="btn btn-primary btn-sm">Dashboard</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn-secondary btn-sm">Login</a>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-sm">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Master <span>Cybersecurity</span> Awareness</h1>
            <p>Protect yourself and your organization with interactive training courses, quizzes, and professional certifications. Learn at your own pace with CyberGuard Training System.</p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-lg"><i class="fas fa-user-plus"></i> Get Started Free</a>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn-secondary btn-lg"><i class="fas fa-sign-in-alt"></i> Login</a>
            </div>
        </div>
        <div class="hero-illustration"><i class="fas fa-shield-halved"></i></div>
    </div>
</section>

<section id="features">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose CyberGuard?</h2>
            <p>Comprehensive cybersecurity training designed for everyone</p>
        </div>
        <div class="features-grid">
            <div class="card feature-card"><i class="fas fa-graduation-cap"></i><h3>Interactive Courses</h3><p>11+ lessons covering password security, phishing, malware, and more.</p></div>
            <div class="card feature-card"><i class="fas fa-video"></i><h3>Video Lessons</h3><p>Watch engaging video content and track your progress automatically.</p></div>
            <div class="card feature-card"><i class="fas fa-question-circle"></i><h3>Knowledge Quizzes</h3><p>Test your knowledge with timed quizzes and instant feedback.</p></div>
            <div class="card feature-card"><i class="fas fa-certificate"></i><h3>Certificates</h3><p>Earn verifiable certificates with QR codes upon course completion.</p></div>
            <div class="card feature-card"><i class="fas fa-chart-line"></i><h3>Progress Tracking</h3><p>Monitor your learning journey with detailed progress analytics.</p></div>
            <div class="card feature-card"><i class="fas fa-mobile-alt"></i><h3>Mobile Ready</h3><p>Learn anywhere with our fully responsive mobile-friendly design.</p></div>
        </div>
    </div>
</section>

<section id="courses" class="stats-section">
    <div class="container">
        <div class="section-header">
            <h2>Popular Courses</h2>
            <p>Start your cybersecurity journey today</p>
        </div>
        <div class="card-grid">
            <?php foreach ($popularCourses as $course): ?>
            <div class="card course-card">
                <div class="course-thumb">
                    <?php if ($course['thumbnail']): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= e($course['thumbnail']) ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-shield-alt"></i>
                    <?php endif; ?>
                </div>
                <div class="course-body">
                    <span class="course-category"><?= e($course['category']) ?></span>
                    <h3><?= e($course['title']) ?></h3>
                    <p><?= e(substr($course['description'], 0, 100)) ?>...</p>
                    <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary btn-sm">Enroll Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div><div class="counter" data-counter="<?= $totalUsers ?>">0</div><p>Registered Users</p></div>
            <div><div class="counter" data-counter="<?= $totalCourses ?>">0</div><p>Active Courses</p></div>
            <div><div class="counter" data-counter="<?= $totalEnrollments ?>">0</div><p>Total Enrollments</p></div>
            <div><div class="counter" data-counter="<?= $totalCertificates ?>">0</div><p>Certificates Issued</p></div>
        </div>
    </div>
</section>

<section id="testimonials">
    <div class="container">
        <div class="section-header"><h2>What Our Users Say</h2></div>
        <div class="card-grid">
            <div class="card testimonial-card">
                <p class="quote">"CyberGuard helped our team understand phishing threats. The interactive quizzes made learning engaging and effective."</p>
                <div class="author"><div class="avatar">JS</div><div><strong>John Smith</strong><br><small>IT Manager</small></div></div>
            </div>
            <div class="card testimonial-card">
                <p class="quote">"As a student, this platform gave me practical cybersecurity skills I use every day. The certificates boosted my resume!"</p>
                <div class="author"><div class="avatar">EM</div><div><strong>Emily Martinez</strong><br><small>Computer Science Student</small></div></div>
            </div>
            <div class="card testimonial-card">
                <p class="quote">"The dark mode and mobile design are excellent. I completed all lessons during my commute. Highly recommended!"</p>
                <div class="author"><div class="avatar">DK</div><div><strong>David Kim</strong><br><small>Remote Employee</small></div></div>
            </div>
        </div>
    </div>
</section>

<section id="faq">
    <div class="container">
        <div class="section-header"><h2>Frequently Asked Questions</h2></div>
        <div style="max-width:800px;margin:0 auto">
            <div class="faq-item"><div class="faq-question">Is CyberGuard free to use? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes! CyberGuard Training System is free for all users. Simply register an account and start learning immediately.</div></div>
            <div class="faq-item"><div class="faq-question">How do I earn a certificate? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Complete all lessons in a course and pass the final quiz with a score of 70% or higher. Your certificate will be generated automatically.</div></div>
            <div class="faq-item"><div class="faq-question">Can I retake quizzes? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Yes, you can retake quizzes as many times as needed until you achieve a passing score.</div></div>
            <div class="faq-item"><div class="faq-question">Are certificates verifiable? <i class="fas fa-chevron-down"></i></div><div class="faq-answer">Every certificate includes a unique ID and QR code that can be verified on our certificate verification page.</div></div>
        </div>
    </div>
</section>

<section id="contact">
    <div class="container">
        <div class="section-header"><h2>Contact Us</h2><p>Have questions? We're here to help.</p></div>
        <div class="contact-grid">
            <div>
                <div class="contact-info-item"><i class="fas fa-envelope"></i><div><strong>Email</strong><p><?= e(getSetting('contact_email')) ?></p></div></div>
                <div class="contact-info-item"><i class="fas fa-phone"></i><div><strong>Phone</strong><p><?= e(getSetting('contact_phone')) ?></p></div></div>
                <div class="contact-info-item"><i class="fas fa-location-dot"></i><div><strong>Address</strong><p><?= e(getSetting('contact_address')) ?></p></div></div>
            </div>
            <div class="card">
                <form action="<?= BASE_URL ?>/contact.php" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label>Message</label><textarea name="message" class="form-control" rows="4" required></textarea></div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
