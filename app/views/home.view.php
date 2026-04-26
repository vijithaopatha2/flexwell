<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexwell - Home</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?=ROOT?>/assets/css/home.css" type="text/css" />

    <!-- Set variables for JavaScript -->
    <script>
    window.rootPath = "<?=ROOT?>";
    const isLoggedIn = <?= isset($is_logged_in) && $is_logged_in ? 'true' : 'false' ?>;
    const username = <?= isset($username) ? json_encode($username) : '""' ?>;
    </script>

    <script src="<?=ROOT?>/assets/js/home.js"></script>

</head>

<body>
    <!-- Stars Animation Background -->
    <div class="stars-container" id="stars-container"></div>

    <!-- Header Section -->
    <header id="non-registered-header" class="header-common" style="display: flex;">
        <button class="mobile-menu-btn" id="non-reg-menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-top">
            <div class="logo-container">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo-image">
                <div class="logo-text">FLEXWELL</div>
            </div>
            <div class="auth-buttons">
                <a href="<?=ROOT?>/Signup" class="auth-link">Sign up</a>
                <a href="<?=ROOT?>/Login" class="auth-link login">Log in</a>
            </div>
        </div>
        <nav class="nav-bar" id="non-reg-nav">
            <a href="<?=ROOT?>/home" class="nav-button">HOME</a>
            <a href="<?=ROOT?>/Login" class="nav-button">MEETINGS</a>
            <a href="<?=ROOT?>/WorkoutAndDietPlans" class="nav-button">WORKOUT AND DIET PLANS</a>
            <a href="<?=ROOT?>/resource" class="nav-button">RESOURCES</a>
            <a href="<?=ROOT?>/joinus" class="nav-button">JOIN US</a>
        </nav>
    </header>

    <header id="registered-header" class="header-common" style="display: none;">
        <button class="mobile-menu-btn" id="reg-menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <div class="header-top">
            <div class="logo-container">
                <img src="<?=ROOT?>/assets/images/logo.png" alt="logo" class="logo-image">
                <div class="logo-text">FLEXWELL</div>
            </div>
            <div class="header-icons">
                <a class="icon-btn" href="<?=ROOT?>/notifications" id="notifications-btn">
                    🔔
                    <span class="badge" id="notifications-badge">0</span>
                </a>
                <a class="icon-btn" href="<?=ROOT?>/chat" id="chat-btn">
                    💬
                    <span class="badge" id="chat-badge">0</span>
                </a>
                <div class="auth-buttons">
                    <a href="<?=ROOT?>/clientprofile" class="auth-link login" id="username-link"></a>
                </div>
            </div>
        </div>
        <nav class="nav-bar" id="reg-nav">
            <a href="<?=ROOT?>/home" class="nav-button">HOME</a>
            <a href="<?=ROOT?>/myplans" class="nav-button">MY PLANS</a>
            <a href="<?=ROOT?>/Meeting" class="nav-button">MEETINGS</a>
            <a href="<?=ROOT?>/WorkoutAndDietPlans" class="nav-button">WORKOUT AND DIET PLANS</a>
            <a href="<?=ROOT?>/resource" class="nav-button">RESOURCES</a>

            <!-- Mobile User Actions (displayed only in mobile menu) -->
            <div class="mobile-user-actions">
                <div class="mobile-buttons">
                    <a class="icon-btn" href="<?=ROOT?>/notifications">
                        🔔
                        <span class="badge" id="mobile-notifications-badge">0</span>
                    </a>
                    <a class="icon-btn" href="<?=ROOT?>/chat">
                        💬
                        <span class="badge" id="mobile-chat-badge">0</span>
                    </a>
                </div>
                <div class="mobile-profile">
                    <a href="<?=ROOT?>/clientprofile" class="auth-link login" id="mobile-username-link"></a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Welcome Section -->
    <div class="welcome-container">
        <div class="welcome-text">Welcome To FLEXWELL</div>
        <img class="character-left" src="<?=ROOT?>/assets/images/img2.png" alt="Left Character" />
        <img class="character-center" src="<?=ROOT?>/assets/images/img3.png" alt="Center Character" />
        <img class="character-right" src="<?=ROOT?>/assets/images/img1.png" alt="Right Character" />
        <img class="arrow-0" src="<?=ROOT?>/assets/images/img4.png" alt="Arrow Icon 1" />
        <img class="arrow-1" src="<?=ROOT?>/assets/images/img5.png" alt="Arrow Icon 2" />
        <img class="arrow-2" src="<?=ROOT?>/assets/images/img6.png" alt="Arrow Icon 3" />
    </div>

    <!-- Features Section -->
    <div class="features-section">
        <div class="features-content-wrapper">
            <div class="background-blur-circle"></div>
            <div class="features-grid">
                <div class="feature-item quadrant-tl">
                    <div class="feature-icon icon-placeholder">
                        <img src="<?=ROOT?>/assets/images/img8.png" alt="Quadrant Icon 1">
                    </div>
                    <p class="feature-text">Empower individuals to achieve their fitness goals</p>
                </div>
                <div class="feature-item quadrant-tr">
                    <div class="feature-icon icon-placeholder">
                        <img src="<?=ROOT?>/assets/images/img9.png" alt="Quadrant Icon 2">
                    </div>
                    <p class="feature-text">Bridge the gap between users and fitness professionals</p>
                </div>
                <div class="feature-item quadrant-bl">
                    <div class="feature-icon icon-placeholder">
                        <img src="<?=ROOT?>/assets/images/img10.png" alt="Quadrant Icon 3">
                    </div>
                    <p class="feature-text">Promote a healthy and active lifestyle</p>
                </div>
                <div class="feature-item quadrant-br">
                    <div class="feature-icon icon-placeholder">
                        <img src="<?=ROOT?>/assets/images/img11.png" alt="Quadrant Icon 4">
                    </div>
                    <p class="feature-text">Leverage technology to enhance fitness experience</p>
                </div>
            </div>
        </div>
        <div class="dumbbell-image-wrapper">
            <div class="dumbbell-placeholder">
                <img src="<?=ROOT?>/assets/images/img7.png" alt="Dumbbell Image">
            </div>
        </div>
    </div>

    <!-- Workout Section -->
    <div class="fitness-container">
        <div class="background-rectangle"></div>
        <div class="header-rectangle">
            <span class="header-text">Your Personalized Fitness Journey Starts Here</span>
        </div>
        <h1 class="main-heading">Achieve your fitness goals with our expertly designed workout plans, tailored to your
            specific needs and fitness level</h1>
        <ul class="workout-features">
            <li>
                <img src="<?=ROOT?>/assets/images/img15.png" alt="Check" class="workout-check-icon">
                <span>Get in shape with our custom workout plans. Our certified trainers create personalized routines
                    based on your fitness level and goals</span>
            </li>
            <li>
                <img src="<?=ROOT?>/assets/images/img15.png" alt="Check" class="workout-check-icon">
                <span>Discover the perfect workout plan. From beginners to advanced, we have something for
                    everyone</span>
            </li>
            <li>
                <img src="<?=ROOT?>/assets/images/img15.png" alt="Check" class="workout-check-icon">
                <span>Take control of your fitness journey with our science-backed workout plans. See results
                    faster</span>
            </li>
        </ul>
        <a href="<?=ROOT?>/workoutanddietplans" class="workout-cta-button">Start Your Workout Plan Now</a>
        <img class="skipping-rope" src="<?=ROOT?>/assets/images/img12.png" alt="Skipping Rope">
        <img class="punching-bag" src="<?=ROOT?>/assets/images/img14.png" alt="Punching Bag">
        <img class="handgrip" src="<?=ROOT?>/assets/images/img13.png" alt="Handgrip">
    </div>

    <!-- Diet Section -->
    <div class="diet-hero-container">
        <div class="diet-background-image"></div>
        <div class="diet-content-overlay">
            <img src="<?=ROOT?>/assets/images/diet-bg.jpg" alt="Food Background" class="diet-food-image bg">
            <img src="<?=ROOT?>/assets/images/img16.png" alt="Healthy Salad Bowl" class="diet-food-image salad">
            <img src="<?=ROOT?>/assets/images/img18.png" alt="Pizza" class="diet-food-image pizza">
            <div class="diet-content-card">
                <div class="diet-title-box">
                    <h1 class="diet-title">Nourish Your Body with Personalized Diet Plans</h1>
                </div>
                <div class="diet-feature-list">
                    <div class="diet-feature-item">
                        <div class="diet-check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                            </svg>
                        </div>
                        <p class="diet-feature-text">Discover the perfect diet plan to support your fitness journey. Our
                            nutritionists create custom meal plans based on your goals and preferences</p>
                    </div>
                    <div class="diet-feature-item">
                        <div class="diet-check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                            </svg>
                        </div>
                        <p class="diet-feature-text">Eat healthy, feel amazing. Our diet plans provide balanced
                            nutrition and delicious recipes</p>
                    </div>
                    <div class="diet-feature-item">
                        <div class="diet-check-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                            </svg>
                        </div>
                        <p class="diet-feature-text">Transform your eating habits with our personalized diet plans.
                            Achieve your weight loss, muscle gain, or overall health goals</p>
                    </div>
                </div>
                <div class="diet-button-container">
                    <a href="<?=ROOT?>/workoutanddietplans" class="diet-cta-button">Explore our diet plans now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Articles Section -->
    <div class="articles-title-container">
        <div class="articles-title">Health and Wellness Articles</div>
    </div>
    <?php if (!empty($data['articles'])): ?>
    <div class="article-grid">
        <?php foreach ($data['articles'] as $article): ?>
        <a href="<?= ROOT ?>/ArticleController/fullarticle/<?= $article->id ?>" class="article-link">
            <div class="article-card">
                <div class="topic-tag">#<?= htmlspecialchars($article->category) ?></div>
                <div class="article-content">
                    <div class="article-title"><?= htmlspecialchars($article->title) ?></div>
                    <div class="author-info">
                        <img src="<?=ROOT . '/' . $article->cover_image?>" alt="article" class="article-image">
                    </div>
                    <div class="summary"><?=htmlspecialchars($article->summary)?></div>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    </div>

    <!-- Testimonials Section -->
    <div class="testimonials-section">
        <div class="testimonial-header">
            <div class="testimonial-rectangle">
                <div class="testimonial-header-text">Our Customer Reviews</div>
            </div>
        </div>
        <div class="testimonials-container">
            <div class="testimonial bg-purple">
                <div class="testimonial-inner">
                    <div class="testimonial-text">
                        "Flexwell is a great product! All of my most important information is there - credit cards,
                        transit cards, boarding passes, tickets, and more. And I don't need to worry because it's all in
                        one place! thanks!"
                    </div>
                    <div class="testimonial-user-info">
                        <div class="testimonial-profile-image">
                            <img src="<?=ROOT?>/assets/images/placeholder.svg" alt="Johnny Owens">
                        </div>
                        <div class="testimonial-details">
                            <div class="testimonial-name">Johnny Owens</div>
                            <div class="testimonial-stars">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial bg-yellow">
                <div class="testimonial-inner">
                    <div class="testimonial-text">
                        "Flexwell is a great product! All of my most important information is there - credit cards,
                        transit cards, boarding passes, tickets, and more. And I don't need to worry because it's all in
                        one place! thanks!"
                    </div>
                    <div class="testimonial-user-info">
                        <div class="testimonial-profile-image">
                            <img src="<?=ROOT?>/assets/images/placeholder.svg" alt="Johnny Owens">
                        </div>
                        <div class="testimonial-details">
                            <div class="testimonial-name">Johnny Owens</div>
                            <div class="testimonial-stars">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial bg-purple">
                <div class="testimonial-inner">
                    <div class="testimonial-text">
                        "Flexwell is a great product! All of my most important information is there - credit cards,
                        transit cards, boarding passes, tickets, and more. And I don't need to worry because it's all in
                        one place! thanks!"
                    </div>
                    <div class="testimonial-user-info">
                        <div class="testimonial-profile-image">
                            <img src="<?=ROOT?>/assets/images/placeholder.svg" alt="Johnny Owens">
                        </div>
                        <div class="testimonial-details">
                            <div class="testimonial-name">Johnny Owens</div>
                            <div class="testimonial-stars">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial bg-yellow">
                <div class="testimonial-inner">
                    <div class="testimonial-text">
                        "Flexwell is a great product! All of my most important information is there - credit cards,
                        transit cards, boarding passes, tickets, and more. And I don't need to worry because it's all in
                        one place! thanks!"
                    </div>
                    <div class="testimonial-user-info">
                        <div class="testimonial-profile-image">
                            <img src="<?=ROOT?>/assets/images/placeholder.svg" alt="Johnny Owens">
                        </div>
                        <div class="testimonial-details">
                            <div class="testimonial-name">Johnny Owens</div>
                            <div class="testimonial-stars">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="footer-1280px">
        <div class="line"></div>
        <div class="footer-main">
            <div class="group">
                <div class="wallet-logo">
                    <div class="wallet">Flexwell</div>
                </div>
                <div class="frame footer-links">
                    <div class="wallet-2022">
                        <p class="copyright">©</p>
                        <p class="year">Flexwell 2024</p>
                    </div>
                    <nav class="footer-nav">
                        <a href="#" class="privacy-policy">Privacy policy</a>
                        <a href="#" class="cookies-policy">Cookies policy</a>
                        <a href="#" class="terms-of-use">Terms of use</a>
                    </nav>
                </div>
            </div>
            <div class="email-section">
                <div class="updates-text">Updates right to your Inbox</div>
                <div class="email-input-container">
                    <input type="email" class="text-frame" placeholder="Email Address">
                    <button class="secondary-cta">
                        <div class="hover"></div>
                        <span class="cta-text">Send</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>