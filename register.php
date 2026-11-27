<?php
/*
 * register.php — Register
 * Owner: Lana (لانا)
 */
require_once "db.php";

// جلب الفعاليات للقائمة المنسدلة
$events = [];
$eventsRes = mysqli_query($conn, "SELECT id, title, event_date FROM events ORDER BY event_date ASC, id ASC");
if ($eventsRes) {
    while ($row = mysqli_fetch_assoc($eventsRes)) {
        $events[] = $row;
    }
}

// استقبال رقم الفعالية من الرابط مثل register.php?event=3
$selectedEventId = isset($_GET["event"]) ? (int)$_GET["event"] : 0;

$fullName   = "";
$email      = "";
$phone      = "";
$ticketType = "Student";
$notes      = "";
$errors     = [];

// معالجة النموذج عند الإرسال (قبل طباعة header.php عشان يشتغل التحويل)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName        = trim($_POST["full_name"] ?? "");
    $email           = trim($_POST["email"] ?? "");
    $phone           = trim($_POST["phone"] ?? "");
    $selectedEventId = (int)($_POST["event_id"] ?? 0);
    $ticketType      = $_POST["ticket_type"] ?? "Student";
    $notes           = trim($_POST["notes"] ?? "");

    if ($fullName === "") {
        $errors["full_name"] = "Full name is required.";
    }

    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Enter a valid email, e.g. name@mail.com";
    }

    if ($selectedEventId <= 0) {
        $errors["event_id"] = "Please select an event.";
    }

    $allowedTickets = ["Student", "General", "VIP"];
    if (!in_array($ticketType, $allowedTickets, true)) {
        $ticketType = "Student";
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO registrations (event_id, full_name, email, phone, ticket_type) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "issss", $selectedEventId, $fullName, $email, $phone, $ticketType);

        if (mysqli_stmt_execute($stmt)) {
            $newId = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            header("Location: success.php?id=" . $newId);
            exit;
        } else {
            $errors["general"] = "Could not save registration. Please try again.";
            mysqli_stmt_close($stmt);
        }
    }
}

$pageTitle  = "Register";
$activePage = "register";
include "includes/header.php";
?>

<style>
    .register-layout {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 32px;
        align-items: start;
    }
    .register-intro p {
        color: #5B6170;
        margin-bottom: 18px;
    }
    .register-side-box {
        background: #E8EFFA;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
        color: #5B6170;
    }
    .ticket-options {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        padding-top: 6px;
    }
    .ticket-options label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 500;
        cursor: pointer;
    }
    .form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 18px;
    }
    @media (max-width: 768px) {
        .register-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="section">
    <div class="container">
        <div class="register-layout">
            <!-- العمود الأيسر: العنوان والوصف -->
            <div class="register-intro">
                <h1>Register for an event</h1>
                <p>Fill in your details. Fields marked * are required.</p>
                <div class="register-side-box">
                    <img src="images/logo.png" alt="EventHub Registration" style="max-width: 120px; margin-bottom: 12px;" onerror="this.style.display='none';">
                    <p style="margin: 0;">Reserve your seat in seconds and receive your registration confirmation.</p>
                </div>
            </div>

            <!-- العمود الأيمن: نموذج التسجيل -->
            <div class="form-card">
                <?php
                $errorCount = count($errors);
                $alertHidden = $errorCount > 0 ? "" : "display:none;";
                $alertText = isset($errors["general"])
                    ? $errors["general"]
                    : "Please fix the " . $errorCount . " error(s) below.";
                ?>
                <div id="formAlert" class="alert alert-error" style="<?php echo $alertHidden; ?>">
                    <?php echo e($alertText); ?>
                </div>

                <form id="registerForm" method="POST" action="" novalidate>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="full_name">Full name *</label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                required
                                value="<?php echo e($fullName); ?>"
                                class="<?php echo isset($errors['full_name']) ? 'input-error' : ''; ?>"
                                placeholder="Sara Ahmed"
                            >
                            <span id="fullNameError" class="error-text"><?php echo e($errors["full_name"] ?? ""); ?></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                required
                                value="<?php echo e($email); ?>"
                                class="<?php echo isset($errors['email']) ? 'input-error' : ''; ?>"
                                placeholder="name@mail.com"
                            >
                            <span id="emailError" class="error-text"><?php echo e($errors["email"] ?? ""); ?></span>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                value="<?php echo e($phone); ?>"
                                placeholder="05XXXXXXXX"
                            >
                        </div>

                        <div class="form-group">
                            <label for="event_id">Event *</label>
                            <select
                                id="event_id"
                                name="event_id"
                                required
                                class="<?php echo isset($errors['event_id']) ? 'input-error' : ''; ?>"
                            >
                                <option value="">-- Select an event --</option>
                                <?php foreach ($events as $ev): ?>
                                    <option value="<?php echo (int)$ev['id']; ?>" <?php echo ((int)$ev['id'] === $selectedEventId) ? 'selected' : ''; ?>>
                                        <?php echo e($ev['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span id="eventError" class="error-text"><?php echo e($errors["event_id"] ?? ""); ?></span>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 12px;">
                        <label>Ticket type</label>
                        <div class="ticket-options">
                            <label>
                                <input type="radio" name="ticket_type" value="Student" <?php echo ($ticketType === "Student") ? "checked" : ""; ?>>
                                Student
                            </label>
                            <label>
                                <input type="radio" name="ticket_type" value="General" <?php echo ($ticketType === "General") ? "checked" : ""; ?>>
                                General
                            </label>
                            <label>
                                <input type="radio" name="ticket_type" value="VIP" <?php echo ($ticketType === "VIP") ? "checked" : ""; ?>>
                                VIP
                            </label>
                        </div>
                    </div>

                    <div class="form-group" style="margin-top: 12px;">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Anything we should know?"><?php echo e($notes); ?></textarea>
                    </div>

                    <div class="form-group" style="margin-top: 10px;">
                        <label style="font-weight: 400; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" id="updates_agree" name="updates_agree">
                            I agree to receive event updates by email
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">Submit registration</button>
                        <button type="reset" id="resetBtn" class="btn btn-outline">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="js/validation.js"></script>
<?php include "includes/footer.php"; ?>