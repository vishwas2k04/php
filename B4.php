B4Login.php
--------------------
<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "bbhc";
$port = 3306;

$conn = mysqli_connect($servername, $username, $password, $database, $port);
if(!$conn) {
    die("Connection failed: ".mysqli_connect_error());
}

if(isset($_SESSION['username'])) {
    header("Location:B4Welcome.php");
    exit();
}

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);
    if(mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $username;
        header("Location: B4Welcome.php");
        exit();
    } else {
        echo "<p style='color:red'>Invalid Username or Password</p>";
    }
}
?>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login Form</h2>
    <form method="post">
        Username:<br>
        <input type="text" name="username" required><br><br>
        Password:<br>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>
</html>


B4Welcome.php
------------------
<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: B4Login.php");
    exit();
}

if(isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_destroy();
    header("Location:B4Login.php");
    exit();
}
?>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Successfully Logged In</h2>
    Welcome <?php echo $_SESSION['username']; ?>
    <br><br>
    <a href="B4Welcome.php?logout=1">Logout</a>
</body>
</html>