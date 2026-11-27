<?php
// add_event.php - Add event
require_once "db.php";

$pageTitle = "Add event";
$activePage = "dashboard";

// Initialize errors and default values
$errors = [];

$title = "";
$description = "";
$category = "Tech";
$event_date = "";
$start_time = "";
$location = "";
$image = "images/events/placeholder.svg";
$seats = 50;

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and clean submitted values
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $event_date = trim($_POST["event_date"] ?? "");
    $start_time = trim($_POST["start_time"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $image = trim($_POST["image"] ?? "images/events/placeholder.svg");
    $seats = (int)($_POST["seats"] ?? 0);

    // Check required fields
    if ($title == "") {
        $errors[] = "Title is required.";
    }
    if ($description == "") {
        $errors[] = "Description is required.";
    }
    if ($category == "") {
        $errors[] = "Category is required.";
    }
    if ($event_date == "") {
        $errors[] = "Event date is required.";
    }
    if ($start_time == "") {
        $errors[] = "Start time is required.";
    }
    if ($location == "") {
        $errors[] = "Location is required.";
    }
    if ($seats <= 0) {
        $errors[] = "Seats must be greater than 0.";
    }

    // Insert event into database
    if (empty($errors)) {
        if ($image == "") {
            $image = "images/events/placeholder.svg";
        }

        $sql = "INSERT INTO events (title, description, category, event_date, start_time, location, image, seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $title, $description, $category, $event_date, $start_time, $location, $image, $seats);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: dashboard.php?msg=added");
            exit;
        } else {
            $errors[] = "Error saving event.";
            $stmt->close();
        }
    }
}

// Show the header only after the form was processed (so the redirect works)
include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h1>Add event</h1>

        <!-- Display validation or database errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Add event form -->
        <form method="POST" action="add_event.php">
            <p>
                <label>Title</label><br>
                <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
            </p>

            <p>
                <label>Description</label><br>
                <textarea name="description" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
            </p>

            <p>
                <label>Category</label><br>
                <select name="category">
                    <option value="Tech" <?php if ($category == "Tech") echo "selected"; ?>>Tech</option>
                    <option value="Business" <?php if ($category == "Business") echo "selected"; ?>>Business</option>
                    <option value="Design" <?php if ($category == "Design") echo "selected"; ?>>Design</option>
                    <option value="Health" <?php if ($category == "Health") echo "selected"; ?>>Health</option>
                </select>
            </p>

            <p>
                <label>Event Date</label><br>
                <input type="date" name="event_date" value="<?php echo htmlspecialchars($event_date); ?>">
            </p>

            <p>
                <label>Start Time</label><br>
                <input type="time" name="start_time" value="<?php echo htmlspecialchars($start_time); ?>">
            </p>

            <p>
                <label>Location</label><br>
                <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>">
            </p>

            <p>
                <label>Image</label><br>
                <input type="text" name="image" value="<?php echo htmlspecialchars($image); ?>">
            </p>

            <p>
                <label>Seats</label><br>
                <input type="number" name="seats" value="<?php echo htmlspecialchars((string)$seats); ?>">
            </p>

            <button type="submit">Add Event</button>
        </form>
    </div>
</section>

<?php include "includes/footer.php"; ?>