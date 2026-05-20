<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "bbhc";
$port = 3307;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = mysqli_connect($host, $username, $password, $database, $port);
if (!$conn) { die("Connection failed: ". mysqli_connect_error()); }

$bookno = "";
$title = "";
$price = "";
$qty = "";
$code = 0;
$discount = 0;
$net = 0;
$total = 0;
$message = "";
$showBill = false;

if (isset($_POST['submit'])) {
    $bookno = (int) $_POST['bookno'];
    $title = $_POST['title'];
    $price = (float) $_POST['price'];
    $qty = (int) $_POST['qty'];
    $code = (int) $_POST['code'];

    $total = $price * $qty;
    if ($code == 101) {
        $discount = $total * 0.15;
    } elseif ($code == 102) {
        $discount = $total * 0.20;
    } elseif ($code == 103) {
        $discount = $total * 0.25;
    } else { 
        $discount = $total * 0.05; 
    }
    $net = $total - $discount;

    try {
        $stmt = $conn->prepare("INSERT INTO bookshop (bookno, title, price, qty, code, discount, net) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isdiidd", $bookno, $title, $price, $qty, $code, $discount, $net);
        $stmt->execute();
        $message = "<span style='color:green;'>Record inserted successfully!</span>";
        $showBill = true;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $message = "<span style='color:red;'>Error: Book Number already exists. Please use a different Book Number.</span>";
        } else {
            $message = "<span style='color:red;'>Error: ".$e->getMessage()."</span>";
        }
        $showBill = false;
    }
}
?>
<html>
<body>
    <h2>Book Shopping Form</h2>
    <form method="post">
        Book Number :<input type="text" name="bookno" value="<?php echo $bookno; ?>" required><br><br>
        Book Title :<input type="text" name="title" value="<?php echo $title; ?>" required><br><br>
        Price: <input type="number" name="price" min="1" value="<?php echo $price; ?>" required><br><br>
        Quantity:<input type="number" name="qty" min="1" value="<?php echo $qty; ?>" required><br><br>
        Book Code: 
        <select name="code">
            <option value="101" <?php if($code==101) echo "selected"; ?>>101</option>
            <option value="102" <?php if($code==102) echo "selected"; ?>>102</option>
            <option value="103" <?php if($code==103) echo "selected"; ?>>103</option>
            <option value="0" <?php if($code==0) echo "selected"; ?>>Other</option> 
        </select> <br><br>
        <input type="submit" name="submit" value="Calculate Bill">
    </form> <br><br>
    <?php
    if ($showBill) {
        echo "<h3>Bill Details</h3>";
        echo "----------<br>";
        echo "Book Number: ".$bookno."<br>";
        echo "Book Title: ".$title."<br>";
        echo "Price: ".$price."<br>";
        echo "Quantity: ".$qty."<br>";
        echo "Total Amount: ".$total."<br>";
        echo "Code: ".$code."<br>";
        echo "Discount Amount: ".$discount."<br>";
        echo "Net Bill Amount: ".$net."<br>";
    }
    if (!empty($message)) {
        echo "<br><b>$message</b>";
    }
    ?>
    <br><br>
    <a href="B7bookshop.php">Go Back</a>
</body>
</html>
<?php $conn->close(); ?>