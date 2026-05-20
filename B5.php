<?php
$servername = "localhost";
$UserName = "root";
$Password = "";
$dbname = "BBHC";
$port = 3306;

$conn = new mysqli($servername, $UserName, $Password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: ".$conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $msg = $_POST['msg'];

    $sql = "INSERT INTO feedback (Name, Email, Subject, Msg) VALUES ('$name', '$email','$subject','$msg')";
    if ($conn->query($sql) === TRUE) {
        echo "Feedback Submitted Successfully<br><br>";
        echo "<a href='?view=feedback'>View Latest Feedback</a><br><br>";
        echo "<a href='B5Feedback.php'>Back to Feedback Page</a>";
    } else {
        echo "Error: ". $conn->error;
    }
} else {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
</head>
<body>
    <h2>Feedback Form</h2>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Subject: <input type="text" name="subject" required><br><br>
        Message: <textarea name="msg" rows="4" required></textarea><br><br>
        <input type="submit" value="Submit Feedback">
    </form>
    <?php
    if (isset($_GET['view']) && $_GET['view'] == 'feedback') {
        $sql = "SELECT * FROM feedback ORDER BY Time DESC LIMIT 1";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo "<h3>Latest Feedback Submitted</h3>";
            while ($row = $result->fetch_assoc()) {
                echo "Name: ".$row['Name']."<br>";
                echo "Email: ".$row['Email']."<br>";
                echo "Subject: ".$row['Subject']."<br>";
                echo "Message: ".$row['Msg']."<br>";
                echo "Time: ".$row['Time']."<br>";
            }
        } else {
            echo "No feedback found.";
        }
    }
    ?>
</body>
</html>
<?php
}
$conn->close();
?>