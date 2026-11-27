<?php
/*
 * success.php — Registration successful
 * Owner: Lana (لانا)
 */
require_once "db.php";

$registrationId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$registration   = null;

if ($registrationId > 0) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT r.*, e.title, e.event_date, e.start_time
         FROM registrations r
         JOIN events e ON r.event_id = e.id
         WHERE r.id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $registrationId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res) {
        $registration = mysqli_fetch_assoc($res);
    }
    mysqli_stmt_close($stmt);
}

$pageTitle  = "Registration successful";
$activePage = "register";
include "includes/header.php";
?>

<style>
    .success-card {
        max-width: 580px;
        margin: 0 auto;
        text-align: center;
    }
    .success-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #E6F4EA;
        color: #1E7A46;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: bold;
    }
    .success-subtitle {
        color: #5B6170;
        margin-bottom: 20px;
    }
    .success-card .table-box {
        text-align: left;
        margin: 20px 0;
    }
    .success-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 22px;
    }
</style>

<section class="section">
    <div class="container">
        <div class="form-card success-card">
            <?php if ($registration): ?>
                <div class="success-icon" aria-hidden="true">✓</div>
                <h1>Registration successful!</h1>
                <p class="success-subtitle">
                    Thank you, <?php echo e($registration["full_name"]); ?>. Your seat is booked.
                </p>

                <div class="alert alert-success">
                    Your registration has been confirmed and saved.
                </div>

                <div class="table-box">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th colspan="2">Your registration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Registration no.</strong></td>
                                <td>#<?php echo (int)$registration["id"]; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Event</strong></td>
                                <td><?php echo e($registration["title"]); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Date</strong></td>
                                <td>
                                    <?php
                                    echo e(date("d M Y", strtotime($registration["event_date"])));
                                    if (!empty($registration["start_time"])) {
                                        echo " - " . e(date("g:i A", strtotime($registration["start_time"])));
                                    }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Ticket</strong></td>
                                <td><?php echo e($registration["ticket_type"]); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="success-actions">
                    <a href="events.php" class="btn btn-dark">Back to events</a>
                    <a href="index.php" class="btn btn-outline">Go home</a>
                </div>

            <?php else: ?>
                <div class="alert alert-error">
                    Registration record not found. Please register for an event first.
                </div>
                <div class="success-actions">
                    <a href="register.php" class="btn">Go to Register</a>
                    <a href="events.php" class="btn btn-outline">Back to events</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>