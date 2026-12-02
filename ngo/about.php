<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About</title>
    <link rel="stylesheet" href="css/about.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <header class="contact-hero">
        <div class="container hero-content">
            <h1>About</h1>
        </div>
    </header>
    <section class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-6 d-flex flex-column about-content">
                    <p>Meditation Practices</p>
                    <h2>Embark on a Journey of Spiritual Awakening at Our Buddhist Center Nurture Your Soul</h2>
                    <p>At the heart of our center are our dedicated teachers and guides, individuals whose lives have been shaped by the profound teachings of Buddhism. With wisdom born of experience and hearts overflowing with compassion, they offer guidance, support, and encouragement to all who walk the path of awakening.</p>
                    <div class="about-progress-block">
                        <div class="progress-info-row d-flex justify-content-between align-items-center mb-2">
                            <span class="progress-label">Peace and Enlightenment</span>
                            <span class="progress-percent" data-target="85">0%</span>
                        </div>
                        <div class="line monkki-progress" data-progress="85">
                            <div class="progress-fill"></div>
                        </div>
                    </div>
                    <div class="info-box"><button>More Info</button></div>
                </div>
                <div class="col-6">
                    <div>
                        <img src="static/1.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="team-section">
        <div class="container-fluid px-lg-5">
            <div class="row g-0 team-row">
                <div class="col-lg-4">
                    <div class="team-card team-card-orange">
                        <div class="team-image-wrap">
                            <img src="static/5.jpg" alt="Meditation and mindfulness" class="team-image">
                        </div>
                        <h3>Nopawan Poolsawat</h3>
                        <p class="team-description">Dedicated to helping people discover peace, mindfulness, and balance through our community and spiritual practices.</p>
                        <a href="mailto:hello@buddhisttemple.com" class="btn team-btn-dark">Contact Me</i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-center-image">
                        <img src="static/3.jpg" alt="Buddha statue" class="center-buddha-image">
                        <div class="center-image-overlay"></div>
                        <div class="center-image-text">
                            <p>TOGETHER WE GROW</p>
                            <h2>One Team,<br>One Dream</h2>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="team-card team-dark">
                        <div class="team-image-wrap">
                            <img src="static/2.jpg" alt="Woman practising meditation" class="team-image">
                        </div>
                        <h3>Thanya Surisiri</h3>
                        <p class="team-description">Passionate about creating meaningful connections and guiding others toward a calmer, more mindful life.</p>
                        <a href="mailto:info@buddhisttemple.com" class="btn team-btn-dark">Contact Me</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="peace-section">
        <div class="container-fluid peace-container">
            <div class="section-heading">
                <p class="eyebrow">Zen Haven</p>
                <h1>Inner Peace in Every Moment</h1>
                <p class="section-description">Step into a timeless realm where the path to enlightenment unfolds, guiding you towards profound insight, boundless compassion, and lasting inner peace.</p>
            </div>
            <div class="gallery-grid">
                <!-- Image 1 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/2.jpg" alt="" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
                <!-- Image 2 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/3.jpg" alt="" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
                <!-- Image 3 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/2.jpg" alt="" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
                <!-- Image 4 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/2.jpg" alt="" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
                <!-- Image 5 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/3.jpg" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
                <!-- Image 6 -->
                <a href="#wisdom" class="gallery-item gallery-featured">
                    <img src="static/2.jpg" alt="" />
                    <span class="gallery-overlay"> Buddha Statue </span>
                </a>
            </div>
        </div>
    </section>
    <section class="about-wisdom">
        <div class="container-fluid px-lg-5">
            <div class="row">
                <div class="col-6 about-wisdom-left d-flex flex-column">
                    <div class="intro d-flex flex-column">
                        <h5>Soulful Journeys</h5>
                        <h2>Essence of Buddhist Wisdom</h2>
                        <p>Welcome to Soulful Journeys, a sanctuary for seekers of inner peace and spiritual growth. Here, we delve deep into the timeless teachings of Buddhism, offering guidance, inspiration, and community for those on the path to awakening. Join us as we explore the richness of Buddhist wisdom and cultivate a life of mindfulness, compassion, and fulfillment.</p>
                        <a href="services.php" class="btn">More Info</a>
                    </div>
                    <div class="d-flex about-wisdom-dark-panel">
                        <div class="col-6 about-wisdom-image">
                            <img src="static/4.jpg" alt="">
                        </div>
                        <div class="col-6 about-wisdom-text">
                            <h5>Zen Harmony</h5>
                            <p>Finding Balance, Presence, and Joy Through the Practice of Zen Buddhism.</p>
                            <h5>Buddhist Wisdom</h5>
                            <p>Journeying Through the Teachings of Buddha to Discover Inner Peace, and Compassion.</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 about-wisdom-right">
                    <div class="wisdom-video">
                        <img src="static/2.jpg" />
                        <div class="video-shade"></div>
                        <button class="play-button" type="button" aria-label="Play temple video" onclick="showVideoMessage()"><i class="fa-solid fa-play"></i></button>
                        <div class="video-caption">
                            <span>Discover the beauty of mindfulness</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="team-section" id="team">
        <div class="container team-container">
            <div class="section-heading team-heading">
                <p class="eyebrow">Harmonious Hearts</p>
                <h2>Team at the <span>Lotus</span> Sanctuary</h2>
                <p class="section-description">
                    Meet the compassionate souls who form the backbone of our beloved
                    Lotus Sanctuary. United by a shared commitment to service, wisdom,
                    and compassion.
                </p>
            </div>
            <!-- Team cards -->
            <div class="row g-4 team-grid">
                <!-- Team member 1 -->
                <div class="col-12 col-md-4">
                    <article class="monk-card">
                        <img
                            src="static/3.jpg"
                            alt="Nopawan Poolsawat"
                            class="monk-image" />

                        <div class="monk-card-overlay"></div>

                        <div class="monk-name">Nopawan Poolsawat</div>
                    </article>
                </div>

                <!-- Team member 2 -->
                <div class="col-12 col-md-4">
                    <article class="monk-card">
                        <img
                            src="static/2.jpg"
                            alt="Suriya Thammaphiwat"
                            class="monk-image" />

                        <div class="monk-card-overlay"></div>

                        <div class="monk-name">Suriya Thammaphiwat</div>
                    </article>
                </div>

                <!-- Team member 3 -->
                <div class="col-12 col-md-4">
                    <article class="monk-card">
                        <img
                            src="static/5.jpg"
                            alt="Thanya Surisiri"
                            class="monk-image" />

                        <div class="monk-card-overlay"></div>

                        <div class="monk-name">Thanya Surisiri</div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>
</body>

</html>