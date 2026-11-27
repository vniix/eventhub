<?php
// schedule.php — Schedule page (2 tables)
// Owner: Lama (لمى)

include "db.php";

// Table 1 data: all events ordered by date and time
$result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date, start_time");

$pageTitle  = "Schedule";
$activePage = "schedule";
$extraCss   = "css/event.css";
include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h1>Events schedule</h1>
        <p class="page-intro">All upcoming events and ticket types in one place.</p>

        <!-- Table 1: Events schedule (from the database) -->
        <div class="schedule-section">
            <h2>Upcoming events</h2>
            <div class="table-box">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Event</th>
                            <th>Category</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . e($row["event_date"]) . '</td>';
                        echo '<td>' . e(substr($row["start_time"], 0, 5)) . '</td>';
                        echo '<td><a href="event.php?id=' . $row["id"] . '">' . e($row["title"]) . '</a></td>';
                        echo '<td><span class="cat cat-' . strtolower($row["category"]) . '">' . e($row["category"]) . '</span></td>';
                        echo '<td>' . e($row["location"]) . '</td>';
                        echo '</tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
            <p id="scheduleNote">Click an event name to see its full details.</p>
        </div>

        <!-- Table 2: Ticket types -->
        <div class="schedule-section">
            <h2>Ticket types</h2>
            <div class="table-box">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ticket</th>
                            <th>Includes</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Student</td>
                            <td>All sessions + attendance certificate</td>
                            <td>Free</td>
                        </tr>
                        <tr>
                            <td>General</td>
                            <td>All sessions</td>
                            <td>50 SAR</td>
                        </tr>
                        <tr>
                            <td>VIP</td>
                            <td>All sessions + front seats + dinner</td>
                            <td>150 SAR</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="register.php" class="register-event-btn">Register now</a>
    </div>
</section>

<?php include "includes/footer.php"; ?>
