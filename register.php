<?php
session_start();
include('config.php');

$account_type = $_POST['account_type'] ?? ($_GET['type'] ?? 'student');
if ($account_type !== 'student' && $account_type !== 'organizer') {
    $account_type = 'student';
}
$is_organizer = $account_type === 'organizer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $_SESSION['error'] = 'Please enter valid account details.';
        header('Location: register.php?type=' . $account_type);
        exit;
    }

    if ($is_organizer) {
        $specialty = trim($_POST['specialty'] ?? '');
        if ($specialty === '') {
            $_SESSION['error'] = 'Please enter your specialty.';
            header('Location: register.php?type=organizer');
            exit;
        }

        $check = mysqli_prepare($conn, 'SELECT instructor_id FROM instructors WHERE email = ?');
        mysqli_stmt_bind_param($check, 's', $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        $exists = mysqli_stmt_num_rows($check) > 0;
        mysqli_stmt_close($check);

        if (!$exists) {
            $insert = mysqli_prepare($conn, "INSERT INTO instructors (full_name, email, specialty, password, account_role) VALUES (?, ?, ?, ?, 'organizer')");
            mysqli_stmt_bind_param($insert, 'ssss', $name, $email, $specialty, $password);
            $created = mysqli_stmt_execute($insert);
            mysqli_stmt_close($insert);
            if ($created) {
                $_SESSION['message'] = 'Your organizer account is ready. Sign in to create your first workshop.';
                header('Location: login.php');
                exit;
            }
        }

        $_SESSION['error'] = 'Could not create this account. Check your email and try again.';
        header('Location: register.php?type=organizer');
        exit;
    }

    $university_id = trim($_POST['university_id'] ?? '');
    $major = trim($_POST['major'] ?? '');
    if ($university_id === '' || $major === '') {
        $_SESSION['error'] = 'Please complete all account details.';
        header('Location: register.php');
        exit;
    }

    $check = mysqli_prepare($conn, 'SELECT student_id FROM students WHERE university_id = ? OR university_email = ?');
    mysqli_stmt_bind_param($check, 'ss', $university_id, $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    $exists = mysqli_stmt_num_rows($check) > 0;
    mysqli_stmt_close($check);

    if (!$exists) {
        $insert = mysqli_prepare($conn, 'INSERT INTO students (university_id, full_name, university_email, major, password) VALUES (?, ?, ?, ?, ?)');
        mysqli_stmt_bind_param($insert, 'sssss', $university_id, $name, $email, $major, $password);
        $created = mysqli_stmt_execute($insert);
        mysqli_stmt_close($insert);
        if ($created) {
            $_SESSION['message'] = 'Your account was created. You can now sign in.';
            header('Location: login.php');
            exit;
        }
    }

    $_SESSION['error'] = 'This university ID or email is already registered. Check your details or sign in.';
    header('Location: register.php');
    exit;
}

$page_title = $is_organizer ? 'Create an organizer account' : 'Create a student account';
include('header.php');
?>
<main id="main-content">
    <section class="auth-section">
        <div class="container auth-wrap">
            <div class="auth-side">
                <div>
                    <?php if ($is_organizer) { ?>
                        <span class="kicker">ORGANIZER PORTAL</span>
                        <h1>Lead a workshop.</h1>
                        <p>Create an organizer profile and share workshops with campus students.</p>
                    <?php } else { ?>
                        <span class="kicker">WELCOME TO CAMPUS</span>
                        <h1>Learn. Build.<br>Connect.</h1>
                        <p>Create a student profile and join the next campus workshop.</p>
                    <?php } ?>
                </div>
            </div>
            <div class="auth-form-wrap">
                <div class="auth-form">
                    <span class="kicker dark"><?php echo $is_organizer ? 'ORGANIZER REGISTRATION' : 'STUDENT REGISTRATION'; ?></span>
                    <h2><?php echo $is_organizer ? 'Create an organizer account' : 'Create your account'; ?></h2>
                    <form method="post" action="register.php" class="settings-form">
                        <input type="hidden" name="account_type" value="<?php echo $account_type; ?>">

                        <?php if (!$is_organizer) { ?>
                            <label for="university_id">University ID</label>
                            <input id="university_id" name="university_id" required>
                        <?php } ?>

                        <label for="full_name">Full name</label>
                        <input id="full_name" name="full_name" required>

                        <label for="email"><?php echo $is_organizer ? 'Email' : 'University email'; ?></label>
                        <input id="email" type="email" name="email" required>

                        <?php if ($is_organizer) { ?>
                            <label for="specialty">Specialty</label>
                            <input id="specialty" name="specialty" required>
                        <?php } else { ?>
                            <label for="major">Major</label>
                            <input id="major" name="major" required>
                        <?php } ?>

                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required>

                        <button class="btn btn-primary" type="submit">CREATE ACCOUNT &rarr;</button>
                    </form>
                    <?php if ($is_organizer) { ?>
                        <p>Are you a student? <a href="register.php">Create a student account</a></p>
                        <p>Already registered? <a href="login.php">Sign in</a></p>
                    <?php } else { ?>
                        <p>Organizing a workshop? <a href="register.php?type=organizer">Create an organizer account</a></p>
                        <p>Already registered? <a href="login.php">Sign in</a></p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include('footer.php'); ?>