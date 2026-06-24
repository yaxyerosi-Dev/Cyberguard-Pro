-- CyberGuard Training System Database
-- Import this file into phpMyAdmin

CREATE DATABASE IF NOT EXISTS cyberguard_training CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cyberguard_training;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(100) DEFAULT 'General',
    thumbnail VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Lessons table
CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    content LONGTEXT,
    video_url VARCHAR(500) DEFAULT NULL,
    video_file VARCHAR(255) DEFAULT NULL,
    lesson_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Enrollments table
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    status ENUM('enrolled', 'in_progress', 'completed') DEFAULT 'enrolled',
    progress_percentage INT DEFAULT 0,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME DEFAULT NULL,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Lesson progress table
CREATE TABLE lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    course_id INT NOT NULL,
    is_completed TINYINT(1) DEFAULT 0,
    video_progress INT DEFAULT 0,
    completed_at DATETIME DEFAULT NULL,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Quizzes table
CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    passing_score INT DEFAULT 70,
    duration_minutes INT DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Quiz questions table
CREATE TABLE quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question TEXT NOT NULL,
    question_type ENUM('multiple_choice', 'true_false') DEFAULT 'multiple_choice',
    option_a VARCHAR(500) DEFAULT NULL,
    option_b VARCHAR(500) DEFAULT NULL,
    option_c VARCHAR(500) DEFAULT NULL,
    option_d VARCHAR(500) DEFAULT NULL,
    correct_answer VARCHAR(10) NOT NULL,
    marks INT DEFAULT 1,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Quiz attempts table
CREATE TABLE quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT DEFAULT 0,
    total_marks INT DEFAULT 0,
    status ENUM('passed', 'failed') DEFAULT 'failed',
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

-- Certificates table
CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    certificate_id VARCHAR(50) NOT NULL UNIQUE,
    qr_code TEXT,
    issued_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Notifications table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Audit logs table
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    action VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Settings table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Default admin (run install.php after import to set password: Admin@123456)
INSERT INTO users (full_name, email, phone, city, password, role, status) VALUES
('System Administrator', 'admin@cyberguard.com', '+1234567890', 'New York', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Settings
INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'CyberGuard Training System'),
('site_logo', ''),
('site_favicon', ''),
('site_description', 'Learn cybersecurity awareness through interactive courses, quizzes, and certifications.'),
('contact_email', 'support@cyberguard.com'),
('contact_phone', '+1 (555) 123-4567'),
('contact_address', '123 Security Blvd, Cyber City, CC 10001'),
('footer_text', '© 2026 CyberGuard Training System. All rights reserved.'),
('social_facebook', 'https://facebook.com/cyberguard'),
('social_twitter', 'https://twitter.com/cyberguard'),
('social_linkedin', 'https://linkedin.com/company/cyberguard');

-- Sample course: Cybersecurity Awareness Fundamentals
INSERT INTO courses (title, description, category, status) VALUES
('Cybersecurity Awareness Fundamentals', 'A comprehensive course covering essential cybersecurity concepts for students, employees, and everyday users. Learn to protect yourself and your organization from cyber threats.', 'Fundamentals', 'active'),
('Advanced Threat Protection', 'Deep dive into advanced cybersecurity threats, detection methods, and response strategies for security professionals.', 'Advanced', 'active'),
('Phishing & Social Engineering Defense', 'Master the art of identifying and defending against phishing attacks and social engineering tactics.', 'Security Awareness', 'active');

-- Lessons for Course 1
INSERT INTO lessons (course_id, title, description, content, video_url, lesson_order) VALUES
(1, 'Introduction to Cybersecurity', 'Learn the basics of cybersecurity and why it matters.', '<h2>What is Cybersecurity?</h2><p>Cybersecurity is the practice of protecting systems, networks, and programs from digital attacks. These cyberattacks are usually aimed at accessing, changing, or destroying sensitive information.</p><h3>Key Concepts</h3><ul><li>Confidentiality - keeping data private</li><li>Integrity - ensuring data accuracy</li><li>Availability - ensuring systems are accessible</li></ul><p>Every individual plays a role in maintaining cybersecurity. Whether you are a student, employee, or home user, understanding basic security principles is essential.</p>', 'https://www.youtube.com/embed/inWWhr5nwG4', 1),
(1, 'Password Security', 'Create and manage strong passwords to protect your accounts.', '<h2>Password Best Practices</h2><p>Passwords are your first line of defense against unauthorized access. A strong password should be at least 12 characters long and include a mix of uppercase, lowercase, numbers, and special characters.</p><h3>Tips for Strong Passwords</h3><ul><li>Never reuse passwords across sites</li><li>Use a password manager</li><li>Enable two-factor authentication (2FA)</li><li>Avoid personal information in passwords</li><li>Change passwords after a breach</li></ul>', 'https://www.youtube.com/embed/xLCtuFk00Ag', 2),
(1, 'Phishing Awareness', 'Identify and avoid phishing attacks in emails and websites.', '<h2>Recognizing Phishing</h2><p>Phishing is a cyber attack that uses disguised email as a weapon. The goal is to trick the email recipient into believing that the message is something they want or need.</p><h3>Red Flags</h3><ul><li>Urgent or threatening language</li><li>Suspicious sender addresses</li><li>Unexpected attachments or links</li><li>Requests for personal information</li><li>Spelling and grammar errors</li></ul><p>When in doubt, verify directly with the organization through official channels.</p>', 'https://www.youtube.com/embed/YLcBSc_bCeQ', 3),
(1, 'Social Engineering', 'Understand manipulation tactics used by attackers.', '<h2>Social Engineering Tactics</h2><p>Social engineering is the art of manipulating people into giving up confidential information. Attackers use psychological tricks rather than technical hacking.</p><h3>Common Techniques</h3><ul><li>Pretexting - creating a fabricated scenario</li><li>Baiting - offering something enticing</li><li>Quid pro quo - offering a service for information</li><li>Tailgating - following someone into a secure area</li></ul>', NULL, 4),
(1, 'Safe Internet Browsing', 'Browse the web safely and avoid malicious websites.', '<h2>Safe Browsing Habits</h2><p>The internet is full of both useful resources and potential threats. Safe browsing practices help protect you from malware, scams, and data theft.</p><ul><li>Look for HTTPS in the URL</li><li>Keep your browser updated</li><li>Use ad blockers and anti-malware tools</li><li>Be cautious with downloads</li><li>Verify website authenticity</li></ul>', NULL, 5),
(1, 'Email Security', 'Protect your email accounts and recognize email threats.', '<h2>Email Security Essentials</h2><p>Email remains one of the most common attack vectors. Protecting your email account is critical for overall security.</p><ul><li>Use strong, unique passwords</li><li>Enable 2FA on email accounts</li><li>Be wary of unexpected attachments</li><li>Verify sender identity before clicking links</li><li>Report suspicious emails to IT</li></ul>', NULL, 6),
(1, 'Malware Awareness', 'Learn about different types of malware and how to prevent infections.', '<h2>Understanding Malware</h2><p>Malware (malicious software) includes viruses, worms, trojans, ransomware, and spyware designed to damage or gain unauthorized access to computer systems.</p><h3>Prevention</h3><ul><li>Install reputable antivirus software</li><li>Keep software updated</li><li>Do not open suspicious attachments</li><li>Back up data regularly</li></ul>', NULL, 7),
(1, 'Data Protection', 'Protect sensitive data and understand privacy regulations.', '<h2>Data Protection Principles</h2><p>Protecting data is essential for individuals and organizations. Data breaches can result in financial loss, reputational damage, and legal consequences.</p><ul><li>Classify data by sensitivity</li><li>Encrypt sensitive data</li><li>Follow data retention policies</li><li>Understand GDPR and privacy laws</li></ul>', NULL, 8),
(1, 'Mobile Security', 'Secure your smartphones and tablets.', '<h2>Mobile Device Security</h2><p>Mobile devices contain vast amounts of personal and professional data. Securing them is as important as securing your computer.</p><ul><li>Use screen locks and biometrics</li><li>Only install apps from trusted sources</li><li>Keep OS and apps updated</li><li>Avoid public charging stations (juice jacking)</li></ul>', NULL, 9),
(1, 'Public Wi-Fi Safety', 'Stay safe when using public wireless networks.', '<h2>Public Wi-Fi Risks</h2><p>Public Wi-Fi networks are convenient but often insecure. Attackers can intercept data on unencrypted networks.</p><ul><li>Use a VPN on public networks</li><li>Avoid accessing sensitive accounts</li><li>Turn off auto-connect to Wi-Fi</li><li>Verify network names with staff</li></ul>', NULL, 10),
(1, 'Incident Reporting', 'Know how and when to report security incidents.', '<h2>Incident Reporting</h2><p>Quick reporting of security incidents can minimize damage and prevent further attacks. Know your organization\'s reporting procedures.</p><ul><li>Report suspicious activity immediately</li><li>Do not try to fix issues yourself</li><li>Preserve evidence when possible</li><li>Document what happened</li><li>Contact IT security team or helpdesk</li></ul>', NULL, 11);

-- Quiz for Course 1
INSERT INTO quizzes (course_id, title, passing_score, duration_minutes) VALUES
(1, 'Cybersecurity Awareness Assessment', 70, 30);

INSERT INTO quiz_questions (quiz_id, question, question_type, option_a, option_b, option_c, option_d, correct_answer, marks) VALUES
(1, 'What does the "C" in CIA triad stand for?', 'multiple_choice', 'Control', 'Confidentiality', 'Compliance', 'Communication', 'B', 2),
(1, 'A strong password should be at least 8 characters long.', 'true_false', 'True', 'False', NULL, NULL, 'A', 1),
(1, 'Phishing attacks typically use which method?', 'multiple_choice', 'Physical break-in', 'Disguised emails', 'Hardware failure', 'Power outage', 'B', 2),
(1, 'You should reuse passwords across multiple websites for convenience.', 'true_false', 'True', 'False', NULL, NULL, 'B', 1),
(1, 'What should you do if you receive a suspicious email?', 'multiple_choice', 'Click the link to verify', 'Reply with your password', 'Report it and do not click links', 'Forward to all colleagues', 'C', 2),
(1, 'HTTPS in a URL indicates an encrypted connection.', 'true_false', 'True', 'False', NULL, NULL, 'A', 1),
(1, 'Social engineering attacks rely primarily on:', 'multiple_choice', 'Software vulnerabilities', 'Human manipulation', 'Network failures', 'Hardware defects', 'B', 2),
(1, 'Using a VPN on public Wi-Fi is recommended.', 'true_false', 'True', 'False', NULL, NULL, 'A', 1),
(1, 'Malware includes which of the following?', 'multiple_choice', 'Only viruses', 'Viruses, ransomware, and spyware', 'Only spam emails', 'Browser cookies', 'B', 2),
(1, 'Security incidents should be reported as soon as possible.', 'true_false', 'True', 'False', NULL, NULL, 'A', 1);

-- Run install.php after import to set admin password to Admin@123456
