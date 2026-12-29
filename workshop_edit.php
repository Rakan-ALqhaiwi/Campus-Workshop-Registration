<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'administrator' && $_SESSION['role'] != 'organizer')) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
if (!isset($_GET['id'])) {
    header('Location: admin_home.php');
    exit;
}
$id = (int)$_GET['id'];
$sql = "SELECT title, description, category_id, instructor_id, workshop_date, start_time, end_time, location, capacity, image FROM workshops WHERE workshop_id=$id";
if ($_SESSION['role'] == 'organizer') {
    $sql .= " AND owner_id=$user_id";
}
$result = mysqli_query($conn, $sql);
$w = mysqli_fetch_assoc($result);
if (!$w) {
    $_SESSION['error'] = 'Workshop not found.';
    header('Location: admin_home.php');
    exit;
}

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = (int)$_POST['category_id'];
    $date = $_POST['workshop_date'];
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $location = $_POST['location'];
    $capacity = (int)$_POST['capacity'];

    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $start_time) ||
        !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end_time) ||
        $end_time <= $start_time) {
        $_SESSION['error'] = 'Please enter a valid workshop time range.';
        header("Location: workshop_edit.php?id=$id");
        exit;
    }

    $conflict_sql = "SELECT r.student_id
                     FROM registrations r
                     JOIN registrations other_r
                       ON other_r.student_id = r.student_id
                      AND other_r.status = 'Registered'
                      AND other_r.workshop_id <> r.workshop_id
                     JOIN workshops other_w ON other_w.workshop_id = other_r.workshop_id
                     WHERE r.workshop_id = ?
                       AND r.status = 'Registered'
                       AND other_w.workshop_date = ?
                       AND other_w.start_time < ?
                       AND other_w.end_time > ?
                     LIMIT 1";
    $conflict_check = mysqli_prepare($conn, $conflict_sql);
    mysqli_stmt_bind_param($conflict_check, 'isss', $id, $date, $end_time, $start_time);
    mysqli_stmt_execute($conflict_check);
    mysqli_stmt_store_result($conflict_check);
    $has_conflicting_students = mysqli_stmt_num_rows($conflict_check) > 0;
    mysqli_stmt_close($conflict_check);

    if ($has_conflicting_students) {
        $_SESSION['error'] = 'This time conflicts with another workshop for one or more registered students.';
        header("Location: workshop_edit.php?id=$id");
        exit;
    }

    if ($_FILES['image']['name'] != '') {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image);
        $image_path = "uploads/" . $image;
    } else {
        $image_path = $w['image'];
    }

    $sql = "UPDATE workshops SET title='$title', description='$description',
            category_id=$category, workshop_date='$date', start_time='$start_time', end_time='$end_time',
            location='$location', capacity=$capacity, image='$image_path'";
    if ($_SESSION['role'] == 'administrator') {
        $instructor = (int)$_POST['instructor_id'];
        $sql .= ", instructor_id=$instructor";
    }
    $sql .= " WHERE workshop_id=$id";
    if ($_SESSION['role'] == 'organizer') {
        $sql .= " AND owner_id=$user_id";
    }
    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = 'Workshop saved successfully.';
    } else {
        $_SESSION['error'] = 'Could not save this workshop.';
    }
    header('Location: admin_home.php');
    exit;
}

$page_title = 'Edit workshop';
$categories = mysqli_query($conn, 'SELECT category_id, category_name FROM categories ORDER BY category_name ASC');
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
                <label for="title">Title</label><input id="title" name="title" required value="<?php echo $w['title']; ?>">
                <label for="description">Description</label><textarea id="description" name="description" required rows="3"><?php echo $w['description']; ?></textarea>
                <label for="category_id">Category</label><select id="category_id" name="category_id" required>
                    <?php while ($row = mysqli_fetch_assoc($categories)) { ?><option value="<?php echo $row['category_id']; ?>" <?php if ($w['category_id'] == $row['category_id']) echo 'selected'; ?>><?php echo $row['category_name']; ?></option><?php } ?></select>
                <?php if ($_SESSION['role'] == 'administrator') { ?><label for="instructor_id">Instructor</label><select id="instructor_id" name="instructor_id" required>
                        <?php while ($row = mysqli_fetch_assoc($instructors)) { ?><option value="<?php echo $row['instructor_id']; ?>" <?php if ($w['instructor_id'] == $row['instructor_id']) echo 'selected'; ?>><?php echo $row['full_name']; ?></option><?php } ?></select>
                <?php } ?><div class="two-fields">
                    <div><label for="workshop_date">Date</label><input id="workshop_date" type="date" name="workshop_date" required value="<?php echo $w['workshop_date']; ?>"></div>
                    <div><label for="capacity">Capacity</label><input id="capacity" type="number" name="capacity" required value="<?php echo $w['capacity']; ?>"></div>
                </div>
                <div class="two-fields">
                    <div><label for="start_time">Start time</label><input id="start_time" type="time" name="start_time" required value="<?php echo substr($w['start_time'], 0, 5); ?>"></div>
                    <div><label for="end_time">End time</label><input id="end_time" type="time" name="end_time" required value="<?php echo substr($w['end_time'], 0, 5); ?>"></div>
                </div>
                <label for="location">Location</label><input id="location" name="location" required value="<?php echo $w['location']; ?>">
                <?php if ($w['image'] != '') { ?>
                    <label>Current image</label>
                    <img class="edit-image-preview" src="<?php echo $w['image']; ?>" alt="<?php echo $w['title']; ?>">
                <?php } ?>
                <label for="image">New workshop image (optional)</label><input id="image" type="file" name="image">
                <button name="update" type="submit" class="btn btn-primary">SAVE WORKSHOP ↗</button>
            </form>
        </div>
    </section>
</main><?php include('footer.php'); ?>
