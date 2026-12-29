<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'administrator' && $_SESSION['role'] != 'organizer')) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = (int)$_POST['category_id'];
    $date = $_POST['workshop_date'];
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $location = $_POST['location'];
    $capacity = (int)$_POST['capacity'];
    $instructor = $user_id;
    if ($_SESSION['role'] == 'administrator') {
        $instructor = (int)$_POST['instructor_id'];
    }

    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start_time) ||
        !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end_time) ||
        $end_time <= $start_time) {
        $_SESSION['error'] = 'Please enter a valid workshop time range.';
        header('Location: workshop_add.php');
        exit;
    }

    $image_path = '';
    if ($_FILES['image']['name'] != '') {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
        $image_path = "uploads/" . $image;
    }

    $sql = "INSERT INTO workshops (owner_id, title, description, category_id, instructor_id, workshop_date, start_time, end_time, location, capacity, image)
            VALUES ($user_id, '$title', '$description', $category, $instructor, '$date', '$start_time', '$end_time', '$location', $capacity, '$image_path')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Workshop saved successfully.';
    } else {
        $_SESSION['error'] = 'Could not save this workshop.';
    }
    header('Location: admin_home.php');
    exit;
}

$page_title = 'Create workshop';
$categories = mysqli_query($conn, 'SELECT category_id, category_name FROM categories ORDER BY category_name ASC');
$instructors = null;
if ($_SESSION['role'] == 'administrator') {
    $instructors = mysqli_query($conn, 'SELECT instructor_id, full_name FROM instructors ORDER BY full_name ASC');
}
include('header.php');
?>
<main id="main-content">
    <section class="page-hero short-hero">
        <div class="container"><span class="kicker">ORGANIZER PORTAL</span>
            <h1><?php echo $page_title; ?><span class="dot">.</span></h1>
        </div>
    </section>
    <section class="content-section">
        <div class="container narrow-form"><a class="back-link dark-link" href="admin_home.php">← ALL WORKSHOPS</a>
            <form method="post" enctype="multipart/form-data" class="settings-form">
                <label for="title">Title</label><input id="title" name="title" required>
                <label for="description">Description</label><textarea id="description" name="description" required rows="3"></textarea>
                <label for="category_id">Category</label><select id="category_id" name="category_id" required>
                    <?php while ($row = mysqli_fetch_assoc($categories)) { ?><option value="<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></option><?php } ?></select>
                <?php if ($_SESSION['role'] == 'administrator') { ?><label for="instructor_id">Instructor</label><select id="instructor_id" name="instructor_id" required>
                        <?php while ($row = mysqli_fetch_assoc($instructors)) { ?><option value="<?php echo $row['instructor_id']; ?>"><?php echo $row['full_name']; ?></option><?php } ?></select>
                <?php } ?><div class="two-fields">
                    <div><label for="workshop_date">Date</label><input id="workshop_date" type="date" name="workshop_date" required></div>
                    <div><label for="capacity">Capacity</label><input id="capacity" type="number" name="capacity" required value="20"></div>
                </div>
                <div class="two-fields">
                    <div><label for="start_time">Start time</label><input id="start_time" type="time" name="start_time" required value="09:00"></div>
                    <div><label for="end_time">End time</label><input id="end_time" type="time" name="end_time" required value="10:00"></div>
                </div>
                <label for="location">Location</label><input id="location" name="location" required>
                <label for="image">Workshop image (optional)</label><input id="image" type="file" name="image">
                <button name="add" type="submit" class="btn btn-primary">SAVE WORKSHOP ↗</button>
            </form>
        </div>
    </section>
</main><?php include('footer.php'); ?>
