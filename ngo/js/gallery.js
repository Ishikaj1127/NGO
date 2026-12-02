document.addEventListener("DOMContentLoaded", function () {
    const galleryGrid = document.getElementById("galleryGrid");
    const filterButtons = document.querySelectorAll(".filter-btn");

    const lightbox = document.getElementById("lightbox");
    const lightboxImage = document.getElementById("lightboxImage");
    const lightboxClose = document.getElementById("lightboxClose");
    const lightboxPrev = document.getElementById("lightboxPrev");
    const lightboxNext = document.getElementById("lightboxNext");
    const lightboxCounter = document.getElementById("lightboxCounter");

    if (!galleryGrid || !lightbox) {
        return;
    }

    const galleryItems = Array.from(
        galleryGrid.querySelectorAll(".gallery-item")
    );

    const imageButtons = Array.from(
        galleryGrid.querySelectorAll(".gallery-image-button")
    );

    let currentImages = [];
    let currentIndex = 0;
    let lastFocusedElement = null;


    // Get currently visible images.
    function getVisibleImages() {
        return imageButtons.filter(function (button) {
            const item = button.closest(".gallery-item");

            return item && !item.classList.contains("filter-hidden");
        });
    }


    // Filter gallery by image orientation.
    filterButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const selectedFilter = this.dataset.filter;

            filterButtons.forEach(function (filterButton) {
                filterButton.classList.remove("active");
                filterButton.setAttribute("aria-pressed", "false");
            });

            this.classList.add("active");
            this.setAttribute("aria-pressed", "true");

            galleryItems.forEach(function (item) {
                const category = item.dataset.category;

                if (
                    selectedFilter === "all" ||
                    category === selectedFilter
                ) {
                    item.classList.remove("filter-hidden");
                } else {
                    item.classList.add("filter-hidden");
                }
            });
        });
    });


    // Open the lightbox.
    function openLightbox(button) {
        currentImages = getVisibleImages();
        currentIndex = currentImages.indexOf(button);

        if (currentIndex === -1) {
            return;
        }

        lastFocusedElement = button;

        showImage(currentIndex);

        lightbox.classList.add("is-open");
        lightbox.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        lightboxClose.focus();
    }


    // Display the selected image.
    function showImage(index) {
        if (currentImages.length === 0) {
            return;
        }

        currentIndex =
            (index + currentImages.length) % currentImages.length;

        const selectedButton = currentImages[currentIndex];
        const thumbnail = selectedButton.querySelector("img");

        if (!thumbnail) {
            return;
        }

        lightboxImage.src = thumbnail.currentSrc || thumbnail.src;

        lightboxImage.alt = thumbnail.alt || "Gallery photograph";

        lightboxCounter.textContent =
            (currentIndex + 1) + " / " + currentImages.length;

        const hasMultipleImages = currentImages.length > 1;

        lightboxPrev.hidden = !hasMultipleImages;
        lightboxNext.hidden = !hasMultipleImages;
    }


    // Close the lightbox.
    function closeLightbox() {
        lightbox.classList.remove("is-open");
        lightbox.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";

        lightboxImage.removeAttribute("src");

        if (lastFocusedElement) {
            lastFocusedElement.focus();
        }
    }


    // Navigate between images.
    function showPreviousImage() {
        showImage(currentIndex - 1);
    }

    function showNextImage() {
        showImage(currentIndex + 1);
    }


    // Open an image when its button is clicked.
    galleryGrid.addEventListener("click", function (event) {
        const button = event.target.closest(".gallery-image-button");

        if (!button || !galleryGrid.contains(button)) {
            return;
        }

        openLightbox(button);
    });


    // Lightbox buttons.
    lightboxClose.addEventListener("click", closeLightbox);

    lightboxPrev.addEventListener("click", showPreviousImage);

    lightboxNext.addEventListener("click", showNextImage);


    // Close when clicking the dark background.
    lightbox.addEventListener("click", function (event) {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });


    // Keyboard controls.
    document.addEventListener("keydown", function (event) {
        if (!lightbox.classList.contains("is-open")) {
            return;
        }

        if (event.key === "Escape") {
            closeLightbox();
        } else if (event.key === "ArrowLeft") {
            showPreviousImage();
        } else if (event.key === "ArrowRight") {
            showNextImage();
        }
    });
});