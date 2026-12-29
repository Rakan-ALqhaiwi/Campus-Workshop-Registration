<?php
session_start();
include('config.php');

$id = 0;
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
}
$sql = "SELECT w.title, w.description, w.workshop_date, w.start_time, w.end_time, w.location, w.capacity, w.image, c.category_name, i.full_name AS instructor_name
        FROM workshops w
        JOIN categories c ON c.category_id=w.category_id
        JOIN instructors i ON i.instructor_id=w.instructor_id
        WHERE w.workshop_id=$id";
$result = mysqli_query($conn, $sql);
$workshop = mysqli_fetch_assoc($result);
if (!$workshop) {
  echo 'Workshop not found. <a href="workshops.php">Go back</a>';
  exit();
}
$sql = "SELECT COUNT(*) AS booked FROM registrations WHERE workshop_id=$id AND status='Registered'";
$booking_result = mysqli_query($conn, $sql);
$booking = mysqli_fetch_assoc($booking_result);
$seats = $workshop['capacity'] - $booking['booked'];
if ($seats < 0) $seats = 0;
$upcoming = ($workshop['workshop_date'] >= date('Y-m-d'));
$registered = false;
if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') {
  $student_id = $_SESSION['user_id'];
  $sql = "SELECT registration_id FROM registrations
          WHERE student_id=$student_id AND workshop_id=$id AND status='Registered'";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) $registered = true;
}
$page_title = $workshop['title'];
include('header.php');
?>
<main id="main-content">
  <section class="page-hero detail-hero">
    <div class="container"><a class="back-link" href="workshops.php">← BACK TO WORKSHOPS</a><span class="kicker"><?php echo $workshop['category_name']; ?> / CAMPUS SESSION</span>
      <h1><?php echo $workshop['title']; ?><span class="dot">.</span></h1>
      <p><?php echo $workshop['description']; ?></p>
    </div>
  </section>
  <section class="content-section detail-section">
    <div class="container detail-layout">
      <div class="detail-main"><span class="kicker dark">LEARN BY DOING</span>
        <?php if ($workshop['image'] != '') { ?>
          <img class="workshop-detail-image" src="<?php echo $workshop['image']; ?>" alt="<?php echo $workshop['title']; ?>">
        <?php } ?>
        <h2>About this workshop</h2>
        <p><?php echo $workshop['description']; ?></p>
        <div class="detail-divider"></div>
        <h3>Workshop information</h3>
        <div class="info-grid">
          <div><span>DATE</span><strong><?php echo $workshop['workshop_date']; ?></strong></div>
          <div><span>TIME</span><strong><?php echo substr($workshop['start_time'], 0, 5); ?> – <?php echo substr($workshop['end_time'], 0, 5); ?></strong></div>
          <div><span>LOCATION</span><strong><?php echo $workshop['location']; ?></strong></div>
          <div><span>INSTRUCTOR</span><strong><?php echo $workshop['instructor_name']; ?></strong></div>
          <div><span>CATEGORY</span><strong><?php echo $workshop['category_name']; ?></strong></div>
        </div>
      </div>
      <aside class="booking-panel enhanced-booking"><span class="kicker dark">YOUR NEXT LEARNING SESSION</span>
        <h3><?php echo $workshop['title']; ?></h3>
        <div class="capacity-stat"><strong><?php echo $seats; ?></strong><span>seats still available / <?php echo $workshop['capacity']; ?> total</span></div>
        <?php if (!$upcoming) { ?><p>This workshop has ended.</p>
        <?php } elseif ($registered) { ?><p class="booking-status">You're already registered.</p><a class="btn btn-secondary" href="user_home.php">MY DASHBOARD</a>
        <?php } elseif ($seats == 0) { ?><p>This workshop is fully booked.</p>
        <?php } elseif (!isset($_SESSION['role'])) { ?><p>Sign in with a student account to reserve your spot.</p><a class="btn btn-primary" href="login.php">STUDENT LOGIN ↗</a>
        <?php } elseif ($_SESSION['role'] != 'student') { ?><p>Only student accounts can register for workshops.</p><a class="btn btn-secondary" href="logout.php">LOG OUT TO SWITCH ACCOUNT</a>
        <?php } else { ?><form method="post" action="register_workshop.php"><input type="hidden" name="workshop_id" value="<?php echo $id; ?>"><button type="submit" class="btn btn-primary">RESERVE MY SEAT ↗</button></form><?php } ?>
      </aside>
    </div>
  </section>
</main><?php include('footer.php'); ?>
