
<?php include_once 'header.php'; ?>
    <!-- Hero Section -->
    <section class="hero-section">
        <h1 class="hero-title">Your <?= ucfirst($mood) ?> Mood Journey</h1>
        <p class="hero-subtitle">Discover personalized recommendations crafted by AI for your current vibe</p>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Products Section -->
        <section class="fade-in">
        <h2 class="section-title">Curated Products</h2>
        
        <div class="carousel-container">
            <div class="carousel-track" id="carouselTrack">
                <?php foreach($products as $product): ?>
                    <div class="futuristic-card">
                        <img src="admin/uploads/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="card-image">
                        <h3 class="card-title"><?= $product['title'] ?></h3>
                        <div class="card-price">$<?= isset($product['price']) ? $product['price'] : '99.99' ?></div>
                        <div class="card-hover-overlay">
                            <a href="single_product.php?id=<?= $product['id'] ?>" class="futuristic-btn">
                                <i class="fas fa-eye"></i> Details
                            </a>
                            <button class="futuristic-btn-secondary" onclick="addToCart(<?= $product['id'] ?>)">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="carousel-nav">
                <button class="carousel-btn" id="prevBtn">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-btn" id="nextBtn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="carousel-indicators" id="carouselIndicators">
                <!-- Indicators will be added by JavaScript -->
            </div>
        </div>
        </section>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const track = document.getElementById('carouselTrack');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const indicatorsContainer = document.getElementById('carouselIndicators');
            
            const cards = document.querySelectorAll('.futuristic-card');
            const cardCount = cards.length;
            const cardWidth = cards[0].offsetWidth + 20; // Width + gap
            const visibleCards = Math.floor(document.querySelector('.carousel-container').offsetWidth / cardWidth);
            
            let currentPosition = 0;
            let maxPosition = cardCount - visibleCards;
            
            // Create indicators
            for (let i = 0; i <= maxPosition; i++) {
                const indicator = document.createElement('div');
                indicator.classList.add('indicator');
                if (i === 0) indicator.classList.add('active');
                indicator.addEventListener('click', () => {
                    goToPosition(i);
                });
                indicatorsContainer.appendChild(indicator);
            }
            
            // Update button states
            function updateButtonStates() {
                prevBtn.disabled = currentPosition === 0;
                nextBtn.disabled = currentPosition === maxPosition;
                
                // Update indicators
                document.querySelectorAll('.indicator').forEach((ind, index) => {
                    ind.classList.toggle('active', index === currentPosition);
                });
            }
            
            // Go to specific position
            function goToPosition(position) {
                currentPosition = Math.max(0, Math.min(position, maxPosition));
                track.style.transform = `translateX(-${currentPosition * cardWidth}px)`;
                updateButtonStates();
            }
            
            // Next button click
            nextBtn.addEventListener('click', () => {
                goToPosition(currentPosition + 1);
            });
            
            // Previous button click
            prevBtn.addEventListener('click', () => {
                goToPosition(currentPosition - 1);
            });
            
            // Handle window resize
            window.addEventListener('resize', () => {
                const newCardWidth = cards[0].offsetWidth + 20;
                const newVisibleCards = Math.floor(document.querySelector('.carousel-container').offsetWidth / newCardWidth);
                maxPosition = cardCount - newVisibleCards;
                
                // Adjust current position if needed
                if (currentPosition > maxPosition) {
                    currentPosition = maxPosition;
                }
                
                track.style.transform = `translateX(-${currentPosition * newCardWidth}px)`;
                updateButtonStates();
                
                // Recreate indicators if needed
                const currentIndicators = document.querySelectorAll('.indicator').length;
                if (currentIndicators !== maxPosition + 1) {
                    indicatorsContainer.innerHTML = '';
                    for (let i = 0; i <= maxPosition; i++) {
                        const indicator = document.createElement('div');
                        indicator.classList.add('indicator');
                        if (i === currentPosition) indicator.classList.add('active');
                        indicator.addEventListener('click', () => {
                            goToPosition(i);
                        });
                        indicatorsContainer.appendChild(indicator);
                    }
                }
            });
            
            // Initialize button states
            updateButtonStates();
            
            // Auto-advance carousel (optional)
            let autoSlideInterval = setInterval(() => {
                if (currentPosition < maxPosition) {
                    goToPosition(currentPosition + 1);
                } else {
                    goToPosition(0);
                }
            }, 5000);
            
            // Pause auto-slide on hover
            track.addEventListener('mouseenter', () => {
                clearInterval(autoSlideInterval);
            });
            
            track.addEventListener('mouseleave', () => {
                autoSlideInterval = setInterval(() => {
                    if (currentPosition < maxPosition) {
                        goToPosition(currentPosition + 1);
                    } else {
                        goToPosition(0);
                    }
                }, 5000);
            });
        });
        
        // Function to add to cart (placeholder)
        function addToCart(productId) {
            alert('Product ' + productId + ' added to cart!');
            // You can implement your actual cart functionality here
        }
    </script>
        <!-- Songs Section -->
        <section class="fade-in">
            <h2 class="section-title">Mood Soundtrack</h2>
            <div class="card-grid">
            <?php foreach($songs as $song): ?>
    <div class="futuristic-card">
        <h3 class="card-title"><?= $song['title'] ?></h3>

        <!-- Listen Now button -->
        <button class="futuristic-btn" onclick="showPlayer(this)">🎵 Listen Now</button>

        <!-- Hidden Audio Player -->
        <div class="audio-wrapper" style="display:none; margin-top:10px;">
            <audio controls class="audio-player">
                <source src="admin/uploads/songs/<?= $song['file_path'] ?>" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
        </div>
    </div>
<?php endforeach; ?>

            </div>
        </section>
        <?php
$mood = $_POST['mood'] ?? 'happy';
$gender = $_POST['gender'] ?? 'female';

// Gemini API key
$api_key = "AIzaSyAycTV55dJr-Kz-KSTAMp-Kzompx63n6k0"; // <-- apni key paste karo

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=$api_key";

$prompt = "Give me 6 short, unique and modern inspirational quotes for someone feeling $mood. 
Return each quote on a new line.";

// Request payload
$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

// cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

// Extract text
$text = $result['candidates'][0]['content']['parts'][0]['text'] ?? "No quotes found.";

// Split into lines
$quotes = preg_split("/\r\n|\n|\r/", trim($text));
$quotes = array_filter($quotes);
?>

<!-- Quotes Section -->
<section class="fade-in">
    <h2 class="section-title">Inspirational Wisdom</h2>
    <div class="card-grid">
        <?php foreach ($quotes as $quote): ?>
            <div class="futuristic-card">
                <p class="quote-text"><?= htmlspecialchars($quote) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php
$mood = $_POST['mood'] ?? 'happy';

// Mood -> Subreddit mapping
$subs = [
    'happy' => 'wholesomememes',
    'sad' => 'meirl',
    'angry' => 'funny',
    'anxious' => 'dankmemes'
];

$subreddit = $subs[strtolower($mood)] ?? 'memes';

$url = "https://meme-api.com/gimme/$subreddit/6";

$response = file_get_contents($url);
$data = json_decode($response, true);

$memes = [];
if (!empty($data['memes'])) {
    foreach ($data['memes'] as $m) {
        $memes[] = ['image' => $m['url']];
    }
}
?>

<!-- Memes Section -->
<section class="fade-in">
    <h2 class="section-title">Mood Boosters</h2>
    <div class="card-grid">
        <?php if (!empty($memes)): ?>
            <?php foreach($memes as $meme): ?>
                <div class="futuristic-card">
                    <img src="<?= $meme['image'] ?>" alt="Mood Meme" class="card-image">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No memes found. Try again later.</p>
        <?php endif; ?>
    </div>
</section>
<?php



// Mood-based games mapping (5 moods × 2 games)
$moodGames = [
    'happy' => [
        [
            'title' => 'Flappy Bird',
            'embed' => '<iframe src="games/flappybird.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Car Racing',
            'embed' => '<iframe src="games/car_racing.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Snake Game',
            'embed' => '<iframe src="games/snake.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Bubble Shooter',
            'embed' => '<iframe src="games/bubble.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        
    ],
    'sad' => [
        [
            'title' => 'Car Racing',
            'embed' => '<iframe src="games/car_racing.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Flappy Bird',
            'embed' => '<iframe src="games/flappybird.php" width="500" height="800" style="border:none;"></iframe>'
        ]
    ],
    'angry' => [
        [
            'title' => 'Snake Game',
            'embed' => '<iframe src="games/snack.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Flappy Bird',
            'embed' => '<iframe src="games/flappybird.php" width="500" height="800" style="border:none;"></iframe>'
        ]
    ],
    'bored' => [
        [
            'title' => 'Snake Game',
            'embed' => '<iframe src="games/snack.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Flappy Bird',
            'embed' => '<iframe src="games/flappybird.php" width="500" height="800" style="border:none;"></iframe>'
        ]
    ],
    'romantic' => [
        [
            'title' => 'Snake Game',
            'embed' => '<iframe src="games/snack.php" width="500" height="800" style="border:none;"></iframe>'
        ],
        [
            'title' => 'Brick Breaker',
            'embed' => '<iframe src="games/flappybird.php" width="500" height="800" style="border:none;"></iframe>'
        ]
    ]
];

// Get user mood (default: happy)
$userMood = strtolower($_POST['mood'] ?? 'happy');
$games = $moodGames[$userMood] ?? $moodGames['happy'];
?>

<section class="fade-in">
    <h2 class="section-title">Interactive Experiences</h2>
    <div class="card-grid" style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
        <?php foreach(array_slice($games, 0, 4) as $game): ?>
            <div class="futuristic-card" style="flex: 1; min-width: 400px; max-width: 500px;">
                <h3 class="card-title"><?= $game['title'] ?></h3>
                <div class="game-container">
                    <?= $game['embed'] ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>



    </main>
    <?php include_once 'footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            let isMenuOpen = false;
            
            mobileMenuBtn.addEventListener('click', function() {
                isMenuOpen = !isMenuOpen;
                mobileNav.classList.toggle('active');
                
                const icon = mobileMenuBtn.querySelector('i');
                icon.className = isMenuOpen ? 'fas fa-times' : 'fas fa-bars';
            });
            
            // Close menu when clicking on nav links
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    mobileNav.classList.remove('active');
                    isMenuOpen = false;
                    const icon = mobileMenuBtn.querySelector('i');
                    icon.className = 'fas fa-bars';
                });
            });
        });

        // Scroll Animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Enhanced scroll effects
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.futuristic-header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.boxShadow = '0 8px 30px rgba(6, 182, 212, 0.12)';
            } else {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.boxShadow = '0 4px 20px rgba(6, 182, 212, 0.08)';
            }
        });
        // song audio button
function showPlayer(button) {
    const wrapper = button.nextElementSibling;
    const audio = wrapper.querySelector("audio");

    if (wrapper.style.display === "none") {
        wrapper.style.display = "block";
        button.style.display = "none";

        // Song auto play
        audio.play();
    }
}


    </script>
    <!-- Cursor script -->
<script>
const cursor = document.getElementById('customCursor');

document.addEventListener('mousemove', e => {
    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";
});

// Optional: cursor effect on click
document.addEventListener('mousedown', () => {
    cursor.style.transform = "translate(-50%, -50%) scale(0.8)";
    cursor.style.background = "radial-gradient(circle at 50% 50%, #ff4500, #ff6347)";
});
document.addEventListener('mouseup', () => {
    cursor.style.transform = "translate(-50%, -50%) scale(1)";
    cursor.style.background = "radial-gradient(circle at 50% 50%, #ff69b4, #ff1493)";
});
</script>


</body>
</html>
