<?php
session_start();
if (!isset($_SESSION["admin_email"])) {
    header("Location: login.php");
    exit;
}

require "db.php";

if (isset($_POST["add"])) {
    $stmt = $pdo->prepare(
        "INSERT INTO events 
        (event_name, event_type, event_date, event_time, venue, organizer, contact, description)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $_POST["event_name"],
        $_POST["event_type"],
        $_POST["event_date"],
        $_POST["event_time"],
        $_POST["venue"],
        $_POST["organizer"],
        $_POST["contact"],
        $_POST["description"]
    ]);

    header("Location: dashboard.php");
    exit;
}

$events = $pdo->query("SELECT * FROM events ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Welcome Admin : <?= htmlspecialchars($_SESSION["admin_email"]) ?>
</h2>
<a class="logout" href="logout.php">Logout</a>

<h3>Add New Event</h3>

<form method="POST" class="form-box">
    <input name="event_name" placeholder="Event Name" required>
    <input name="event_type" placeholder="Event Type">
    <input type="date" name="event_date" required>
    <input type="time" name="event_time" required>
    <input name="venue" placeholder="Venue">
    <input name="organizer" placeholder="Organizer Name">
    <input name="contact" placeholder="Contact Number">
    <textarea name="description" placeholder="Event Description"></textarea>
    <button name="add" class="btn-add">Add Event</button>
</form>

<h3>All Events</h3>

<table>
<tr>
    <th>Event Name</th>
    <th>Date</th>
    <th>Time</th>
    <th>Venue</th>
    <th>Organizer</th>
    <th>Action</th>
</tr>

<?php if (count($events) > 0): ?>
<?php foreach ($events as $e): ?>
<tr>
    <td><?= htmlspecialchars($e["event_name"]) ?></td>
    <td><?= $e["event_date"] ?></td>
    <td><?= $e["event_time"] ?></td>
    <td><?= htmlspecialchars($e["venue"]) ?></td>
    <td><?= htmlspecialchars($e["organizer"]) ?></td>
    <td>
        <a class="btn-update" href="update.php?id=<?= $e['id'] ?>">Update</a>
        <a class="btn-delete" href="delete.php?id=<?= $e['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="6" style="text-align:center;">No events found</td>
</tr>
<?php endif; ?>

</table>

</body>
</html>
