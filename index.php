<?php
require_once 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Create tables if they don't exist
function createTablesIfNotExist($conn) {
    $conn->exec("CREATE TABLE IF NOT EXISTS skills (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(50) NOT NULL,
        percentage INT NOT NULL,
        display_order INT DEFAULT 0
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS projects (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(100) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        tech_stack TEXT,
        github_link VARCHAR(255),
        live_link VARCHAR(255),
        category VARCHAR(50),
        featured BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS internships (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(100) NOT NULL,
        company VARCHAR(100) NOT NULL,
        description TEXT,
        image VARCHAR(255),
        start_date DATE,
        end_date DATE,
        skills_learned TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $conn->exec("CREATE TABLE IF NOT EXISTS qualifications (
        id INT PRIMARY KEY AUTO_INCREMENT,
        degree VARCHAR(100) NOT NULL,
        institution VARCHAR(100) NOT NULL,
        year VARCHAR(20),
        percentage VARCHAR(20),
        description TEXT,
        display_order INT DEFAULT 0
    )");
    
    $stmt = $conn->query("SELECT COUNT(*) FROM skills");
    if ($stmt->fetchColumn() == 0) {
        $conn->exec("INSERT INTO skills (name, percentage, display_order) VALUES
            ('HTML5', 90, 1),
            ('CSS3', 85, 2),
            ('JavaScript', 88, 3),
            ('React.js', 85, 4),
            ('PHP', 82, 5),
            ('MySQL', 80, 6)");
    }
    
    $stmt = $conn->query("SELECT COUNT(*) FROM projects");
    if ($stmt->fetchColumn() == 0) {
        $conn->exec("INSERT INTO projects (title, description, tech_stack, category, featured) VALUES
            ('AI Image Generator', 'Generate stunning images using artificial intelligence', 'React,Python,TensorFlow', 'AI', 1),
            ('EcoTrack App', 'Track your carbon footprint and save the planet', 'Flutter,Firebase,Node.js', 'Mobile', 1),
            ('Portfolio 2025', 'Modern portfolio with 3D animations', 'Three.js,GSAP,React', 'Web', 1)");
    }
    
    $stmt = $conn->query("SELECT COUNT(*) FROM qualifications");
    if ($stmt->fetchColumn() == 0) {
        $conn->exec("INSERT INTO qualifications (degree, institution, year, percentage, description, display_order) VALUES
            ('Post Graduation(MCA)', 'Shree Devi Institute of Technology', '2024', '85%', 'Specialized in Web Development and Database Management.', 1),
            ('Graduation(BCA)', 'Government First Grade College For Women', '2021-2024', '88%', 'Science stream with Computer Science as major.', 2),
            ('Higher Secondary(PUC)', 'Dandathirtha PU College', '2019-2021', '88%', 'Commerce stream with Computer Science as major.', 3),
            ('Secondary School(SSLC)', 'Mangala English Medium School Mangalore', '2018-2019', '60%', 'Completed with distinction.', 4)");
    }
}

try {
    createTablesIfNotExist($conn);
} catch (Exception $e) {}

$skills = $conn->query("SELECT * FROM skills ORDER BY display_order LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
$projects = $conn->query("SELECT * FROM projects WHERE featured = 1 ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$internships = $conn->query("SELECT * FROM internships ORDER BY start_date DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
$qualifications = $conn->query("SELECT * FROM qualifications ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);

$personal_info = [
    'name' => 'ASHWINI',
    'title' => 'Creative Developer & Designer',
    'bio' => 'Transforming ideas into extraordinary digital experiences',
    'email' => 'ashwinidevadiga851@gmail.com',
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASHWINI | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff6b6b;
            --primary-dark: #ff4757;
            --secondary: #ff9f43;
            --tertiary: #feca57;
            --dark: #0a0a0a;
            --dark-card: #111111;
            --light: #ffffff;
            --gray: #a0a0a0;
            --card-bg: rgba(255, 255, 255, 0.03);
            --border: rgba(255, 255, 255, 0.08);
            --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --glow: 0 0 40px rgba(255, 107, 107, 0.4);
            --gradient-1: linear-gradient(135deg, #ff6b6b, #ff9f43, #feca57);
            --gradient-2: linear-gradient(135deg, #ff9f43, #ff6b6b);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--dark);
            color: var(--light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(255, 107, 107, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(255, 159, 67, 0.15) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 70px;
            border: 1px solid var(--border);
            padding: 0.8rem 2rem;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            top: 10px;
            background: rgba(10, 10, 10, 0.95);
            box-shadow: var(--shadow);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-3d {
            display: flex;
            gap: 0.2rem;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .logo-letter {
            display: inline-block;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: bounceLetter 2s ease infinite;
        }

        @keyframes bounceLetter {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link {
            text-decoration: none;
            color: var(--gray);
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gradient-1);
            transition: width 0.3s ease;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            width: 100%;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--light);
        }

        .theme-toggle {
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--card-bg);
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .theme-toggle:hover {
            background: var(--primary);
            transform: rotate(15deg);
        }

        .hamburger {
            display: none;
            cursor: pointer;
        }

        .bar {
            width: 25px;
            height: 3px;
            background: var(--light);
            margin: 5px 0;
            transition: all 0.3s ease;
        }

        /* Hero Section with Image */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8rem 5% 4rem;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-content {
            text-align: left;
        }

        .hero-badge {
            display: inline-flex;
            padding: 0.5rem 1.2rem;
            background: rgba(255, 107, 107, 0.15);
            border: 1px solid var(--primary);
            border-radius: 50px;
            font-size: 0.85rem;
            margin-bottom: 2rem;
            animation: glowPulse 2s infinite;
        }

        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.4); }
            50% { box-shadow: 0 0 0 10px rgba(255, 107, 107, 0); }
        }

        .hero-title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .gradient-text {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% 200%;
            animation: gradientShift 3s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .typed-text {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            min-height: 60px;
        }

        .cursor {
            display: inline-block;
            width: 3px;
            background: var(--primary);
            animation: blink 1s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        .hero-description {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 2rem;
        }

        /* Hero Image */
        .hero-image {
            position: relative;
            animation: floatImage 4s ease-in-out infinite;
        }

        @keyframes floatImage {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .hero-image img {
            width: 100%;
            max-width: 400px;
            border-radius: 30px;
            box-shadow: var(--shadow);
            border: 3px solid var(--primary);
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 100%;
            height: 100%;
            border: 2px solid var(--primary);
            border-radius: 30px;
            z-index: -1;
            animation: borderPulse 2s infinite;
        }

        @keyframes borderPulse {
            0%, 100% { opacity: 0.5; transform: translate(0, 0); }
            50% { opacity: 1; transform: translate(10px, 10px); }
        }

        .floating-badge {
            position: absolute;
            bottom: 20px;
            right: -20px;
            background: var(--gradient-1);
            padding: 0.8rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            animation: float 3s ease infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--gradient-1);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--glow);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--light);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .btn-group {
            display: flex;
            gap: 1.2rem;
            justify-content: flex-start;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            justify-content: flex-start;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--card-bg);
            color: var(--light);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid var(--border);
        }

        .social-links a:hover {
            transform: translateY(-3px) rotate(360deg);
            background: var(--primary);
        }

        /* Sections */
        .section {
            padding: 5rem 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--gradient-1);
            border-radius: 4px;
        }

        /* Skills Grid */
        .skills-grid-simple {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .skill-card-simple {
            position: relative;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem 1rem;
            text-align: center;
            transition: all 0.4s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .skill-icon {
            margin-bottom: 1rem;
        }

        .skill-icon i {
            font-size: 3rem;
            transition: all 0.3s ease;
        }

        .skill-card-simple h3 {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .skill-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            transition: height 0.3s ease;
            z-index: -1;
        }

        .skill-card-simple:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
        }

        .skill-card-simple:hover .skill-overlay {
            height: 100%;
        }

        .skill-card-simple:hover i,
        .skill-card-simple:hover h3 {
            color: white;
            position: relative;
            z-index: 1;
        }

        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .project-card {
            background: var(--dark-card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .project-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        .project-image {
            height: 220px;
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .project-image i {
            font-size: 4rem;
            color: white;
        }

        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .project-card:hover .project-overlay {
            opacity: 1;
        }

        .project-link {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            transform: scale(0);
        }

        .project-card:hover .project-link {
            transform: scale(1);
        }

        .project-link:hover {
            transform: scale(1.2);
            background: var(--secondary);
        }

        .project-info {
            padding: 1.5rem;
        }

        .project-info h3 {
            margin-bottom: 0.5rem;
        }

        .project-info p {
            color: var(--gray);
            margin-bottom: 1rem;
        }

        .project-tech {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .tech-tag {
            padding: 0.3rem 0.9rem;
            background: rgba(255, 107, 107, 0.15);
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--primary);
            display: inline-block;
            margin: 0.2rem;
        }

        .view-all {
            text-align: center;
            margin-top: 3rem;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border);
            color: var(--gray);
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 968px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }
            .hero-content { text-align: center; }
            .btn-group { justify-content: center; }
            .social-links { justify-content: center; }
            .hero-title { font-size: 2.5rem; }
            .section-title { font-size: 2rem; }
        }

        @media (max-width: 768px) {
            .navbar { top: 10px; padding: 0.8rem 1.5rem; border-radius: 40px; }
            .hamburger { display: block; }
            
            .nav-menu {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                background: var(--dark-card);
                flex-direction: column;
                align-items: center;
                padding: 2rem;
                transition: all 0.3s ease;
                border-radius: 20px;
                gap: 1rem;
            }
            .nav-menu.active { left: 0; }
            
            .projects-grid { grid-template-columns: 1fr; }
            .skills-grid-simple { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; }
            .skill-card-simple { padding: 1.5rem 0.5rem; }
            .skill-icon i { font-size: 2rem; }
        }

        @media (max-width: 480px) {
            .hero-title { font-size: 2rem; }
            .typed-text { font-size: 1rem; }
            .section { padding: 3rem 1rem; }
            .hero { padding: 6rem 1rem 3rem; }
            .hero-image img { max-width: 280px; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">
            <div class="logo-3d">
                <span class="logo-letter">A</span>
            </div>
        </a>
        <div class="hamburger">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link active">Home</a></li>
            <li><a href="about.php" class="nav-link">About</a></li>
            <li><a href="qualifications.php" class="nav-link">Qualifications</a></li>
            <li><a href="projects.php" class="nav-link">Projects</a></li>
            <li><a href="internships.php" class="nav-link">Internships</a></li>
            <li><a href="resume.php" class="nav-link">Resume</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
        </ul>
        <div class="theme-toggle">
            <i class="fas fa-moon"></i>
        </div>
    </div>
</nav>

<!-- Hero Section with Image -->
<section class="hero">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">✨ Welcome to my creative universe</div>
            <h1 class="hero-title">
                I'm <span class="gradient-text"><?php echo htmlspecialchars($personal_info['name']); ?></span>
            </h1>
            <div class="typed-text"></div>
            <p class="hero-description"><?php echo htmlspecialchars($personal_info['bio']); ?></p>
            
            <div class="btn-group">
                <a href="projects.php" class="btn btn-primary">
                    <i class="fas fa-arrow-right"></i> Explore My Work
                </a>
                <a href="resume.php" class="btn btn-outline">
                    <i class="fas fa-download"></i> Download CV
                </a>
            </div>
            
            <div class="social-links">
                <a href="https://github.com/ashwini" target="_blank"><i class="fab fa-github"></i></a>
                <a href="https://linkedin.com/in/Ashwini devadiga" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&h=400&fit=crop" alt="Profile">
            <div class="floating-badge">
                <i class="fas fa-code"></i> 3+ Years Experience
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="section">
    <h2 class="section-title">My <span>Expertise</span></h2>
    <div class="skills-grid-simple">
        <?php 
        $skills_data = [
            ['name' => 'HTML5', 'icon' => 'fab fa-html5', 'color' => '#E34F26'],
            ['name' => 'CSS3', 'icon' => 'fab fa-css3-alt', 'color' => '#1572B6'],
            ['name' => 'JavaScript', 'icon' => 'fab fa-js', 'color' => '#F7DF1E'],
            ['name' => 'React.js', 'icon' => 'fab fa-react', 'color' => '#61DAFB'],
            ['name' => 'PHP', 'icon' => 'fab fa-php', 'color' => '#777BB4'],
            ['name' => 'MySQL', 'icon' => 'fas fa-database', 'color' => '#4479A1'],
            ['name' => 'Python', 'icon' => 'fab fa-python', 'color' => '#3776AB'],
            ['name' => 'Node.js', 'icon' => 'fab fa-node-js', 'color' => '#339933'],
        ];
        
        foreach($skills_data as $skill): ?>
            <div class="skill-card-simple reveal">
                <div class="skill-icon">
                    <i class="<?php echo $skill['icon']; ?>" style="color: <?php echo $skill['color']; ?>"></i>
                </div>
                <h3><?php echo $skill['name']; ?></h3>
                <div class="skill-overlay"></div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Projects Section -->
<section id="projects" class="section">
    <h2 class="section-title">Featured <span>Projects</span></h2>
    <div class="projects-grid">
        <?php foreach($projects as $project): ?>
            <div class="project-card reveal">
                <div class="project-image">
                    <i class="fas fa-magic"></i>
                    <div class="project-overlay">
                        <a href="#" class="project-link"><i class="fab fa-github"></i></a>
                        <a href="#" class="project-link"><i class="fas fa-external-link-alt"></i></a>
                    </div>
                </div>
                <div class="project-info">
                    <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 80)) . '...'; ?></p>
                    <div class="project-tech">
                        <?php 
                        $techStack = explode(',', $project['tech_stack']);
                        foreach(array_slice($techStack, 0, 3) as $tech): ?>
                            <span class="tech-tag"><?php echo htmlspecialchars(trim($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="view-all">
        <a href="projects.php" class="btn btn-outline">View All Projects →</a>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2026 <?php echo htmlspecialchars($personal_info['name']); ?>. Crafted with <i class="fas fa-heart" style="color: #ff6b6b;"></i> using PHP & MySQL</p>
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Mobile menu toggle
document.querySelector('.hamburger')?.addEventListener('click', function() {
    document.querySelector('.nav-menu').classList.toggle('active');
});

// Typing animation
const typedTextElement = document.querySelector('.typed-text');
if (typedTextElement) {
    const phrases = ['Creative Developer', 'UI/UX Designer', 'Problem Solver', 'Innovation Seeker'];
    let phraseIndex = 0, charIndex = 0, isDeleting = false, currentText = '';
    function type() {
        const currentPhrase = phrases[phraseIndex];
        if (isDeleting) currentText = currentPhrase.substring(0, charIndex - 1), charIndex--;
        else currentText = currentPhrase.substring(0, charIndex + 1), charIndex++;
        typedTextElement.innerHTML = currentText + '<span class="cursor">|</span>';
        if (!isDeleting && charIndex === currentPhrase.length) isDeleting = true, setTimeout(type, 2000);
        else if (isDeleting && charIndex === 0) isDeleting = false, phraseIndex = (phraseIndex + 1) % phrases.length, setTimeout(type, 500);
        else setTimeout(type, isDeleting ? 50 : 100);
    }
    type();
}

// Scroll reveal animation
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Dark mode toggle
let isDark = true;
document.querySelector('.theme-toggle')?.addEventListener('click', () => {
    if (isDark) {
        document.documentElement.style.setProperty('--dark', '#f8fafc');
        document.documentElement.style.setProperty('--dark-card', '#ffffff');
        document.documentElement.style.setProperty('--light', '#0f172a');
        document.documentElement.style.setProperty('--gray', '#475569');
        document.querySelector('.theme-toggle i').className = 'fas fa-sun';
    } else {
        document.documentElement.style.setProperty('--dark', '#0a0a0a');
        document.documentElement.style.setProperty('--dark-card', '#111111');
        document.documentElement.style.setProperty('--light', '#ffffff');
        document.documentElement.style.setProperty('--gray', '#a0a0a0');
        document.querySelector('.theme-toggle i').className = 'fas fa-moon';
    }
    isDark = !isDark;
});
</script>

</body>
</html>