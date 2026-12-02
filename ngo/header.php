<?php
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$isCurrentPage = static function (string ...$pages) use ($currentPage): bool {
  return in_array($currentPage, $pages, true);
};
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
  rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
  rel="stylesheet">
<link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="css/style.css" />
<link rel="stylesheet" href="css/animations.css" />
<div class="header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand logo" href="index.php">HopeFoundation</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="justify-content-end collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link<?= $isCurrentPage('index.php') ? ' active' : '' ?>" <?= $isCurrentPage('index.php') ? 'aria-current="page"' : '' ?> href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $isCurrentPage('about.php') ? ' active' : '' ?>" <?= $isCurrentPage('about.php') ? 'aria-current="page"' : '' ?> href="about.php">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $isCurrentPage('blogs.php', 'blog.php') ? ' active' : '' ?>" <?= $isCurrentPage('blogs.php', 'blog.php') ? 'aria-current="page"' : '' ?> href="blogs.php">Blog</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $isCurrentPage('gallery.php') ? ' active' : '' ?>" <?= $isCurrentPage('gallery.php') ? 'aria-current="page"' : '' ?> href="gallery.php">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $isCurrentPage('contact.php') ? ' active' : '' ?>" <?= $isCurrentPage('contact.php') ? 'aria-current="page"' : '' ?> href="contact.php">Contact</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?= $isCurrentPage('donation.php', 'services.php', 'page.php', 'error.php') ? ' active' : '' ?>" href="#" id="pagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Pages</a>
            <ul class="dropdown-menu" aria-labelledby="pagesDropdown">
              <li><a class="dropdown-item" href="index.php">Home</a></li>
              <li><a class="dropdown-item" href="about.php">About</a></li>
              <li><a class="dropdown-item" href="blogs.php">Blog</a></li>
              <li><a class="dropdown-item" href="gallery.php">Gallery</a></li>
              <li><a class="dropdown-item<?= $isCurrentPage('donation.php') ? ' active' : '' ?>" <?= $isCurrentPage('donation.php') ? 'aria-current="page"' : '' ?> href="donation.php">Donation</a></li>
              <li><a class="dropdown-item<?= $isCurrentPage('services.php') ? ' active' : '' ?>" <?= $isCurrentPage('services.php') ? 'aria-current="page"' : '' ?> href="services.php">Services</a></li>
              <li><a class="dropdown-item" href="contact.php">Contact</a></li>
              <li><a class="dropdown-item<?= $isCurrentPage('page.php') ? ' active' : '' ?>" <?= $isCurrentPage('page.php') ? 'aria-current="page"' : '' ?> href="page.php">Page</a></li>
              <li><a class="dropdown-item<?= $isCurrentPage('error.php') ? ' active' : '' ?>" <?= $isCurrentPage('error.php') ? 'aria-current="page"' : '' ?> href="error.php">404 Error</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>