<?php
// event.php — Event details
// Owner: Lama (لمى)
// Opened from the "View details" buttons, e.g. event.php?id=3

include "db.php";

// 1) Read the event number from the link
$id = 0;
if (isset($_GET["id"])) {
    $id = (int) $_GET["id"];
}

// 2) Get this event from the database
$result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
$event = mysqli_fetch_assoc($result);

if ($event) {
    $pageTitle = $event["title"];
} else {
    $pageTitle = "Event not found";
}

$activePage = "events";
$extraCss   = "css/event.css";
include "includes/header.php";
?>

<section class="section">
    <div class="container">

        <p class="breadcrumb">
            <a href="index.php">Home</a> / <a href="events.php">Events</a> / <?php echo e($pageTitle); ?>
        </p>

        <?php if (!$event) { ?>

            <div class="empty">
                Sorry, this event was not found.
                <br><br>
                <a href="events.php" class="btn btn-dark">Back to events</a>
            </div>

        <?php } else { ?>

            <!-- Image + main information (Grid) -->
            <div class="event-details-grid">
                <img class="event-image" src="<?php echo e($event["image"]); ?>" alt="<?php echo e($event["title"]); ?>">

                <div class="event-details-card">
                    <span class="cat cat-<?php echo strtolower($event["category"]); ?>"><?php echo e($event["category"]); ?></span>
                    <h1 id="eventTitle"><?php echo e($event["title"]); ?></h1>

                    <div class="info-boxes">
                        <div class="info-box"><b>Date</b><br><?php echo e($event["event_date"]); ?></div>
                        <div class="info-box"><b>Time</b><br><?php echo e(substr($event["start_time"], 0, 5)); ?></div>
                        <div class="info-box"><b>Location</b><br><?php echo e($event["location"]); ?></div>
                        <div class="info-box"><b>Seats</b><br><?php echo e($event["seats"]); ?></div>
                    </div>

                    <div class="event-buttons">
                        <a class="register-event-btn" href="register.php?event=<?php echo $event["id"]; ?>">Register for this event</a>
                        <button class="btn btn-outline" id="showMoreBtn" onclick="toggleDetails()">Show more</button>
                    </div>
                </div>
            </div>

            <!-- Full description: hidden until the user clicks "Show more" -->
            <div class="more-details" id="moreDetails">
                <h2>About this event</h2>
                <p><?php echo e($event["description"]); ?></p>
            </div>

            <!-- Lists + video -->
            <div class="event-extra">
                <div>
                    <h2>How to attend</h2>
                    <ol class="event-steps">
                        <li>Register online from this page</li>
                        <li>Check your email for the confirmation</li>
                        <li>Bring your student ID</li>
                        <li>Arrive 15 minutes early</li>
                    </ol>
                </div>

                <div>
                    <h2>What's included</h2>
                    <ul class="event-benefits">
                        <li>Attendance certificate</li>
                        <li>Workshop materials</li>
                        <li>Coffee break</li>
                        <li>Networking session</li>
                    </ul>
                </div>

                <div>
                    <h2>Event video</h2>
                    <video class="event-video" controls>
                        <source src="media/eventhub-intro.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>

        <?php } ?>

    </div>
</section>

<script src="js/details.js"></script>

<?php include "includes/footer.php"; ?>
