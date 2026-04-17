<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

$internships = $conn->query("SELECT * FROM internships ORDER BY start_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASHWINI | Internships</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <div class="logo-3d">
                <span class="logo-letter">A</span>
                <span class="logo-letter">K</span>
            </div>
        </a>
        <div class="hamburger"><div class="bar"></div><div class="bar"></div><div class="bar"></div></div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="qualifications.php" class="nav-link">Qualifications</a></li>
            <li><a href="projects.php" class="nav-link">Projects</a></li>
            <li><a href="internships.php" class="nav-link active">Internships</a></li>
            <li><a href="resume.php" class="nav-link">Resume</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
        </ul>
        <div class="theme-toggle"><i class="fas fa-moon"></i></div>
    </div>
</nav>

<section class="page-header">
    <h1>Internship <span>Experience</span></h1>
    <p>My professional journey as an intern</p>
</section>

<section class="section">
    <div class="internships-grid">
        <?php foreach($internships as $internship): ?>
            <div class="internship-card reveal">
                <div class="internship-image">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="internship-content">
                    <h3><?php echo htmlspecialchars($internship['title']); ?></h3>
                    <div class="internship-company">
                        <i class="fas fa-building"></i> <?php echo htmlspecialchars($internship['company']); ?>
                    </div>
                    <div class="internship-date">
                        <i class="far fa-calendar-alt"></i> 
                        <?php echo date('M Y', strtotime($internship['start_date'])); ?> - 
                        <?php echo $internship['end_date'] ? date('M Y', strtotime($internship['end_date'])) : 'Present'; ?>
                    </div>
                    <p class="internship-description"><?php echo htmlspecialchars($internship['description']); ?></p>
                    <?php if($internship['skills_learned']): ?>
                        <div class="internship-skills">
                            <?php 
                            $skillsLearned = explode(',', $internship['skills_learned']);
                            foreach($skillsLearned as $skill): ?>
                                <span class="tech-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer class="footer">
    <p>&copy; 2026 ASHWINI. All rights reserved.</p>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>