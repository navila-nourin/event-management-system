<?php
session_start();
if (!isset($_SESSION["admin_email"])) {
    header("Location: login.php");
    exit;
}

require "db.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST["update"])) {
    $stmt = $pdo->prepare(
        "UPDATE events SET 
        event_name=?, event_type=?, event_date=?, event_time=?, 
        venue=?, organizer=?, contact=?, description=?
        WHERE id=?"
    );

    $stmt->execute([
        $_POST["event_name"],
        $_POST["event_type"],
        $_POST["event_date"],
        $_POST["event_time"],
        $_POST["venue"],
        $_POST["organizer"],
        $_POST["contact"],
        $_POST["description"],
        $id
    ]);

    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Event</title>
</head>
<body>

<h2>Update Event</h2>

<form method="POST">
    <input name="event_name" value="<?= $event['event_name'] ?>" required><br><br>
    <input name="event_type" value="<?= $event['event_type'] ?>"><br><br>
    <input type="date" name="event_date" value="<?= $event['event_date'] ?>" required><br><br>
    <input type="time" name="event_time" value="<?= $event['event_time'] ?>" required><br><br>
    <input name="venue" value="<?= $event['venue'] ?>"><br><br>
    <input name="organizer" value="<?= $event['organizer'] ?>"><br><br>
    <input name="contact" value="<?= $event['contact'] ?>"><br><br>
    <textarea name="description"><?= $event['description'] ?></textarea><br><br>
    <button name="update">Update Event</button>
</form>

</body>
</html>
