<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $page_title; ?> | Campus Workshops</title>
  <link rel="stylesheet" href="assets/css/styles.css?v=21">
</head>

<body>
  <a class="skip-link" href="#main-content">Skip to content</a>
  <nav class="site-nav">
    <div class="container nav-inner">
      <a class="brand" href="index.php"><span class="brand-mark">C</span> CAMPUS<span class="brand-light">/WORKSHOPS</span></a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <?php if (isset($active)) { ?>
          <a href="#workshops">Upcoming workshops</a>
        <?php } else { ?>
          <a href="workshops.php">Workshops</a>
        <?php } ?>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'student') { ?>
          <a href="user_home.php">My dashboard</a><a href="edit_profile.php">Profile</a><a class="nav-action" href="logout.php">Log out</a>
        <?php } elseif (isset($_SESSION['role']) && ($_SESSION['role'] == 'administrator' || $_SESSION['role'] == 'organizer')) { ?>
          <a href="admin_home.php">Organizer dashboard</a><a href="workshop_add.php">Add workshop</a><a class="nav-action" href="logout.php">Log out</a>
        <?php } else { ?>
          <a href="login.php">Student login</a><a class="nav-action" href="register.php">Join campus ↗</a>
        <?php } ?>
      </div>
    </div>
  </nav>
  <?php
  if (isset($_SESSION['message']) && $_SESSION['message'] != '') {
    echo '<div class="container flash-container"><div class="alert alert-success">' . $_SESSION['message'] . '</div></div>';
    $_SESSION['message'] = '';
  }
  if (isset($_SESSION['error']) && $_SESSION['error'] != '') {
    echo '<div class="container flash-container"><div class="alert alert-error">' . $_SESSION['error'] . '</div></div>';
    $_SESSION['error'] = '';
  }
  ?>