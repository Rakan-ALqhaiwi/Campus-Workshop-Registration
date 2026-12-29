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
$sql = "SELECT title FROM workshops WHERE workshop_id=$id";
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
$registrations = mysqli_query($conn, "SELECT s.full_name, s.university_id, s.university_email, r.registration_date, r.status
    FROM registrations r JOIN students s ON s.student_id=r.student_id
    WHERE r.workshop_id=$id ORDER BY r.registration_date DESC");
$page_title = 'Workshop attendees';
include('header.php');
?>
<main id="main-content">
    <section class="page-hero short-hero">
        <div class="container"><span class="kicker">ORGANIZER PORTAL</span>
            <h1>Workshop attendees<span class="dot">.</span></h1>
            <p><?php echo $w['title']; ?></p>
        </div>
    </section>
    <section class="content-section">
        <div class="container"><a href="admin_home.php" class="back-link dark-link">← BACK TO DASHBOARD</a>
            <div class="workspace-panel admin-list-panel">
                <div class="panel-heading">
                    <div>
                        <h2>Student registrations</h2>
                        <p>Registered and cancelled records for this workshop.</p>
                    </div>
                </div>
                <div class="table-shell">
                    <table class="data-table modern-table">
                        <thead>
                            <tr>
                                <th>STUDENT</th>
                                <th>UNIVERSITY ID</th>
                                <th>EMAIL</th>
                                <th>REGISTRATION DATE</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($registrations) {
                                while ($r = mysqli_fetch_assoc($registrations)) {
                            ?>
                                    <tr>
                                        <td><?php echo $r['full_name']; ?></td>
                                        <td><?php echo $r['university_id']; ?></td>
                                        <td><?php echo $r['university_email']; ?></td>
                                        <td><?php echo $r['registration_date']; ?></td>
                                        <td><span class="status <?php if ($r['status'] == 'Registered') echo 'registered';
                                                                else echo 'cancelled'; ?>"><?php echo $r['status']; ?></span></td>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main><?php include('footer.php'); ?>
