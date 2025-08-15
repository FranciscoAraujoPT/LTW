<?php

declare(strict_types=1);
require_once(__DIR__ . '/../utils/session.php');

?>
<?php function drawHead(array $listOfCss)
{ ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>TalentLinker</title>
        <?php foreach ($listOfCss as $css): ?>
            <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    </head>

    <body>
    <?php } ?>


    <?php function drawHeader(Session $session)
    { ?>
        <header>
            <a href="index.php"><img id="logo" src="../images/talentlinker-logo.png" alt="Logo image"></a>
            <button class="hamburger" onclick="toggleMobileMenu()">☰</button>
            <ul class="navbar">
                <li><a href="all_services.php">Services</a></li>
                <li><a href="creators.php">Creators</a></li>
            </ul>
            <div class="accountButtons">
                <?php if ($session->isLoggedIn()): ?>
                    <div class="profile-menu-wrapper">
                        <img src="<?= htmlspecialchars($session->getAvatarPath()) ?>" alt="Perfil" class="profile-avatar"
                            onclick="toggleProfileMenu()" loading="lazy">
                        <div id="profile-menu" class="profile-menu hidden">
                            <a href="/pages/profile.php?id=<?= $session->getId() ?>">My Profile</a>
                            <a href="/pages/edit_profile.php">Edit Profile</a>
                            <a href="/pages/messages.php">Messages</a>
                            <a href="/pages/purchased_services.php">My Purchases</a>
                            <a href="/pages/creator_dashboard.php">My Sales</a>
                            <?php if ($session->isAdmin()): ?>
                                <a href="/pages/admin.php">Admin Panel</a>
                            <?php endif; ?>
                            <a href="/actions/logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <button class="logIn" onclick="openPopup('login')">Log In</button>
                    <button class="signIn" onclick="openPopup('signup')">Sign In</button>
                <?php endif; ?>
            </div>
        </header>
        <!-- Mobile Side Menu -->
        <div id="mobileSideMenu" class="mobile-side-menu hidden">

            <button class="close-btn" onclick="toggleMobileMenu()">✕</button>

            <nav>
                <ul>
                    <li class="menu-home"><a href="/pages/index.php">Home</a></li>
                    <li><a href="all_services.php">Services</a></li>
                    <li><a href="creators.php">Creators</a></li>
                    <?php if ($session->isLoggedIn()): ?>
                        <li><a href="/pages/profile.php?id=<?= $session->getId() ?>">My Profile</a></li>
                        <li><a href="/pages/edit_profile.php">Edit Profile</a></li>
                        <li><a href="/pages/messages.php">Messages</a></li>
                        <li><a href="/pages/purchased_services.php">My Purchases</a></li>
                        <li><a href="/pages/creator_dashboard.php">My Sales</a></li>
                        <?php if ($session->isAdmin()): ?>
                            <li><a href="/pages/admin.php">Admin Panel</a></li>
                        <?php endif; ?>
                        <li><a href="/actions/logout.php" class="logout-link">Logout</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php if (!$session->isLoggedIn()): ?>
                <div class="auth-buttons">
                    <button class="logIn" onclick="openPopup('login'); toggleMobileMenu();">Log In</button>
                    <button class="signIn" onclick="openPopup('signup'); toggleMobileMenu();">Sign Up</button>
                </div>
            <?php endif; ?>
        </div>


        <!-- Popups for mobile log in / sign in -->
        <div id="popupContainer" class="popup-container hidden">
            <div class="popup-overlay"></div>
            <div class="popup-content" id="popupLogin" style="display: none;">
                <form class="form" id="loginForm" method="POST" action="../actions/login.php">
                    <h2 class="form_title">Log in to Website</h2>
                    <span class="form__span">Use your email account</span>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                    <input class="form__input" type="text" placeholder="Email" name="Email" required>
                    <input class="form__input" type="password" placeholder="Password" name="Password" required>
                    <a class="form__link" href="#">Forgot your password?</a>
                    <button class="form__button button submit">LOG IN</button>
                </form>
            </div>

            <div class="popup-content" id="popupSignup" style="display: none;">
                <form class="form" id="signupForm" method="POST" action="../actions/signup.php">
                    <h2 class="form_title">Create Account</h2>
                    <span class="form__span">Use email for registration</span>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                    <input class="form__input" type="text" placeholder="Name" name="Name" required>
                    <input class="form__input" type="email" placeholder="Email" name="Email" required>
                    <input class="form__input" type="password" placeholder="Password" name="Password" required>
                    <input class="form__input" type="password" placeholder="Confirm Password" name="Confirm_password"
                        required>
                    <button class="form__button button submit">SIGN UP</button>
                </form>
            </div>
        </div>
    <?php } ?>



    <?php function drawLoginSignupForm(Session $session)
    { ?>
        <div class="popUp">
            <div class="background"></div>
            <div class="accountLogSign">
                <div class="formBox  formBox1" id="formBox1">
                    <form class="form" id="form1" method="POST" action="../actions/signup.php">
                        <h2 class="form_title title">Create Account</h2>
                        <span class="form__span">Use email for registration</span>
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                        <input class="form__input" type="text" placeholder="Name" name="Name" required>
                        <input class="form__input" type="text" placeholder="Email" name="Email" required>
                        <input class="form__input" type="password" placeholder="Password" name="Password" required>
                        <input class="form__input" type="password" placeholder="Confirm Password" name="Confirm_password"
                            required>
                        <button class="form__button button submit">SIGN UP</button>
                    </form>
                </div>
                <div class="formBox  formBox2" id="formBox2">
                    <form class="form" id="form2" method="POST" action="../actions/login.php">
                        <h2 class="form_title title">Log in to Website</h2>
                        <span class="form__span">Use your email account</span>
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                        <input class="form__input" type="text" placeholder="Email" name="Email" required>
                        <input class="form__input" type="password" placeholder="Password" name="Password" required>
                        <a class="form__link">Forgot your password?</a>
                        <button class="form__button button submit">LOG IN</button>
                    </form>
                </div>
                <div class="switch" id="switch-cnt">
                    <div class="switch__circle"></div>
                    <div class="switch__circle switch__circle_position2"></div>
                    <div class="switch__container" id="switch-container1">
                        <h2 class="switch__title title">Welcome Back!</h2>
                        <p class="switch__description description">To keep connected with us please login with your
                            personal
                            info</p>
                        <button class="switch__button button switch-btn">LOG IN</button>
                    </div>
                    <div class="switch__container is_hidden" id="switch-container2">
                        <h2 class="switch__title title">Hello Friend!</h2>
                        <p class="switch__description description">Enter your personal details and start journey with us
                        </p>
                        <button class="switch__button button switch-btn">SIGN UP</button>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php function drawFooter(array $listOfScripts)
    { ?>
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-section brand">
                    <h2>TalentLinker</h2>
                    <p>Connecting talent with opportunity.</p>
                </div>
                <div class="footer-section links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="/pages/about.php">About Us</a></li>
                        <li><a href="/pages/all_services.php">Services</a></li>
                        <li><a href="/pages/contact.php">Contact</a></li>
                        <li><a href="/pages/privacy.php">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-section contact">
                    <h3>Contact</h3>
                    <p>Email: <a href="mailto:support@talentlinker.com">support@talentlinker.com</a></p>
                    <p>Phone: <a href="tel:+15551234567">+1 (555) 123-4567</a></p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <span id="year"></span> TalentLinker. All rights reserved.</p>
            </div>
        </footer>

        <?php foreach ($listOfScripts as $script): ?>
            <script src="<?= $script ?>"></script>
        <?php endforeach; ?>
    </body>

    </html>
<?php } ?>

<?php function drawWelcome(Session $session)
{ ?>
    <main class="landing-page">
        <section class="hero"
            style="background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?fit=crop&w=1950&q=80');">
            <div class="hero-content">
                <h1>Welcome to TalentLinker</h1>
                <p>Connect with top-tier professionals and get your job done efficiently.</p>
                <?php if (!$session->isLoggedIn()) { ?>
                    <button class="btn-primary">Join Now</button>
                <?php } ?>
            </div>
        </section>
        <section class="features">
            <h2>Why Choose TalentLinker?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <img src="https://img.icons8.com/ios-filled/50/000000/verified-account.png" alt="Verified Experts">
                    <h3>Verified Experts</h3>
                    <p>Work with trusted and skilled professionals across multiple domains.</p>
                </div>
                <div class="feature-card">
                    <img src="https://img.icons8.com/ios-filled/50/000000/easy.png" alt="Effortless Booking">
                    <h3>Effortless Booking</h3>
                    <p>Seamlessly connect with experts through an intuitive platform.</p>
                </div>
                <div class="feature-card">
                    <img src="/images/icons/envelope-solid.svg" alt="24/7 Support">
                    <h3>24/7 Support</h3>
                    <p>Our support team is here to help you anytime you need it.</p>
                </div>
            </div>
        </section>

        <section class="call-to-action">
            <h2>Start Finding or Offering Services Today</h2>
            <a href="/pages/all_services.php" class="btn-secondary">Browse Services</a>
        </section>
    </main>
<?php } ?>

<?php function drawError404()
{ ?>
    <div class="error404">
        <img src="/images/icons/404.png" alt="404 Error Icon">
        <p>Sorry, we couldn't find that page.</p>
        <a href="/pages/index.php" class="error404Button">Go to Home</a>
    </div>
<?php } ?>

<?php function showErrorMessages($messages)
{
    if (!empty($messages)) {
        echo '<div class="flash-wrapper">';
        foreach ($messages as $message) {
            echo '<div class="message ' . htmlspecialchars($message['type']) . '">'
                . htmlspecialchars($message['text']) .
                '</div>';
        }
        echo '</div>';
    }
} ?>

<?php function drawAboutUs()
{ ?>
    <main class="page-content">
        <section class="hero">
            <h1>About TalentLinker</h1>
            <p>Your gateway to connecting professionals and clients with the right skills at the right time.</p>
        </section>

        <section class="content">
            <h2>Who We Are</h2>
            <p>TalentLinker is a platform that bridges the gap between talented freelancers and businesses in need of
                their
                expertise. We’re committed to creating a transparent, efficient, and user-friendly ecosystem for
                services.
            </p>

            <h2>Our Mission</h2>
            <p>To empower professionals by providing them with visibility, opportunity, and tools for success—while
                giving
                clients a place to find trusted services easily.</p>

            <h2>Why Choose Us</h2>
            <ul>
                <li>Trusted and vetted professionals</li>
                <li>Secure transactions</li>
                <li>Simple, modern interface</li>
                <li>Built for freelancers and clients alike</li>
            </ul>
        </section>
    </main>
<?php } ?>

<?php function drawContactUs(Session $session)
{ ?>
    <main class="page-content">
        <section class="hero">
            <h1>Contact Us</h1>
            <p>Have questions or need help? We’re here to assist you.</p>
        </section>

        <section class="content">
            <form action="/actions/send_contact.php" method="POST" class="contact-form">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->generateCSRFToken()) ?>">
                <label for="name">Your Name</label>
                <input type="text" name="name" id="name" required>

                <label for="email">Your Email</label>
                <input type="email" name="email" id="email" required>

                <label for="message">Message</label>
                <textarea name="message" id="message" rows="6" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>
<?php } ?>

<?php function drawPrivacy()
{ ?>
    <main class="page-content">
        <section class="hero">
            <h1>Privacy Policy</h1>
            <p>Your privacy is important to us. Here's how we handle your data.</p>
        </section>

        <section class="content">
            <h2>1. Information We Collect</h2>
            <p>We collect personal information you provide to us when registering, using services, or contacting us.
                This
                includes name, email, and other relevant contact info.</p>

            <h2>2. How We Use Your Information</h2>
            <p>We use your data to provide services, process transactions, improve the platform, and communicate
                updates. We
                never sell your information.</p>

            <h2>3. Data Protection</h2>
            <p>We implement robust security measures to protect your data from unauthorized access or disclosure.</p>

            <h2>4. Cookies</h2>
            <p>We use cookies to enhance your experience. You can choose to disable cookies through your browser
                settings.
            </p>

            <h2>5. Changes to This Policy</h2>
            <p>We may update this policy from time to time. We will notify users of significant changes through the
                website
                or email.</p>
        </section>
    </main>
<?php } ?>