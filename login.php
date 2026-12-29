<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        header('Location: user_home.php');
        exit;
    }
    if ($_SESSION['role'] === 'organizer' || $_SESSION['role'] === 'administrator') {
        header('Location: admin_home.php');
        exit;
    }
}

$page_title = 'Log in';
include('header.php');
?>
<main id="main-content">
    <section class="auth-section">
        <div class="container auth-wrap">
            <div class="auth-side">
                <div>
                    <span class="kicker">WELCOME TO CAMPUS</span>
                    <h1>Learn more.<br>Do more.</h1>
                    <p>Sign in to manage your workshops and campus learning.</p>
                </div>
            </div>
            <div class="auth-form-wrap">
                <div class="auth-form">
                    <span class="kicker dark">CAMPUS WORKSHOPS</span>
                    <h2>Log in to your account</h2>
                    <form action="checklogin.php" method="post" class="settings-form">
                        <label for="role">Account type</label>
                        <select name="role" id="role" required>
                            <option value="student">Student</option>
                            <option value="admin">Organizer</option>
                        </select>

                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required>

                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>

                        <button type="submit" class="btn btn-primary">LOG IN &rarr;</button>
                    </form>
                    <p>New student? <a href="register.php">Create a student account</a></p>
                    <p>Organizing workshops? <a href="register.php?type=organizer">Create an organizer account</a></p>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include('footer.php'); ?>
