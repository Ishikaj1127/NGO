
document.addEventListener("DOMContentLoaded", function () {
  "use strict";

  // Check prefers-reduced-motion
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  ).matches;

  /* ==========================================================
     1. AUTO-ENROLL ALL SECTIONS AND COMPONENTS FOR SCROLL REVEAL
     ========================================================== */
  const autoRevealSelectors = [
    // Page.php selectors
    { sel: ".contact-hero h1", anim: "fade-up", delay: 100 },
    { sel: ".contact-cards .info-card", anim: "fade-up", stagger: 150 },
    { sel: ".journey-images", anim: "fade-left", delay: 100 },
    { sel: ".journey-content", anim: "fade-right", delay: 200 },
    { sel: ".offers-intro", anim: "fade-left", delay: 100 },
    { sel: ".offers-arch", anim: "zoom-in", delay: 250 },
    { sel: ".offers-tall-image", anim: "fade-right", delay: 350 },
    { sel: ".offers-mosaic > div", anim: "fade-up", stagger: 120 },
    { sel: ".mindfulness-section .section-heading", anim: "fade-up", delay: 100 },
    { sel: ".mindfulness-grid > div", anim: "fade-up", stagger: 120 },
    { sel: ".contact-photo", anim: "fade-left", delay: 100 },
    { sel: ".contact-form-area", anim: "fade-right", delay: 200 },
    { sel: ".dom-content", anim: "fade-up", delay: 100 },
    { sel: ".posts-column .post-card", anim: "fade-up", stagger: 150 },
    { sel: ".sidebar", anim: "fade-left", delay: 200 },
    { sel: ".video-banner", anim: "zoom-in", delay: 100 },

    // Index.php selectors
    { sel: ".hero-left", anim: "fade-left", delay: 100 },
    { sel: ".hero-right", anim: "fade-right", delay: 200 },
    { sel: ".stats .col-3, .stats .col-6", anim: "fade-up", stagger: 150 },
    { sel: ".harmony-section .harmony > div", anim: "fade-up", stagger: 150 },
    { sel: ".awaken .overlap-form", anim: "fade-left", delay: 100 },
    { sel: ".awaken .copy", anim: "fade-right", delay: 200 },
    { sel: ".mindfulness-copy", anim: "fade-left", delay: 100 },
    { sel: ".mindfulness-gallery img", anim: "fade-up", stagger: 140 },
    { sel: ".wisdom-stats", anim: "fade-left", delay: 100 },
    { sel: ".wisdom-content", anim: "fade-right", delay: 200 },
    { sel: ".donation-panel", anim: "fade-up", delay: 150 },
    { sel: ".center-features .center-feature", anim: "fade-up", stagger: 120 },
    { sel: ".blog .blog-content > div", anim: "fade-up", stagger: 120 },
    { sel: ".blog-grid .post", anim: "fade-up", stagger: 150 },

    // About.php selectors
    { sel: ".about-section .about-content", anim: "fade-left", delay: 100 },
    { sel: ".about-section .col-6:last-child", anim: "fade-right", delay: 200 },
    { sel: ".team-section .team-card", anim: "fade-up", stagger: 150 },
    { sel: ".team-section .team-center-image", anim: "zoom-in", delay: 200 },
    { sel: ".peace-section .section-heading", anim: "fade-up", delay: 100 },
    { sel: ".peace-section .gallery-item", anim: "zoom-in", stagger: 100 },
    { sel: ".about-wisdom-left", anim: "fade-left", delay: 100 },
    { sel: ".about-wisdom-dark-panel", anim: "fade-up", delay: 200 },
    { sel: ".about-wisdom-right", anim: "fade-right", delay: 250 },
    { sel: "#team .monk-card", anim: "fade-up", stagger: 150 },

    // Services.php selectors
    { sel: ".meditation-slider", anim: "fade-left", delay: 100 },
    { sel: ".meditation-content", anim: "fade-right", delay: 200 },
    { sel: ".practice-section .practice-item", anim: "fade-up", stagger: 130 },
    { sel: ".program-grid-section .program-card", anim: "fade-up", stagger: 180 },
    { sel: ".community-section .col-lg-6:first-child", anim: "fade-left", delay: 100 },
    { sel: ".community-list .community-row", anim: "fade-right", stagger: 100 },

    // Donation.php selectors
    { sel: ".support-section .section-heading", anim: "fade-up", delay: 100 },
    { sel: ".plans-container .plan-card", anim: "fade-up", stagger: 150 },
    { sel: ".initiatives-left", anim: "fade-left", delay: 100 },
    { sel: ".initiative-list .initiative-item", anim: "fade-right", stagger: 120 },
    { sel: ".impact-section .impact-card", anim: "fade-up", stagger: 140 },

    // Contact.php selectors
    { sel: ".contact-info-section .info-card", anim: "fade-up", stagger: 140 },
    { sel: ".form-heading", anim: "fade-up", delay: 100 },
    { sel: ".form-steps", anim: "fade-up", delay: 150 },
    { sel: ".contact-form", anim: "fade-up", delay: 200 },
    { sel: ".connect-section", anim: "zoom-in", delay: 150 },

    // Blog & Blogs selectors
    { sel: ".blog-hero h1", anim: "fade-up", delay: 100 },
    { sel: ".single-blog-content", anim: "fade-up", delay: 100 },
    { sel: ".comment-section", anim: "fade-up", delay: 150 },
    { sel: ".latest-posts article", anim: "fade-up", stagger: 100 },

    // Gallery.php selectors
    { sel: ".gallery-section .gallery-item", anim: "fade-up", stagger: 80 }
  ];

  // Apply reveal classes and data attributes
  autoRevealSelectors.forEach(function (rule) {
    const elements = document.querySelectorAll(rule.sel);
    if (!elements.length) return;

    elements.forEach(function (el, index) {
      if (!el.classList.contains("monkki-reveal")) {
        el.classList.add("monkki-reveal");
        if (!el.getAttribute("data-anim")) {
          el.setAttribute("data-anim", rule.anim || "fade-up");
        }
        const delay = rule.stagger
          ? index * rule.stagger
          : (rule.delay || 0);
        if (delay > 0) {
          el.style.transitionDelay = delay + "ms";
        }
      }
    });
  });

  // Guarantee that EVERY <section> element on any page has an animation
  document.querySelectorAll("section").forEach(function (section) {
    const hasReveals = section.querySelector(".monkki-reveal");
    if (!hasReveals && !section.classList.contains("monkki-reveal")) {
      const target = section.querySelector(".container, .container-fluid") || section;
      target.classList.add("monkki-reveal");
      if (!target.getAttribute("data-anim")) {
        target.setAttribute("data-anim", "fade-up");
      }
    }
  });

  /* ==========================================================
     2. INTERSECTION OBSERVER FOR SCROLL REVEALS
     ========================================================== */
  const revealElements = document.querySelectorAll(".monkki-reveal");

  if (prefersReducedMotion || !("IntersectionObserver" in window)) {
    revealElements.forEach(function (el) {
      el.classList.add("is-revealed");
    });
  } else {
    const revealObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-revealed");
            observer.unobserve(entry.target);
          }
        });
      },
      {
        root: null,
        rootMargin: "0px 0px -40px 0px",
        threshold: 0.12
      }
    );

    revealElements.forEach(function (el) {
      revealObserver.observe(el);
    });
  }

  /* ==========================================================
     3. ABOUT PAGE PROGRESS BAR ANIMATION
     ========================================================== */
  const progressBars = document.querySelectorAll(
    ".about-progress-block, .monkki-progress, .line, [data-progress]"
  );

  function initProgressBar(block) {
    let track = block.classList.contains("line") || block.classList.contains("progress-track")
      ? block
      : block.querySelector(".line, .monkki-progress, .progress-track");

    if (!track && block.classList.contains("line")) {
      track = block;
    }

    if (!track) return null;

    let fill = track.querySelector(".progress-fill");
    if (!fill) {
      fill = document.createElement("div");
      fill.className = "progress-fill";
      track.appendChild(fill);
    }

    let percentEl = block.querySelector(".progress-percent, .progress-percent-val");
    if (!percentEl && block.parentElement) {
      percentEl = block.parentElement.querySelector(".progress-percent, .progress-percent-val");
    }

    const targetVal = parseInt(
      track.getAttribute("data-progress") ||
      (percentEl ? percentEl.getAttribute("data-target") : null) ||
      "85",
      10
    );

    return { track, fill, percentEl, targetVal };
  }

  if (progressBars.length) {
    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
      progressBars.forEach(function (block) {
        const p = initProgressBar(block);
        if (p) {
          p.fill.style.width = p.targetVal + "%";
          if (p.percentEl) p.percentEl.textContent = p.targetVal + "%";
        }
      });
    } else {
      const progressObserver = new IntersectionObserver(
        function (entries, observer) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              const p = initProgressBar(entry.target);
              if (p) {
                // Animate bar width
                requestAnimationFrame(() => {
                  p.fill.style.width = p.targetVal + "%";
                });

                // Animate percent counter
                if (p.percentEl) {
                  let start = 0;
                  const duration = 1800;
                  let startTime = null;

                  function stepCounter(timestamp) {
                    if (!startTime) startTime = timestamp;
                    const progress = Math.min((timestamp - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const current = Math.floor(start + (p.targetVal - start) * eased);

                    p.percentEl.textContent = current + "%";

                    if (progress < 1) {
                      requestAnimationFrame(stepCounter);
                    } else {
                      p.percentEl.textContent = p.targetVal + "%";
                    }
                  }
                  requestAnimationFrame(stepCounter);
                }
              }
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.25 }
      );

      progressBars.forEach(function (block) {
        progressObserver.observe(block);
      });
    }
  }

  /* ==========================================================
     4. ANIMATED NUMBER COUNTERS (Meditation stats)
     ========================================================== */
  const statElements = document.querySelectorAll(
    ".wisdom-stat h2, .stats-stat h2, .stat h2, [data-counter]"
  );

  function parseStat(text) {
    const match = text.trim().match(/^([^\d]*)([\d,.]+)([^\d]*)$/);
    if (!match) return null;
    return {
      prefix: match[1] || "",
      val: parseFloat(match[2].replace(/,/g, "")),
      suffix: match[3] || ""
    };
  }

  function animateCount(el, targetVal, prefix, suffix, duration) {
    let startTimestamp = null;
    const startVal = 0;

    function step(timestamp) {
      if (!startTimestamp) startTimestamp = timestamp;
      const progress = Math.min((timestamp - startTimestamp) / duration, 1);
      const easeProgress = 1 - Math.pow(1 - progress, 3);
      const current = Math.floor(startVal + (targetVal - startVal) * easeProgress);

      el.textContent = prefix + current + suffix;

      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        el.textContent = prefix + targetVal + suffix;
      }
    }

    window.requestAnimationFrame(step);
  }

  if (statElements.length && "IntersectionObserver" in window && !prefersReducedMotion) {
    const statsObserver = new IntersectionObserver(
      function (entries, observer) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            const el = entry.target;
            const parsed = parseStat(el.textContent);
            if (parsed && !isNaN(parsed.val)) {
              el.setAttribute("data-original-stat", el.textContent);
              animateCount(el, parsed.val, parsed.prefix, parsed.suffix, 1600);
            }
            observer.unobserve(el);
          }
        });
      },
      { threshold: 0.4 }
    );

    statElements.forEach(function (el) {
      statsObserver.observe(el);
    });
  }

  /* ==========================================================
     5. STICKY HEADER WITH BLUR TRANSITION
     ========================================================== */
  const header = document.querySelector(".header");
  if (header) {
    let ticking = false;

    function updateHeader() {
      if (window.scrollY > 45) {
        header.classList.add("header-scrolled");
      } else {
        header.classList.remove("header-scrolled");
      }
      ticking = false;
    }

    window.addEventListener(
      "scroll",
      function () {
        if (!ticking) {
          window.requestAnimationFrame(updateHeader);
          ticking = true;
        }
      },
      { passive: true }
    );

    updateHeader();
  }

  /* ==========================================================
     6. BACK TO TOP BUTTON WITH SMOOTH ZEN SCROLL
     ========================================================== */
  let backToTop = document.querySelector(".monkki-back-to-top");
  if (!backToTop) {
    backToTop = document.createElement("button");
    backToTop.className = "monkki-back-to-top";
    backToTop.setAttribute("aria-label", "Scroll to top");
    backToTop.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
    document.body.appendChild(backToTop);
  }

  function handleBackToTopVisibility() {
    if (window.scrollY > 350) {
      backToTop.classList.add("is-visible");
    } else {
      backToTop.classList.remove("is-visible");
    }
  }

  window.addEventListener("scroll", handleBackToTopVisibility, { passive: true });
  handleBackToTopVisibility();

  backToTop.addEventListener("click", function (e) {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: prefersReducedMotion ? "auto" : "smooth"
    });
  });

  /* ==========================================================
     7. VIDEO PLAY BUTTON INTERACTION (Ripples & Click)
     ========================================================== */
  document.querySelectorAll(".play-button").forEach(function (playBtn) {
    playBtn.addEventListener("click", function (e) {
      if (this.getAttribute("href") === "#" || !this.getAttribute("href")) {
        e.preventDefault();
        this.style.transform = "translate(-50%, -50%) scale(0.92)";
        setTimeout(() => {
          this.style.transform = "";
        }, 220);
      }
    });
  });

  /* ==========================================================
     8. BUDDHA SCROLL MOTION (Glide Right on Scroll Down, Left on Scroll Up)
     ========================================================== */
  const picSection = document.querySelector(".pic");
  const buddhaImg = document.querySelector(".buddha-parallax");

  if (picSection && buddhaImg && !prefersReducedMotion) {
    let currentX = 0;
    let targetX = 0;
    let isTicking = false;

    function renderBuddha() {
      currentX += (targetX - currentX) * 0.12;
      buddhaImg.style.transform = `translate(calc(-50% + ${currentX.toFixed(2)}px), 0)`;

      if (Math.abs(targetX - currentX) > 0.15) {
        requestAnimationFrame(renderBuddha);
      } else {
        currentX = targetX;
        buddhaImg.style.transform = `translate(calc(-50% + ${currentX.toFixed(2)}px), 0)`;
        isTicking = false;
      }
    }

    function onScrollBuddha() {
      const rect = picSection.getBoundingClientRect();
      const windowH = window.innerHeight;

      if (rect.top < windowH && rect.bottom > 0) {
        const totalDist = windowH + rect.height;
        const currentDist = windowH - rect.top;
        const progress = Math.max(0, Math.min(1, currentDist / totalDist));
        const maxOffset = window.innerWidth < 768 ? 130 : 260;

        // Scrolling DOWN increases progress -> moves to RIGHT (+)
        // Scrolling UP decreases progress -> moves to LEFT (-)
        targetX = (progress - 0.5) * maxOffset * 2;

        if (!isTicking) {
          isTicking = true;
          requestAnimationFrame(renderBuddha);
        }
      }
    }

    window.addEventListener("scroll", onScrollBuddha, { passive: true });
    window.addEventListener("resize", onScrollBuddha, { passive: true });
    onScrollBuddha();
  }

  /* ==========================================================
     9. BUTTON CLICK RIPPLE MICRO-INTERACTION
     ========================================================== */
  const rippleButtons = document.querySelectorAll(
    ".orange-btn, .orange-button, .dom-btn, .mindfulness-button, .btn, .info-box button"
  );

  rippleButtons.forEach(function (button) {
    button.addEventListener("click", function (e) {
      const rect = button.getBoundingClientRect();
      const circle = document.createElement("span");
      const diameter = Math.max(rect.width, rect.height);
      const radius = diameter / 2;

      circle.style.width = circle.style.height = `${diameter}px`;
      circle.style.left = `${e.clientX - rect.left - radius}px`;
      circle.style.top = `${e.clientY - rect.top - radius}px`;
      circle.style.position = "absolute";
      circle.style.borderRadius = "50%";
      circle.style.transform = "scale(0)";
      circle.style.pointerEvents = "none";
      circle.style.background = "rgba(255, 255, 255, 0.4)";
      circle.style.transition = "transform 0.6s ease-out, opacity 0.6s ease-out";

      button.appendChild(circle);

      requestAnimationFrame(() => {
        circle.style.transform = "scale(2.5)";
        circle.style.opacity = "0";
      });

      setTimeout(() => {
        circle.remove();
      }, 650);
    });
  });

  /* ==========================================================
     9. SMOOTH ANCHOR LINK JUMPS WITH HEADER OFFSET
     ========================================================== */
  document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      const targetId = this.getAttribute("href");
      const targetEl = document.querySelector(targetId);
      if (targetEl) {
        e.preventDefault();
        const headerOffset = 80;
        const elementPosition = targetEl.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
          top: offsetPosition,
          behavior: prefersReducedMotion ? "auto" : "smooth"
        });
      }
    });
  });
});
