<?php
session_start();
include('config.php');

$page_title = 'Explore workshops';
$search = '';
if (isset($_GET['q'])) {
  $search = $_GET['q'];
}
$category = 0;
if (isset($_GET['category'])) {
  $category = (int)$_GET['category'];
}
$from_date = '';
if (isset($_GET['date_from'])) {
  $from_date = $_GET['date_from'];
}
$today = date('Y-m-d');
$only_available = isset($_GET['available']);
$sql = "SELECT w.workshop_id, w.title, w.description, w.workshop_date, w.start_time, w.end_time, w.location, w.capacity, w.image, c.category_name
        FROM workshops w
        JOIN categories c ON c.category_id=w.category_id
        JOIN instructors i ON i.instructor_id=w.instructor_id WHERE 1=1";
if ($category > 0) {
    $sql .= " AND w.category_id=$category";
}
if ($search != '') {
    $sql .= " AND (w.title LIKE '%$search%' OR w.description LIKE '%$search%'
              OR c.category_name LIKE '%$search%' OR i.full_name LIKE '%$search%')";
}
$sql .= " ORDER BY w.workshop_date, w.start_time";
$result = mysqli_query($conn, $sql);
$cats = mysqli_query($conn, "SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
$found = 0;
include('header.php');
?>
<main id="main-content" class="discovery-page">
  <section class="page-hero discover-hero">
    <div class="container"><span class="kicker">YOUR NEXT STEP STARTS HERE</span>
      <h1>Explore workshops<span class="dot">.</span></h1>
      <p>Find a session that matches your interests and reserve a seat.</p>
    </div>
  </section>
  <section class="discover-content">
    <div class="container">
      <form class="discover-filters" action="workshops.php" method="get">
        <div class="filter-head">
          <div><span class="kicker dark">FIND YOUR SESSION</span>
            <h2>What would you like to learn?</h2>
          </div>
        </div>
        <div class="search-controls">
          <div class="field search-field"><label for="search">Search</label><input type="search" name="q" id="search" maxlength="100" value="<?php echo $search; ?>" placeholder="Try Java, HTML, or AI"></div>
          <div class="field"><label for="category">Category</label><select id="category" name="category">
              <option value="0">All categories</option>
              <?php if ($cats) {
                while ($row = mysqli_fetch_assoc($cats)) { ?>
                  <option value="<?php echo $row['category_id']; ?>" <?php if ($category == $row['category_id']) {
                                                                            echo 'selected';
                                                                          } ?>><?php echo $row['category_name']; ?></option>
              <?php }
              } ?>
            </select></div>
          <div class="field"><label for="from_date">From date</label><input id="from_date" type="date" name="date_from" value="<?php echo $from_date; ?>"></div>
          <button class="btn btn-primary search-submit" type="submit">SEARCH ↗</button>
        </div>
        <div class="filter-footer"><label class="inline-check"><input type="checkbox" name="available" value="1" <?php if ($only_available) echo 'checked'; ?>> Available seats only</label><a class="clear-link" href="workshops.php">Clear filters</a></div>
      </form>
      <div class="results-heading">
        <div><span class="kicker dark">WORKSHOP CATALOG</span>
          <h2>All campus sessions</h2>
        </div>
      </div>
      <div class="session-grid">
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
              $show = true;
              if ($from_date != '' && $row['workshop_date'] < $from_date) {
                $show = false;
              }
              $past = $row['workshop_date'] < $today;
              $id = $row['workshop_id'];
              $sql = "SELECT COUNT(*) AS booked FROM registrations WHERE workshop_id=$id AND status='Registered'";
              $booking_result = mysqli_query($conn, $sql);
              $booking = mysqli_fetch_assoc($booking_result);
              $capacity = $row['capacity'];
              $seats = $capacity - $booking['booked'];
              if ($seats < 0) $seats = 0;
              if ($only_available && ($seats == 0 || $past)) {
                $show = false;
              }
              if ($show) {
              $category_name = $row['category_name'];
              $symbol = '+';
              if ($category_name == 'Programming') $symbol = '{ }';
              if ($category_name == 'Web Development') $symbol = '&lt;/&gt;';
              if ($category_name == 'Artificial Intelligence') $symbol = 'AI';
              if ($row['title'] == 'Java Basics') $symbol = 'Java';
              if ($row['title'] == 'JavaScript Basics') $symbol = 'JS';
              if ($past) {
                $status = 'Completed';
                $state = 'is-past';
              } elseif ($seats == 0) {
                $status = 'Full';
                $state = 'is-full';
              } else {
                $status = 'Open';
                $state = 'is-open';
              }
        ?>
              <article class="session-card">
                <?php if ($row['image'] != '') { ?>
                  <a class="workshop-image-link" href="workshop.php?id=<?php echo $id; ?>">
                    <img class="workshop-image" src="<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                  </a>
                <?php } ?>
                <h3 class="workshop-cover"><a href="workshop.php?id=<?php echo $id; ?>">
                    <span class="workshop-symbol" aria-hidden="true"><?php echo $symbol; ?></span>
                    <?php echo $row['title']; ?>
                  </a></h3>
                <div class="session-content">
                  <div class="session-tags"><span class="track-tag"><?php echo $category_name; ?></span>
                    <span class="session-state <?php echo $state; ?>"><?php echo $status; ?></span>
                  </div>
                  <p class="session-description"><?php echo $row['description']; ?></p>
                  <div class="session-facts"><span>▦ <?php echo $row['workshop_date']; ?></span><span>◷ <?php echo substr($row['start_time'], 0, 5); ?>–<?php echo substr($row['end_time'], 0, 5); ?></span><span>⌖ <?php echo $row['location']; ?></span></div>
                  <div class="session-bottom"><span><?php echo $seats; ?> / <?php echo $capacity; ?> seats left</span>
                    <a class="session-view" href="workshop.php?id=<?php echo $id; ?>">View session →</a>
                  </div>
                </div>
              </article>
        <?php
              $found++;
              }
        }
        ?>
      </div>
      <?php if ($found == 0) { ?><div class="empty-state-box">
          <h3>No matching workshops</h3>
          <p>Try another search or clear your filters.</p><a class="btn btn-primary" href="workshops.php">SHOW ALL WORKSHOPS</a>
        </div><?php } ?>
    </div>
  </section>
</main><?php include('footer.php'); ?>
