<?php include_once 'header.php'; ?>
<?php


// Mood-based games mapping
$moodGames = [
    'happy' => [
        [
            'title' => 'Flappy Bird',
            'description' => 'Navigate through pipes without hitting them',
            'image' => 'flappy.jpg',
            'link' => 'flappybird.php',
            'color' => 'primary'
        ],
        [
            'title' => 'Snake Game',
            'description' => 'Grow your snake by eating food without hitting walls',
            'image' => 'snake.jpg',
            'link' => 'snake.php',
            'color' => 'secondary'
        ]
    ],
    'sad' => [
        [
            'title' => 'Snake Game',
            'description' => 'Grow your snake by eating food without hitting walls',
            'image' => 'snake.jpg',
            'link' => 'snake.php',
            'color' => 'primary'
        ],
        [
            'title' => 'Flappy Bird',
            'description' => 'Navigate through pipes without hitting them',
            'image' => 'flappy.jpg',
            'link' => 'flappybird.php',
            'color' => 'secondary'
        ]
    ],
    'angry' => [
        [
            'title' => 'Bubble Shooter',
            'description' => 'Pop bubbles by matching colors',
            'image' => 'bubble.jpg',
            'link' => 'bubble.php',
            'color' => 'primary'
        ],
        [
            'title' => 'Car Racing',
            'description' => 'Race against other cars without crashing',
            'image' => 'racing.jpg',
            'link' => 'racing.php',
            'color' => 'secondary'
        ]
    ],
    'bored' => [
        [
            'title' => '2048 Puzzle',
            'description' => 'Combine tiles to reach 2048',
            'image' => '2048.jpg',
            'link' => '2048.php',
            'color' => 'primary'
        ],
        [
            'title' => 'Minesweeper',
            'description' => 'Find all mines without detonating any',
            'image' => 'minesweeper.jpg',
            'link' => 'minesweeper.php',
            'color' => 'secondary'
        ]
    ],
    'romantic' => [
        [
            'title' => 'Pong',
            'description' => 'Classic paddle and ball game',
            'image' => 'pong.jpg',
            'link' => 'pong.php',
            'color' => 'primary'
        ],
        [
            'title' => 'Brick Breaker',
            'description' => 'Break all bricks with your ball',
            'image' => 'brick.jpg',
            'link' => 'brick.php',
            'color' => 'secondary'
        ]
    ]
];

// Get user mood (default: happy)
$userMood = strtolower($_SESSION['mood'] ?? 'happy');
$games = $moodGames[$userMood] ?? $moodGames['happy'];

// All games for the games page
$allGames = [];
foreach ($moodGames as $mood => $gameList) {
    foreach ($gameList as $game) {
        if (!in_array($game, $allGames)) {
            $allGames[] = $game;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - MoodBuddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #06b6d4;
            --secondary-color: #ec4899;
            --primary-gradient: linear-gradient(135deg, #06b6d4 0%, #ec4899 100%);
            --metallic-shine: linear-gradient(45deg, #06b6d4, #0891b2, #ec4899, #db2777);
            --light-bg: #ffffff;
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-primary: #1f2937;
            --text-secondary: #4b5563;
            --border-light: rgba(6, 182, 212, 0.2);
            --glow-pink: rgba(236, 72, 153, 0.4);
            --glow-blue: rgba(6, 182, 212, 0.4);
        }


        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        /* Enhanced section titles with metallic underline */
        .section-title {
            font-family: 'Orbitron', monospace;
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--metallic-shine);
            background-size: 300% 300%;
            border-radius: 2px;
            box-shadow: 0 0 15px var(--glow-blue);
            animation: shimmer 2s ease infinite;
        }

        /* Card Grid */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Enhanced cards with metallic borders and glow effects */
        .futuristic-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(6, 182, 212, 0.1);
            display: flex;
            flex-direction: column;
        }

        .futuristic-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 20px;
            padding: 2px;
            background: var(--primary-gradient);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            z-index: -1;
        }

        .futuristic-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px var(--glow-pink);
        }

        .card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 1rem;
        }

        .card-title {
            font-family: 'Orbitron', monospace;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .card-description {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        /* Enhanced buttons with metallic gradient and glow */
        .futuristic-btn {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 25px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .futuristic-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .futuristic-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px var(--glow-blue);
            filter: brightness(1.1);
        }

        .futuristic-btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--primary-gradient);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #ec4899, #db2777);
        }

        /* Mood indicator */
        .mood-indicator {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            background: var(--primary-gradient);
            color: white;
            font-weight: 600;
            margin-bottom: 2rem;
        }

        /* Floating objects for background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .floating-object {
            position: absolute;
            opacity: 0.3;
            animation: float 20s infinite linear;
            filter: drop-shadow(0 0 10px var(--glow-blue));
        }

        @keyframes float {
            0% { 
                transform: translateY(0px) rotate(0deg); 
                filter: drop-shadow(0 0 10px var(--glow-blue));
            }
            25% { 
                transform: translateY(-20px) rotate(90deg); 
                filter: drop-shadow(0 0 15px var(--glow-pink));
            }
            50% { 
                transform: translateY(0px) rotate(180deg); 
                filter: drop-shadow(0 0 20px var(--glow-blue));
            }
            75% { 
                transform: translateY(20px) rotate(270deg); 
                filter: drop-shadow(0 0 15px var(--glow-pink));
            }
            100% { 
                transform: translateY(0px) rotate(360deg); 
                filter: drop-shadow(0 0 10px var(--glow-blue));
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-container {
                padding: 1rem;
            }
            
            .nav-menu {
                display: none;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Main Content -->
    <main class="main-content">
        <h2 class="section-title">Games Collection</h2>
        
        <div class="mood-indicator">
            <i class="fas fa-smile"></i> Recommended for your <?php echo ucfirst($userMood); ?> mood
        </div>
        
        <h3 style="text-align: center; margin-bottom: 2rem; color: var(--text-secondary);">Recommended Games</h3>
        
        <div class="card-grid">
            <?php foreach($games as $game): ?>
                <div class="futuristic-card">
                    <img src="https://placehold.co/600x400/<?php echo $game['color'] == 'primary' ? '06b6d4' : 'ec4899'; ?>/ffffff?text=<?php echo urlencode($game['title']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="card-image">
                    <h3 class="card-title"><?php echo htmlspecialchars($game['title']); ?></h3>
                    <p class="card-description"><?php echo htmlspecialchars($game['description']); ?></p>
                    <a href="games/<?php echo htmlspecialchars($game['link']); ?>" class="futuristic-btn <?php echo $game['color'] == 'primary' ? 'btn-primary' : 'btn-secondary'; ?>">
                        <i class="fas fa-play"></i> Play Now
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <h3 style="text-align: center; margin-bottom: 2rem; color: var(--text-secondary);">All Games</h3>
        
        <div class="card-grid">
            <?php foreach($allGames as $game): ?>
                <div class="futuristic-card">
                    <img src="https://placehold.co/600x400/<?php echo $game['color'] == 'primary' ? '06b6d4' : 'ec4899'; ?>/ffffff?text=<?php echo urlencode($game['title']); ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="card-image">
                    <h3 class="card-title"><?php echo htmlspecialchars($game['title']); ?></h3>
                    <p class="card-description"><?php echo htmlspecialchars($game['description']); ?></p>
                    <a href="games/<?php echo htmlspecialchars($game['link']); ?>" class="futuristic-btn <?php echo $game['color'] == 'primary' ? 'btn-primary' : 'btn-secondary'; ?>">
                        <i class="fas fa-play"></i> Play Now
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
     <!-- Modern Futuristic Footer -->
     <footer class="futuristic-footer fade-in">
        <div class="footer-container">
            <div class="footer-grid">
                <!-- About Section -->
                <div class="footer-section">
                    <h3><i class="fas fa-heart"></i> About MoodBuddy</h3>
                    <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem;">
                        MoodBuddy 2027 is your AI-powered companion for personalized mood-based recommendations. 
                        Discover products, music, quotes, and experiences tailored to your emotional state.
                    </p>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-icon" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-icon" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-icon" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-icon" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3><i class="fas fa-link"></i> Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="about.html"><i class="fas fa-info-circle"></i> About Us</a></li>
                        <li><a href="shop.html"><i class="fas fa-shopping-bag"></i> Shop</a></li>
                        <li><a href="music.html"><i class="fas fa-music"></i> Music Library</a></li>
                        <li><a href="quotes.html"><i class="fas fa-quote-right"></i> Inspirational Quotes</a></li>
                        <li><a href="memes.html"><i class="fas fa-smile"></i> Mood Memes</a></li>
                        <li><a href="games.html"><i class="fas fa-gamepad"></i> Interactive Games</a></li>
                    </ul>
                </div>

                <!-- Support & Services -->
                <div class="footer-section">
                    <h3><i class="fas fa-headset"></i> Support & Services</h3>
                    <ul class="footer-links">
                        <li><a href="contact.html"><i class="fas fa-phone"></i> Contact Support</a></li>
                        <li><a href="faq.html"><i class="fas fa-question-circle"></i> FAQ</a></li>
                        <li><a href="help.html"><i class="fas fa-life-ring"></i> Help Center</a></li>
                        <li><a href="api.html"><i class="fas fa-code"></i> API Documentation</a></li>
                        <li><a href="feedback.html"><i class="fas fa-comment"></i> Send Feedback</a></li>
                        <li><a href="community.html"><i class="fas fa-users"></i> Community</a></li>
                        <li><a href="blog.html"><i class="fas fa-blog"></i> Blog</a></li>
                    </ul>
                </div>

                <!-- Newsletter Subscription -->
                <div class="footer-section">
                    <div class="newsletter-section">
                        <h3><i class="fas fa-envelope"></i> Stay Updated</h3>
                        <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                            Subscribe to our newsletter for the latest mood-based recommendations and AI insights.
                        </p>
                        <form class="newsletter-form" action="#" method="POST">
                            <input 
                                type="email" 
                                class="newsletter-input" 
                                placeholder="maha@gmail.com"
                                required
                            > <br>
                            <button type="submit" class="newsletter-btn">
                                <i class="fas fa-paper-plane"></i> Subscribe
                            </button>
                        </form>
                        <p style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 0.5rem;">
                            <i class="fas fa-shield-alt"></i> We respect your privacy. Unsubscribe anytime.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="footer-logo">MoodBuddy</div>
                <div class="footer-copyright">
                    © 2025 MoodBuddy. All rights reserved by <span >Maha Kanwal</span>
                </div>
                <ul class="footer-links-bottom">
                    <li><a href="privacy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms of Service</a></li>
                    <li><a href="cookies.html">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
                </footer>
    <script>
        // Simple hover effect for cards
        document.querySelectorAll('.futuristic-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-10px)';
                card.style.boxShadow = '0 20px 40px var(--glow-pink)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = '0 8px 30px rgba(6, 182, 212, 0.1)';
            });
        });
    </script>
</body>
</html>