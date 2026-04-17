<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

$qualifications = $conn->query("SELECT * FROM qualifications ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);
$skills = $conn->query("SELECT * FROM skills ORDER BY display_order")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASHWINI | Qualifications</title>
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

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 10rem 2rem 4rem;
            background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 159, 67, 0.05));
        }

        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .page-header span {
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .page-header p {
            color: var(--gray);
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

        /* 3D Flying Education Cards */
        .education-3d-container {
            max-width: 1200px;
            margin: 0 auto;
            perspective: 1000px;
        }

        .education-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .education-card {
            position: relative;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
            animation: flyIn 0.8s ease forwards;
            opacity: 0;
        }

        @keyframes flyIn {
            0% {
                opacity: 0;
                transform: translateX(-100px) rotateY(-30deg);
            }
            100% {
                opacity: 1;
                transform: translateX(0) rotateY(0deg);
            }
        }

        /* Staggered fly-in animations */
        .education-card:nth-child(1) { animation-delay: 0s; }
        .education-card:nth-child(2) { animation-delay: 0.2s; }
        .education-card:nth-child(3) { animation-delay: 0.4s; }
        .education-card:nth-child(4) { animation-delay: 0.6s; }

        /* 3D Hover Effect */
        .education-card:hover {
            transform: translateY(-15px) rotateX(5deg) rotateY(5deg);
            border-color: var(--primary);
            box-shadow: var(--shadow);
        }

        /* Floating animation */
        .education-card {
            animation: flyIn 0.8s ease forwards, float3d 4s ease-in-out infinite;
            animation-delay: 0s, 0.5s;
        }

        @keyframes float3d {
            0%, 100% {
                transform: translateY(0px) rotateX(0deg);
            }
            50% {
                transform: translateY(-10px) rotateX(2deg);
            }
        }

        /* Card Header */
        .education-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .education-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            transition: all 0.3s ease;
        }

        .education-card:hover .education-icon {
            transform: rotateY(180deg);
            box-shadow: 0 0 20px rgba(255,107,107,0.5);
        }

        .education-degree {
            flex: 1;
        }

        .education-degree h3 {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 0.3rem;
        }

        .education-year {
            font-size: 0.85rem;
            color: var(--gray);
            display: inline-block;
            padding: 0.2rem 0.8rem;
            background: rgba(255,107,107,0.15);
            border-radius: 20px;
        }

        /* Card Body */
        .education-body {
            margin-bottom: 1rem;
        }

        .education-institution {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .education-institution i {
            color: var(--primary);
        }

        .education-description {
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        /* Percentage Badge */
        .percentage-badge {
            display: inline-block;
            padding: 0.3rem 1rem;
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        /* Card Glow Effect */
        .education-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s ease;
            border-radius: 20px;
            pointer-events: none;
        }

        .education-card:hover::before {
            left: 100%;
        }

        /* Skills Section - Moving Animated Tags */
        .skills-moving-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .skills-moving {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.2rem;
        }

        .moving-skill {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.8rem 1.8rem;
            background: linear-gradient(135deg, rgba(255,107,107,0.1), rgba(255,159,67,0.05));
            border: 1px solid var(--border);
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: floatMove 3s ease-in-out infinite;
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 0.5s ease forwards, floatMove 3s ease-in-out infinite;
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatMove {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .moving-skill:nth-child(1) { animation-delay: 0s, 0.5s; }
        .moving-skill:nth-child(2) { animation-delay: 0.1s, 0.7s; }
        .moving-skill:nth-child(3) { animation-delay: 0.2s, 0.9s; }
        .moving-skill:nth-child(4) { animation-delay: 0.3s, 1.1s; }
        .moving-skill:nth-child(5) { animation-delay: 0.4s, 1.3s; }
        .moving-skill:nth-child(6) { animation-delay: 0.5s, 1.5s; }
        .moving-skill:nth-child(7) { animation-delay: 0.6s, 1.7s; }
        .moving-skill:nth-child(8) { animation-delay: 0.7s, 1.9s; }

        .moving-skill i {
            font-size: 1.2rem;
            transition: all 0.3s ease;
            animation: gentlePulse 2s infinite;
        }

        .moving-skill span {
            font-size: 1rem;
            font-weight: 500;
        }

        .moving-skill:hover {
            background: linear-gradient(135deg, #ff6b6b, #ff9f43);
            transform: translateY(-5px) scale(1.05);
            border-color: transparent;
            box-shadow: 0 10px 25px rgba(255,107,107,0.3);
        }

        .moving-skill:hover i {
            animation: rotateIcon 0.5s ease;
        }

        @keyframes rotateIcon {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .moving-skill:hover span {
            animation: shakeText 0.3s ease;
        }

        @keyframes shakeText {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        .moving-skill:hover i,
        .moving-skill:hover span {
            color: white;
        }

        @keyframes gentlePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border);
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 968px) {
            .section-title { font-size: 2rem; }
            .education-grid { grid-template-columns: 1fr; }
            .moving-skill { padding: 0.6rem 1.4rem; }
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
            
            .skills-moving { gap: 0.8rem; }
            .moving-skill { padding: 0.5rem 1.2rem; }
            .education-card { padding: 1.5rem; }
            .education-icon { width: 45px; height: 45px; font-size: 1.3rem; }
            .education-degree h3 { font-size: 1.1rem; }
        }

        @media (max-width: 480px) {
            .section { padding: 3rem 1rem; }
            .page-header { padding: 8rem 1rem 3rem; }
            .page-header h1 { font-size: 2rem; }
            .skills-moving { gap: 0.6rem; }
            .moving-skill { padding: 0.4rem 1rem; }
            .moving-skill i { font-size: 0.8rem; }
            .moving-skill span { font-size: 0.75rem; }
        }
    </style>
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
            <li><a href="qualifications.php" class="nav-link active">Qualifications</a></li>
            <li><a href="projects.php" class="nav-link">Projects</a></li>
            <li><a href="internships.php" class="nav-link">Internships</a></li>
            <li><a href="resume.php" class="nav-link">Resume</a></li>
            <li><a href="contact.php" class="nav-link">Contact</a></li>
        </ul>
        <div class="theme-toggle"><i class="fas fa-moon"></i></div>
    </div>
</nav>

<section class="page-header">
    <h1>My <span>Qualifications</span></h1>
    <p>Education & Skills</p>
</section>

<!-- Education Section - 3D Flying Cards -->
<section class="section">
    <h2 class="section-title">Education</h2>
    <div class="education-3d-container">
        <div class="education-grid">
            <?php foreach($qualifications as $qual): ?>
                <div class="education-card">
                    <div class="education-header">
                        <div class="education-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="education-degree">
                            <h3><?php echo htmlspecialchars($qual['degree']); ?></h3>
                            <span class="education-year"><?php echo htmlspecialchars($qual['year']); ?></span>
                        </div>
                    </div>
                    <div class="education-body">
                        <div class="education-institution">
                            <i class="fas fa-university"></i>
                            <span><?php echo htmlspecialchars($qual['institution']); ?></span>
                        </div>
                        <p class="education-description"><?php echo htmlspecialchars($qual['description']); ?></p>
                        <?php if($qual['percentage']): ?>
                            <div class="percentage-badge">
                                <i class="fas fa-star"></i> <?php echo $qual['percentage']; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Skills Section - Moving Animated Tags -->
<section id="skills" class="section">
    <h2 class="section-title">My <span>Expertise</span></h2>
    <div class="skills-moving-container">
        <div class="skills-moving">
            <?php 
            $skills_data = [
                ['name' => 'HTML5', 'icon' => 'fab fa-html5'],
                ['name' => 'CSS3', 'icon' => 'fab fa-css3-alt'],
                ['name' => 'JavaScript', 'icon' => 'fab fa-js'],
                ['name' => 'React.js', 'icon' => 'fab fa-react'],
                ['name' => 'PHP', 'icon' => 'fab fa-php'],
                ['name' => 'MySQL', 'icon' => 'fas fa-database'],
                ['name' => 'Python', 'icon' => 'fab fa-python'],
                ['name' => 'Node.js', 'icon' => 'fab fa-node-js'],
            ];
            
            foreach($skills_data as $skill): ?>
                <div class="moving-skill">
                    <i class="<?php echo $skill['icon']; ?>"></i>
                    <span><?php echo $skill['name']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer class="footer">
    <p>&copy; 2026 ASHWINI. All rights reserved.</p>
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