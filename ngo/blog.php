<?php
require 'posts.php';

// Pick the post from the URL; fall back to the first post if missing/invalid.
$slug = $_GET['post'] ?? '';
if (!isset($posts[$slug])) {
    $slug = array_key_first($posts);
}
$post = $posts[$slug];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?> | Buddhist Center</title>
    <link rel="stylesheet" href="css/blog.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>

<body>
    <?php include 'header.php'; ?>

    <header class="blog-hero">
        <div class="container hero-content">
            <h1><?= htmlspecialchars($post['title']) ?></h1>
        </div>
    </header>

    <main class="page">
        <!-- LEFT BLOG CONTENT -->
        <section class="single-blog-content">

            <div class="blog-intro">
                <h2><?= htmlspecialchars($post['heading']) ?></h2>
                <p><?= htmlspecialchars($post['intro']) ?></p>
            </div>

            <div class="quote-box">
                <p class="quote-text">
                    Thousands of candles can be lighted from a single candle, and the
                    life of the candle will not be shortened. Happiness never decreases
                    by being shared.
                </p>
                <div class="quote-bottom">
                    <span>Siddhārtha Gautama</span>
                    <a href="https://twitter.com/intent/tweet" target="_blank" rel="noopener" class="tweet-button">
                        <i class="fa-brands fa-twitter"></i> Tweet
                    </a>
                </div>
            </div>

            <div class="feature-images">
                <a href="blogs.php" class="feature-card">
                    <img src="static/2.jpg" alt="Buddhist monks practising meditation" />
                    <span>Meditation Practices</span>
                </a>
                <a href="blogs.php" class="feature-card">
                    <img src="static/1.jpg" alt="A person playing a Buddhist singing bowl" />
                    <span>Power of Presence</span>
                </a>
            </div>

            <div class="article-description">
                <p><?= htmlspecialchars($post['body']) ?></p>
            </div>

            <div class="information-list">
                <details>
                    <summary>Like-minded Souls</summary>
                    <p>
                        Connect with a welcoming community of people who share an interest
                        in mindfulness, compassion, meditation, and personal growth.
                    </p>
                </details>
                <details>
                    <summary>Diverse Meditation Practices</summary>
                    <p>
                        Explore different meditation techniques and mindfulness practices
                        designed to bring calmness, balance, and awareness into everyday
                        life.
                    </p>
                </details>
                <details>
                    <summary>Experienced Practitioners</summary>
                    <p>
                        Learn from experienced practitioners who can guide you through
                        your spiritual journey and help you develop a regular meditation
                        practice.
                    </p>
                </details>
            </div>

            <div class="social-buttons">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" class="social-button"><i class="fa-brands fa-facebook"></i> Facebook</a>
                <a href="https://twitter.com/" target="_blank" rel="noopener" class="social-button"><i class="fa-brands fa-x-twitter"></i> Twitter</a>
                <a href="https://www.linkedin.com/" target="_blank" rel="noopener" class="social-button"><i class="fa-brands fa-linkedin"></i> LinkedIn</a>
            </div>

            <div class="author-box">
                <div class="author-image">
                    <img src="static/1.jpg" alt="Jane" />
                </div>
                <div class="author-content">
                    <h3>Jane</h3>
                    <p>
                        Author and writer by passion and excellent cook. She has traveled
                        extensively around the world to absorb various specialties and
                        recreate excellent dishes.
                    </p>
                    <a href="blogs.php" class="all-posts-button">All Posts</a>
                </div>
            </div>

            <section class="comment-section">
                <h2>Leave a Reply</h2>
                <p class="comment-note">
                    Your email address will not be published. Required fields are marked *
                </p>

                <p>For questions or to share feedback, <a href="contact.php">contact our team</a>.</p>
            </section>
        </section>

        <!-- RIGHT SIDEBAR -->
        <aside class="sidebar">
            <form class="search-form" action="blogs.php" method="get">
                <input type="search" name="search" placeholder="Search..." aria-label="Search posts" />
                <button type="submit" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <section class="post-info">
                <h2 class="sidebar-heading">Post Info</h2>
                <div class="info-row"><i class="fa-regular fa-user"></i><span>Jane</span></div>
                <div class="info-row"><i class="fa-solid fa-calendar"></i><span>April 23, 2024</span></div>
                <div class="info-row"><i class="fa-regular fa-clock"></i><span>1:39 pm</span></div>
                <div class="info-row"><i class="fa-regular fa-comment"></i><span>No Comments</span></div>
            </section>

            <section class="latest-posts">
                <h2 class="sidebar-heading">Latest Posts</h2>

                <?php foreach ($latest as $s): $p = $posts[$s];
                    $u = 'blog.php?post=' . urlencode($s); ?>
                    <article class="latest-post">
                        <a href="<?= $u ?>" class="latest-post-image">
                            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['alt']) ?>" />
                        </a>
                        <div class="latest-post-content">
                            <h3><a href="<?= $u ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
                            <p><?= htmlspecialchars($p['teaser']) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </aside>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>