<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

$projects = $conn->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASHWINI | Projects</title>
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
            </div>
        </a>
        <div class="hamburger"><div class="bar"></div><div class="bar"></div><div class="bar"></div></div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="qualifications.php" class="nav-link">Qualifications</a></li>
            <li><a href="projects.php" class="nav-link active">Projects</a></li>
            <li><a href="internships.php" class="nav-link">Internships</a></li>
            <li><a href="resume.php" class="nav-link">Resume</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
        </ul>
        <div class="theme-toggle"><i class="fas fa-moon"></i></div>
    </div>
</nav>

<section class="page-header">
    <h1>My <span>Projects</span></h1>
    <p>Here are some of my recent works</p>
</section>

<section class="section">
    <div class="projects-grid">
        <?php foreach($projects as $project): ?>
            <div class="project-card reveal">
                <div class="project-image">
                    <i class="fas fa-magic"></i>
                    <div class="project-overlay">
                        <?php if($project['github_link'] && $project['github_link'] != '#'): ?>
                            <a href="<?php echo $project['github_link']; ?>" class="project-link" target="_blank"><i class="fab fa-github"></i></a>
                        <?php endif; ?>
                        <?php if($project['live_link'] && $project['live_link'] != '#'): ?>
                            <a href="<?php echo $project['live_link']; ?>" class="project-link" target="_blank"><i class="fas fa-external-link-alt"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="project-info">
                    <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)) . '...'; ?></p>
                    <div class="project-tech">
                        <?php 
                        $techStack = explode(',', $project['tech_stack']);
                        foreach($techStack as $tech): ?>
                            <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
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