<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'About Us';
include __DIR__ . '/includes/header.php';
?>

<nav class="navbar">
    <div class="container">
        <a href="<?= BASE_URL ?>/" class="navbar-brand"><i class="fas fa-shield-halved"></i> CyberGuard</a>
        <ul class="navbar-nav">
            <li><a href="<?= BASE_URL ?>/">Home</a></li>
            <li><a href="<?= BASE_URL ?>/about.php" class="active">About</a></li>
            <li><a href="<?= BASE_URL ?>/contact.php">Contact</a></li>
        </ul>
        <div class="navbar-actions">
            <button class="theme-toggle btn-icon" id="themeToggle"><i class="fas fa-moon"></i></button>
            <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary btn-sm">Login</a>
        </div>
    </div>
</nav>

<section style="padding-top:120px;padding-bottom:60px">
    <div class="container">
        <div class="section-header">
            <h1>About CyberGuard</h1>
            <p>Empowering individuals and organizations with cybersecurity knowledge</p>
        </div>
        <div class="grid-2">
            <div class="card">
                <h2><i class="fas fa-bullseye" style="color:var(--accent)"></i> Our Mission</h2>
                <p class="mt-2">CyberGuard Training System is dedicated to making cybersecurity education accessible to everyone. We believe that awareness is the first line of defense against cyber threats.</p>
                <p class="mt-2">Our platform provides interactive courses, assessments, and verifiable certificates to help students, employees, and everyday users protect themselves online.</p>
            </div>
            <div class="card">
                <h2><i class="fas fa-eye" style="color:var(--accent)"></i> Our Vision</h2>
                <p class="mt-2">To create a world where every individual understands cybersecurity fundamentals and can recognize and respond to digital threats confidently.</p>
                <p class="mt-2">We continuously update our content to address emerging threats like AI-powered phishing, ransomware, and social engineering attacks.</p>
            </div>
        </div>
        <div class="card mt-3">
            <h2>What We Offer</h2>
            <div class="features-grid mt-2">
                <div><i class="fas fa-book" style="color:var(--accent)"></i> Comprehensive course library</div>
                <div><i class="fas fa-video" style="color:var(--accent)"></i> Video-based learning</div>
                <div><i class="fas fa-tasks" style="color:var(--accent)"></i> Interactive quizzes</div>
                <div><i class="fas fa-award" style="color:var(--accent)"></i> Professional certificates</div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
