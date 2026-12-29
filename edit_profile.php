<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header('Location: login.php');
    exit;
}
$id = $_SESSION['user_id'];
$row_result = mysqli_query($conn, "SELECT full_name, university_id, university_email, major FROM students WHERE student_id=$id");
$student = mysqli_fetch_assoc($row_result);
if (!$student) {
    header('Location: logout.php');
    exit;
}
if (isset($_POST['update'])) {
    $name = $_POST['full_name'];
    $major = $_POST['major'];
    $sql = "UPDATE students SET full_name='$name',major='$major' WHERE student_id=$id";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        $_SESSION['message'] = 'Profile updated.';
        header('Location: user_home.php');
        exit;
    }
    $_SESSION['error'] = 'Could not save the profile.';
    header('Location: edit_profile.php');
    exit;
}
$page_title = 'Edit student profile';
include('header.php');
?>
<main id="main-content">
    <section class="page-hero short-hero profile-hero">
        <div class="container"><span class="kicker">STUDENT PROFILE</span>
            <h1>Edit your profile<span class="dot">.</span></h1>
        </div>
    </section>
    <section class="content-section">
        <div class="container narrow-form">
            <form class="settings-form" action="edit_profile.php" method="post">
                <label>University ID</label><input value="<?php echo $student['university_id']; ?>" disabled>
                <label for="full_name">Full name</label><input id="full_name" name="full_name" required value="<?php echo $student['full_name']; ?>">
                <label>University email</label><input value="<?php echo $student['university_email']; ?>" disabled>
                <label for="major">Major</label><input id="major" name="major" required value="<?php echo $student['major']; ?>">
                <button class="btn btn-primary" type="submit" name="update">SAVE CHANGES</button>
            </form>
        </div>
    </section>
</main><?php include('footer.php'); ?>