<?php
session_start();
include('config.php');
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
  header('Location: login.php');
  exit;
}
$page_title = 'My student dashboard';
$id = $_SESSION['user_id'];
$row_result = mysqli_query($conn, "SELECT full_name, university_id, university_email, major FROM students WHERE student_id=$id");
$student = mysqli_fetch_assoc($row_result);
if (!$student) {
  $_SESSION['error'] = 'Student not found.';
  header('Location: logout.php');
  exit;
}
$sql = "SELECT r.registration_id, r.workshop_id, r.status, w.title, w.location, w.workshop_date, w.start_time, w.end_time, c.category_name
        FROM registrations r
        JOIN workshops w ON w.workshop_id=r.workshop_id
        JOIN categories c ON c.category_id=w.category_id
        WHERE r.student_id=$id AND r.status='Registered'
        ORDER BY r.registration_date DESC";
$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);
$today = date('Y-m-d');
$sql = "SELECT COUNT(*) AS upcoming FROM registrations r JOIN workshops w ON r.workshop_id=w.workshop_id
        WHERE r.student_id=$id AND r.status='Registered' AND w.workshop_date >= '$today'";
$count = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($count);
$upcoming_count = $row['upcoming'];
$past_count = $total - $upcoming_count;
include('header.php');
?>
<main id="main-content" class="workspace-page">
  <section class="workspace-heading student-heading">
    <div class="container workspace-heading-inner">
      <div><span class="kicker dark">STUDENT WORKSPACE</span>
        <h1>Welcome back, <?php echo $student['full_name']; ?>.</h1>
        <p>Your workshop registrations and learning journey.</p>
      </div><a class="btn btn-primary" href="workshops.php">+ FIND A WORKSHOP</a>
    </div>
  </section>
  <div class="workspace-content">
    <div class="container">
      <div class="workspace-stats student-stats">
        <div class="stat-tile">
          <div class="stat-tile-label">REGISTERED WORKSHOPS</div><strong><?php echo $total; ?></strong><small>Current registrations</small>
        </div>
        <div class="stat-tile">
          <div class="stat-tile-label">UPCOMING WORKSHOPS</div><strong><?php echo $upcoming_count; ?></strong><small>On your calendar</small>
        </div>
        <div class="stat-tile">
          <div class="stat-tile-label">PAST WORKSHOPS</div><strong><?php echo $past_count; ?></strong><small>Completed sessions</small>
        </div>
      </div>
      <div class="workspace-grid">
        <section class="workspace-panel registrations-panel">
          <div class="panel-heading">
            <div><span class="kicker dark">YOUR SESSIONS</span>
              <h2>My registrations</h2>
            </div><a class="text-link" href="workshops.php">Explore more →</a>
          </div>
          <div class="registrations-modern">
            <?php while ($r = mysqli_fetch_assoc($result)) { ?>
              <article class="registration-item">
                <div class="date-tile"><span><?php echo $r['workshop_date']; ?></span></div>
                <div class="registration-info"><span class="track-tag"><?php echo $r['category_name']; ?></span>
                  <h3><a href="workshop.php?id=<?php echo $r['workshop_id']; ?>"><?php echo $r['title']; ?></a></h3>
                  <p><?php echo $r['location'] . ' · ' . $r['workshop_date'] . ' · ' . substr($r['start_time'], 0, 5) . '–' . substr($r['end_time'], 0, 5); ?></p>
                </div>
                <div class="registration-side"><span class="status <?php if ($r['status'] == 'Registered') echo 'registered';
                                                                    else echo 'cancelled'; ?>"><?php echo $r['status']; ?></span>
                  <?php if ($r['status'] == 'Registered' && $r['workshop_date'] >= $today) { ?><form method="post" action="cancel_registration.php"><input type="hidden" name="registration_id" value="<?php echo $r['registration_id']; ?>"><button class="subtle-button" type="submit">Cancel registration</button></form><?php } ?>
                </div>
              </article>
            <?php } ?>
            <?php if ($total == 0) { ?><div class="dashboard-empty">
                <h3>No registrations yet</h3>
                <p>Start by exploring a workshop.</p><a class="btn btn-primary" href="workshops.php">EXPLORE WORKSHOPS</a>
              </div><?php } ?>
          </div>
        </section>
        <aside class="workspace-sidebar">
          <section class="workspace-panel profile-mini">
            <div class="profile-mini-top">
              <div class="avatar-circle">S</div>
              <div>
                <h3><?php echo $student['full_name']; ?></h3><span>Student profile</span>
              </div>
            </div>
            <dl>
              <div>
                <dt>University ID</dt>
                <dd><?php echo $student['university_id']; ?></dd>
              </div>
              <div>
                <dt>Email</dt>
                <dd><?php echo $student['university_email']; ?></dd>
              </div>
              <div>
                <dt>Major</dt>
                <dd><?php echo $student['major']; ?></dd>
              </div>
            </dl><a class="text-link" href="edit_profile.php">Edit profile →</a>
          </section>
        </aside>
      </div>
    </div>
  </div>
</main>
<?php include('footer.php'); ?>
