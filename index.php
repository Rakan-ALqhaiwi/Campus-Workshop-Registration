<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Workshops | Home</title>
    <link rel="stylesheet" href="assets/css/styles.css?v=21">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <nav class="site-nav">
        <div class="container nav-inner">
            <a class="brand" href="index.php"><span class="brand-mark">C</span> CAMPUS<span class="brand-light">/WORKSHOPS</span></a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="#about">About</a>
                <a href="workshops.php">Workshops</a>
                <a class="nav-action" href="login.php">My account</a>
            </div>
        </div>
    </nav>

    <main id="main-content">
        <header class="masthead">
            <div class="container hero-layout">
                <div class="masthead-content">
                    <h1>LEARN.<br><span>BUILD.</span><br>CONNECT.</h1>
                    <p>Campus Workshops helps students discover practical learning sessions, reserve a place, and build skills with their campus community.</p>
                    <div class="hero-buttons">
                        <a class="btn btn-primary" href="workshops.php">EXPLORE WORKSHOPS &rarr;</a>
                    </div>
                </div>
            </div>
        </header>

        <section class="workshops-section home-sessions" id="about">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="kicker dark">ABOUT THE SYSTEM</span>
                        <h2>Learning starts here<span class="dot">.</span></h2>
                    </div>
                </div>
                <div class="session-grid">
                    <article class="session-card">
                        <img class="workshop-image" src="uploads/java-basics.svg" alt="Illustration for a programming workshop">
                        <h3 class="workshop-cover">Explore workshops</h3>
                        <div class="session-content">
                            <p>Browse sessions by topic and check their dates, locations, and available seats.</p>
                            <a class="text-link" href="workshops.php">View workshops &rarr;</a>
                        </div>
                    </article>
                    <article class="session-card">
                        <img class="workshop-image" src="uploads/intro-ai.svg" alt="Illustration for an artificial intelligence workshop">
                        <h3 class="workshop-cover">Register online</h3>
                        <div class="session-content">
                            <p>Create a student account and reserve a place in an upcoming campus workshop.</p>
                            <a class="text-link" href="register.php">Create an account &rarr;</a>
                        </div>
                    </article>
                    <article class="session-card">
                        <img class="workshop-image" src="uploads/web-security.svg" alt="Illustration for a cybersecurity workshop">
                        <h3 class="workshop-cover">Manage your learning</h3>
                        <div class="session-content">
                            <p>Review your registrations and keep track of the workshops you plan to attend.</p>
                            <a class="text-link" href="login.php">Student login &rarr;</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <div>
                <strong>CAMPUS<span class="muted">/WORKSHOPS</span></strong>
                <p>Learn something that matters. Build what comes next.</p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="workshops.php">Workshops</a>
                <a href="login.php">My account</a>
            </div>
        </div>
        <div class="container copyright">Campus Workshop Registration System &middot; PHP &amp; MySQL Student Project</div>
    </footer>
</body>
</html>
