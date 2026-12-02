<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>donation</title>
    <link rel="stylesheet" href="css/donation.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <header class="contact-hero">
        <div class="container hero-content">
            <h1>Donation</h1>
        </div>
    </header>
    <!-- SECTION 1: DONATION / SUPPORT PLANS -->
    <section class="support-section">
        <div class="section-heading">
            <span class="eyebrow">Invest in Compassion</span>
            <h1>Support Our Mission</h1>
            <p>
                Every contribution helps us spread kindness, provide support and
                create meaningful change in our communities.
            </p>
        </div>

        <div class="plans-container">
            <div class="plan-card">
                <h2>Seva Supporter</h2>
                <div class="plan-price">₹ <span>999</span></div>

                <ul>
                    <li><span>✓</span> Community Support</li>
                    <li><span>✓</span> Food Assistance</li>
                    <li><span>✓</span> Education Support</li>
                    <li><span>✓</span> Monthly Updates</li>
                    <li class="unavailable"><span>×</span> Special Events</li>
                </ul>

                <p class="plan-note">* One-time contribution</p>
                <button type="button" class="orange-button donate-btn" data-amount="999" data-purpose="Seva Supporter">Donate ₹ 999</button>
            </div>

            <div class="plan-card featured-plan">
                <h2>Compassion Partner</h2>
                <div class="plan-price">₹ <span>2,499</span></div>

                <ul>
                    <li><span>✓</span> Community Development</li>
                    <li><span>✓</span> Food & Essentials</li>
                    <li><span>✓</span> Education Programmes</li>
                    <li class="unavailable"><span>×</span> Priority Volunteering</li>
                    <li><span>✓</span> Impact Reports</li>
                </ul>

                <p class="plan-note">* Monthly contribution</p>
                <button type="button" class="orange-button donate-btn" data-amount="2499" data-purpose="Compassion Partner">Donate ₹ 2,499</button>
            </div>

            <div class="plan-card">
                <h2>Change Maker</h2>
                <div class="plan-price">₹ <span>999</span></div>

                <ul>
                    <li><span>✓</span> Community Outreach</li>
                    <li><span>✓</span> Health Initiatives</li>
                    <li><span>✓</span> Learning Opportunities</li>
                    <li><span>✓</span> Volunteer Activities</li>
                    <li class="unavailable"><span>×</span> Exclusive Events</li>
                </ul>

                <p class="plan-note">* Monthly contribution</p>
                <button type="button" class="orange-button donate-btn" data-amount="4999" data-purpose="Change Maker">Donate ₹ 4,999</button>
            </div>
        </div>

        <div class="custom-donation">
            <p>Prefer a different amount?</p>
            <button type="button" class="orange-button donate-btn" data-amount="" data-purpose="General donation">Donate Any Amount</button>
        </div>
    </section>

    <!-- SECTION 2: QUALITY OFFERS / OUR WORK -->
    <section class="offers-section">
        <div class="offers-top">
            <div class="offers-intro">
                <div>
                    <h2>Meaningful Change</h2>
                    <p>
                        Where compassion meets action, we work together to build a better
                        future for individuals and communities in need.
                    </p>

                    <a href="about.php" class="orange-button">Explore Our Work</a>
                </div>
            </div>

            <div class="offers-arch">
                <img src="static/2.jpg" alt="Volunteer lighting candles" />
            </div>

            <div class="offers-tall-image">
                <img src="static/3.jpg" alt="Community food donation" />
            </div>
        </div>

        <div class="offers-mosaic">
            <div class="mosaic-image mosaic-one">
                <img src="static/4.jpg" alt="Community prayers" />
            </div>

            <div class="mosaic-center">
                <img src="static/5.jpg" alt="Meditation and mindfulness" />
            </div>

            <div class="mosaic-image mosaic-three">
                <img src="static/2.jpg" alt="Buddhist temple artwork" />
            </div>

            <div class="mosaic-image mosaic-four">
                <img src="static/1.jpg" alt="Monk in the community" />
            </div>
        </div>
    </section>

    <!-- SECTION 3: DISCOVER TRANQUILITY / OUR INITIATIVES -->
    <section class="initiatives-section">
        <div class="initiatives-left">
            <span class="eyebrow">Creating Lasting Impact</span>

            <h2>Building a Better Tomorrow</h2>

            <p>
                Our organisation is committed to creating positive change through
                community service, education, and compassionate action. We believe
                that every individual deserves dignity, opportunity, and a chance to
                grow.
            </p>

            <p>
                Through our outreach programmes, we support people in need, encourage
                mindful living, and bring communities together to create a more caring
                and peaceful society.
            </p>

            <a href="services.php" class="orange-button">Learn More</a>
        </div>

        <div class="initiative-list">
            <div class="initiative-items">
                <img src="static/5.jpg" alt="Education support" />

                <div class="initiative-info">
                    <h3>Education for All</h3>
                    <p>Helping children access learning and brighter opportunities.</p>
                </div>
                <div class="d-flex flex-column d-init">
                    <span>
                        <h4>$ 45</h4>
                    </span>
                    <span class="initiative-tag"><button>Impact</button></span>
                </div>
            </div>

            <div class="initiative-items">
                <img src="static/4.jpg" alt="Food distribution" />

                <div class="initiative-info">
                    <h3>Food & Essentials</h3>
                    <p>Providing essential supplies and meals to families in need.</p>
                </div>
                <div class="d-flex flex-column d-init">
                    <span>
                        <h4>$ 45</h4>
                    </span>
                    <span class="initiative-tag"><button>Seva</button></span>
                </div>
            </div>

            <div class="initiative-items">
                <img src="static/3.jpg" alt="Healthcare support" />

                <div class="initiative-info">
                    <h3>Health & Wellbeing</h3>
                    <p>Promoting healthier lives through community initiatives.</p>
                </div>
                <div class="d-flex flex-column d-init">
                    <span>
                        <h4>$ 45</h4>
                    </span>
                    <span class="initiative-tag"><button>Care</button></span>
                </div>
            </div>

            <div class="initiative-items">
                <img src="static/2.jpg" alt="Community volunteers" />

                <div class="initiative-info">
                    <h3>Community Service</h3>
                    <p>Bringing people together through meaningful volunteer work.</p>
                </div>
                <div class="d-flex flex-column d-init">
                    <span>
                        <h4>$ 45</h4>
                    </span>
                    <span class="initiative-tag"><button>Join Us</button></span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 4: JOURNEY TO INNER PEACE / OUR IMPACT -->
    <section class="impact-section">
        <div class="impact-content">
            <div class="impact-intro">
                <span class="eyebrow">Together We Make a Difference</span>

                <h2>Our Journey of Compassion</h2>

                <p>
                    Every act of kindness creates a ripple of hope. Through the support
                    of our volunteers, donors, and communities, we continue working
                    towards a more peaceful and compassionate world.
                </p>

                <a href="about.php" class="orange-button">Discover Our Impact</a>
            </div>

            <div class="impact-stat">
                <div class="stat-number">45+</div>
                <h3>Community Projects</h3>
                <p>Supporting meaningful initiatives and creating positive change.</p>
            </div>

            <div class="impact-stat">
                <div class="stat-number">83+</div>
                <h3>Dedicated Volunteers</h3>
                <p>People united by kindness, service, and a shared vision.</p>
            </div>
        </div>
    </section>

    <!-- DONATION MODAL -->
    <div class="donate-modal" id="donateModal" hidden role="dialog" aria-modal="true" aria-labelledby="donateTitle">
        <div class="donate-modal__box">
            <button type="button" class="donate-modal__close" id="donateClose" aria-label="Close">&times;</button>
            <h3 id="donateTitle">Complete Your Donation</h3>
            <p class="donate-modal__purpose" id="donatePurposeLabel"></p>

            <form id="donateForm" novalidate>
                <label>Full name *
                    <input type="text" name="name" required minlength="2" autocomplete="name">
                </label>
                <label>Email *
                    <input type="email" name="email" required autocomplete="email">
                </label>
                <label>Phone
                    <input type="tel" name="phone" autocomplete="tel" placeholder="10-digit mobile number">
                </label>
                <label>Amount (₹) *
                    <input type="number" name="amount" required min="10" step="1" inputmode="numeric">
                </label>
                <label>PAN <small>(optional, for 80G receipt)</small>
                    <input type="text" name="pan" maxlength="10" autocapitalize="characters" placeholder="ABCDE1234F">
                </label>
                <input type="hidden" name="purpose">

                <div class="donate-modal__msg" id="donateMsg" role="alert"></div>
                <button type="submit" class="orange-button donate-submit" id="donateSubmit">Proceed to Pay</button>
            </form>
            <p class="donate-modal__secure">Secure payment via Razorpay (UPI, cards, netbanking)</p>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <!-- Set this to wherever the donation API is hosted (no trailing slash) -->
    <script>
        window.DONATION_API_BASE = 'donation-api';
    </script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="js/donation.js" defer></script>
</body>

</html>