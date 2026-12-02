<?php
$galleryDirectory = __DIR__ . '/images/';
$galleryUrl = 'images/';

$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$images = [];

if (is_dir($galleryDirectory)) {
    foreach (scandir($galleryDirectory) as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $filePath = $galleryDirectory . $file;
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (
            is_file($filePath) &&
            in_array($extension, $allowedExtensions, true)
        ) {
            $info = @getimagesize($filePath);

            if ($info !== false) {
                $width = $info[0];
                $height = $info[1];

                if ($width > $height) {
                    $category = 'landscape';
                } elseif ($height > $width) {
                    $category = 'portrait';
                } else {
                    $category = 'square';
                }

                $images[] = [
                    'filename' => $file,
                    'url' => $galleryUrl . rawurlencode($file),
                    'width' => $width,
                    'height' => $height,
                    'category' => $category
                ];
            }
        }
    }

    usort($images, function ($a, $b) {
        return strnatcasecmp($a['filename'], $b['filename']);
    });
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buddhist Temple | Gallery</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        rel="stylesheet">

    <!-- External CSS -->
    <link rel="stylesheet" href="css/gallery.css">
</head>

<body>

    <!-- Hero Section -->
    <?php include 'header.php'; ?>
    <header class="contact-hero">
        <div class="container hero-content">
            <h1>Gallery</h1>
        </div>
    </header>
    <!-- Gallery Section -->
    <main class="gallery-section">
        <div class="container">

            <div class="section-heading text-center">
                <span class="section-eyebrow">
                    EXPLORE OUR COLLECTION
                </span>

                <h2>Moments of Peace</h2>

                <p>
                    Discover the beauty of our temple through photographs.
                </p>
            </div>


            <!-- Filters -->
            <div class="gallery-filters" aria-label="Gallery filters">

                <button
                    type="button"
                    class="filter-btn active"
                    data-filter="all"
                    aria-pressed="true">
                    All Images
                </button>

                <button
                    type="button"
                    class="filter-btn"
                    data-filter="portrait"
                    aria-pressed="false">
                    Portrait
                </button>

                <button
                    type="button"
                    class="filter-btn"
                    data-filter="landscape"
                    aria-pressed="false">
                    Landscape
                </button>

                <button
                    type="button"
                    class="filter-btn"
                    data-filter="square"
                    aria-pressed="false">
                    Square
                </button>

            </div>


            <!-- Automatically Generated Images -->
            <?php if (!empty($images)): ?>

                <div class="gallery-grid" id="galleryGrid">

                    <?php foreach ($images as $index => $image): ?>

                        <div
                            class="gallery-item"
                            data-category="<?= htmlspecialchars($image['category'], ENT_QUOTES, 'UTF-8') ?>">

                            <button
                                type="button"
                                class="gallery-image-button"
                                data-index="<?= (int) $index ?>"
                                aria-label="Open image <?= (int) ($index + 1) ?>">

                                <img
                                    src="<?= htmlspecialchars($image['url'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Buddhist temple photograph <?= (int) ($index + 1) ?>"
                                    width="<?= (int) $image['width'] ?>"
                                    height="<?= (int) $image['height'] ?>"
                                    loading="lazy"
                                    decoding="async">

                            </button>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-gallery">
                    <i class="fa-regular fa-image"></i>

                    <h3>No Images Found</h3>

                    <p>
                        Add JPG, JPEG, PNG, WEBP, or GIF images
                        to the images folder.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </main>


    <!-- Lightbox -->
    <div
        class="lightbox"
        id="lightbox"
        role="dialog"
        aria-modal="true"
        aria-label="Image viewer"
        aria-hidden="true">

        <button
            type="button"
            class="lightbox-close"
            id="lightboxClose"
            aria-label="Close image viewer">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <button
            type="button"
            class="lightbox-nav lightbox-prev"
            id="lightboxPrev"
            aria-label="Previous image">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="lightbox-content">
            <img
                src=""
                alt="Enlarged Buddhist temple photograph"
                id="lightboxImage">
        </div>

        <button
            type="button"
            class="lightbox-nav lightbox-next"
            id="lightboxNext"
            aria-label="Next image">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <div class="lightbox-counter" id="lightboxCounter"></div>

    </div>
    <?php include 'footer.php'; ?>
    <!-- External JavaScript -->
    <script src="js/gallery.js" defer></script>

</body>

</html>