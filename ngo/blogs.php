<?php
require 'posts.php';
$allPosts = $posts;
$search = trim((string)($_GET['search'] ?? ''));
if ($search !== '') {
    $needle = mb_strtolower($search);
    $posts = array_filter($posts, function ($post) use ($needle) {
        return str_contains(mb_strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['teaser']), $needle);
    });
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | Buddhist Center</title>
    <link rel="stylesheet" href="css/blogs.css">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
</head>

<body>
    <?php include 'header.php'; ?>

    <header class="contact-hero">
        <div class="container hero-content">
            <h1>Blog</h1>
        </div>
    </header>

    <main class="page-container">
        <section class="posts-column d-flex flex-column">
            <?php foreach ($posts as $slug => $post): ?>
                <?php if (empty($post['listed'])) continue; ?>
                <?php $url = 'blog.php?post=' . urlencode($slug); ?>
                <article class="post-card">
                    <a href="<?= $url ?>" class="post-image-link">
                        <img
                            src="<?= htmlspecialchars($post['image']) ?>"
                            alt="<?= htmlspecialchars($post['alt']) ?>"
                            class="post-image" />
                    </a>
                    <div class="post-content">
                        <h2><a href="<?= $url ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
                        <p><?= htmlspecialchars($post['excerpt']) ?></p>
                        <a href="<?= $url ?>" class="read-more">Read More</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <aside class="sidebar">
            <form class="search-form" action="blogs.php" method="get">
                <input
                    type="search"
                    name="search"
                    placeholder="Search..."
                    aria-label="Search posts" />
                <button type="submit" aria-label="Search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <section class="latest-posts">
                <h2 class="sidebar-heading">Latest Posts</h2>

                <?php foreach ($latest as $s): if (!isset($allPosts[$s])) continue; $p = $allPosts[$s];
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

            <a href="donation.php" class="promo-card">
                <img
                    src="static/1.jpg"
                    alt="Buddha statue in a peaceful natural setting"
                    class="promo-image" />
                <div class="promo-overlay"></div>
                <div class="promo-content">
                    <h2>Power of Presence</h2>
                    <p>Immerse yourself in the gentle embrace of full mindfulness.</p>
                </div>
            </a>
        </aside>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>