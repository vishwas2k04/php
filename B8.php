<?php
$conn = new mysqli("localhost", "root", "", "BBHC", 3306);
if ($conn->connect_error) die("Connection failed: ".$conn->connect_error);

function execQuery($sql, $types = "", $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Prepare Error: ".$conn->error."<br>Query: ".$sql);
    }
    if ($types && $params) {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        die("Execution Error: ".$stmt->error);
    }
    return $stmt;
}

function addRecord($num, $type, $cap, $status) {
    execQuery("INSERT INTO rooms (room_number, room_type, capacity, status) VALUES (?, ?, ?, ?)", "isis", [$num, $type, $cap, $status]);
    echo "Record added successfully.<br>";
}

function listRooms($status) {
    global $conn;
    $res = execQuery("SELECT * FROM rooms WHERE status = ?", "s", [$status])->get_result();
    echo "<h3>". ucfirst($status). " Rooms:</h3>";
    if ($res->num_rows) {
        while ($r = $res->fetch_assoc()) {
            echo "Room: {$r['room_number']}, Type: {$r['room_type']}, Capacity: {$r['capacity']}<br>";
        }
    } else {
        echo "No {$status} rooms.<br>";
    }
}

function updateStatus($room, $status) {
    $stmt = execQuery("UPDATE rooms SET status = ? WHERE room_number = ?", "ss", [$status, $room]);
    echo ($stmt->affected_rows > 0) ? ucfirst($status). " Successful for Room no $room.<br>" : "Room no $room is not found or already $status.<br>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room = (int)$_POST["room_number"];
    if (isset($_POST["add_record"])) {
        addRecord($room, $_POST["room_type"], (int)$_POST["capacity"], $_POST["status"]);
    } elseif (isset($_POST["check_in"])) {
        updateStatus($room, "booked");
    } elseif (isset($_POST["check_out"])) {
        updateStatus($room, "available");
    }
}
?>
<html>
<head>
    <title>Hotel Reservation</title>
</head>
<body>
    <h2>Add Room / Alter Room</h2>
    <form method="post">
        Room Number: <input type="number" min=1 max=10 name="room_number" required><br><br>
        Room Type:
        <select name="room_type" required>
            <option value="single semi">single semi</option>
            <option value="single deluxe">single deluxe</option>
            <option value="double semi">double semi</option>
            <option value="double deluxe">double deluxe</option>
            <option value="dormitory">dormitory</option>
        </select><br><br>
        Capacity: <input type="number" min=1 max=10 name="capacity" required><br><br>
        Status:
        <select name="status">
            <option value="available">available</option>
            <option value="booked">booked</option>
        </select><br><br>
        <input type="submit" name="add_record" value="AddNewRoom">
    </form>
    <h2>Check-in / Check-out</h2>
    <form method="post">
        Room Number: <input type="number" min=1 max=10 name="room_number" required><br><br>
        <input type="submit" name="check_in" value="Checkin">
        <input type="submit" name="check_out" value="Checkout">
    </form>
    <?php
    listRooms("available");
    listRooms("booked");
    ?>
</body>
</html>
<?php $conn->close(); ?>