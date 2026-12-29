<?php
session_start();
include('config.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'administrator' && $_SESSION['role'] != 'organizer')) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$page_title = 'Organizer dashboard';
$today = date('Y-m-d');

$sql = "SELECT COUNT(*) AS total FROM workshops";
if ($_SESSION['role'] == 'organizer') {
    $sql .= " WHERE owner_id=$user_id";
}
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$total_count = $row['total'];

$sql = "SELECT COUNT(*) AS booked FROM registrations r
        JOIN workshops w ON w.workshop_id=r.workshop_id WHERE r.status='Registered'";
if ($_SESSION['role'] == 'organizer') {
    $sql .= " AND w.owner_id=$user_id";
}
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$booked_count = $row['booked'];

$sql = "SELECT COUNT(*) AS upcoming FROM workshops WHERE workshop_date >= '$today'";
if ($_SESSION['role'] == 'organizer') {
    $sql .= " AND owner_id=$user_id";
}
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$upcoming_count = $row['upcoming'];

$search = '';
if (isset($_GET['q'])) {
    $search = $_GET['q'];
}
$sql = "SELECT w.workshop_id, w.title, w.workshop_date, w.start_time, w.end_time, w.location, w.capacity, w.image, c.category_name, i.full_name AS instructor_name
        FROM workshops w
        JOIN categories c ON c.category_id=w.category_id
        JOIN instructors i ON i.instructor_id=w.instructor_id WHERE 1=1";
if ($_SESSION['role'] == 'organizer') {
    $sql .= " AND w.owner_id=$user_id";
}
if ($search != '') {
    $sql .= " AND (w.title LIKE '%$search%' OR c.category_name LIKE '%$search%')";
}
$sql .= " ORDER BY w.workshop_date, w.start_time";
$result = mysqli_query($conn, $sql);
if ($_SESSION['role'] == 'administrator') {
    $role_label = 'Admin';
    $heading = 'All workshops';
} else {
    $role_label = 'Organizer';
    $heading = 'My workshops';
}
include('header.php');
?>
<main id="main-content" class="workspace-page organizer-workspace">
    <section class="workspace-heading organizer-heading">
        <div class="container workspace-heading-inner">
            <div><span class="kicker dark">ORGANIZER PORTAL</span>
                <h1>Workshop overview<span class="dot">.</span></h1>
                <p>Manage sessions and track student registrations.</p>
            </div><a href="workshop_add.php" class="btn btn-primary">+ CREATE WORKSHOP</a>
        </div>
    </section>
    <div class="workspace-content">
        <div class="container">
            <div class="workspace-stats organizer-stats">
                <div class="stat-tile">
                    <div class="stat-tile-label">TOTAL WORKSHOPS</div><strong><?php echo $total_count; ?></strong><small>All sessions</small>
                </div>
                <div class="stat-tile">
                    <div class="stat-tile-label">UPCOMING</div><strong><?php echo $upcoming_count; ?></strong><small>On the calendar</small>
                </div>
                <div class="stat-tile">
                    <div class="stat-tile-label">CONFIRMED SIGNUPS</div><strong><?php echo $booked_count; ?></strong><small>Active reservations</small>
                </div>
                <div class="stat-tile">
                    <div class="stat-tile-label">YOUR ROLE</div><strong><?php echo $role_label; ?></strong><small><?php echo $_SESSION['name']; ?></small>
                </div>
            </div>
            <section class="workspace-panel admin-list-panel">
                <div class="panel-heading admin-toolbar">
                    <div><span class="kicker dark">SESSION MANAGEMENT</span>
                        <h2><?php echo $heading; ?></h2>
                        <p>View, edit, and review attendees.</p>
                    </div>
                    <form action="admin_home.php" method="get" class="admin-search"><label for="q" class="sr-only">Search</label><input id="q" type="search" name="q" value="<?php echo $search; ?>" placeholder="Search workshops…"><button type="submit">⌕</button></form>
                </div>
                <div class="table-shell">
                    <table class="data-table modern-table">
                        <thead>
                            <tr>
                                <th>WORKSHOP</th>
                                <th>DATE & LOCATION</th>
                                <th>RESERVATIONS</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($w = mysqli_fetch_assoc($result)) {
                                $id = $w['workshop_id'];
                                $sql = "SELECT COUNT(*) AS booked FROM registrations WHERE workshop_id=$id AND status='Registered'";
                                $booking_result = mysqli_query($conn, $sql);
                                $booking = mysqli_fetch_assoc($booking_result);
                                $seats = $w['capacity'] - $booking['booked'];
                                if ($seats < 0) $seats = 0;
                            ?>
                                <tr>
                                    <td>
                                        <div class="admin-workshop-name"><?php if ($w['image'] != '') { ?><img class="admin-workshop-thumb" src="<?php echo $w['image']; ?>" alt="<?php echo $w['title']; ?>"><?php } else { ?><span class="mini-category">W</span><?php } ?><span><strong><?php echo $w['title']; ?></strong><small><?php echo $w['category_name'] . ' · ' . $w['instructor_name']; ?></small></span></div>
                                    </td>
                                    <td><strong><?php echo $w['workshop_date']; ?> · <?php echo substr($w['start_time'], 0, 5); ?>–<?php echo substr($w['end_time'], 0, 5); ?></strong><small><?php echo $w['location']; ?></small></td>
                                    <td><strong><?php echo $booking['booked']; ?> / <?php echo $w['capacity']; ?></strong><small><?php echo $seats; ?> seats free</small></td>
                                    <td><?php if ($w['workshop_date'] >= $today) { ?>
                                            <span class="table-state open">Upcoming</span>
                                        <?php } else { ?>
                                            <span class="table-state closed">Completed</span>
                                        <?php } ?>
                                    </td>
                                    <td class="actions-cell">
                                        <a href="workshop_edit.php?id=<?php echo $id; ?>">Edit</a>
                                        <a href="attendees.php?id=<?php echo $id; ?>">Attendees</a>
                                        <details>
                                            <summary>Delete</summary>
                                            <form method="post" action="workshop_delete.php">
                                                Delete this workshop and its registrations?
                                                <button type="submit" name="workshop_id" value="<?php echo $id; ?>">Confirm deletion</button>
                                            </form>
                                        </details>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</main><?php include('footer.php'); ?>
