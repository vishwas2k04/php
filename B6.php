<?php
$conn = mysqli_connect("localhost","root","", "bbhc", "3306") or die("Connection failed");
$msg = "";
$res = null;

if(isset($_POST['add'])){
    $id = $_POST['customer_id'];
    $chk = mysqli_query($conn, "SELECT * FROM customers WHERE customer_id=$id");
    if(mysqli_num_rows($chk) > 0){
        $msg = "Customer ID already exists";
    } else {
        mysqli_query($conn, "INSERT INTO customers (customer_id, customer_name, item_purchased, mobile_number) VALUES($id, '{$_POST['name']}', '{$_POST['item']}', '{$_POST['mob']}')");
        $msg = "Customer Added";
    }
}

if(isset($_POST['delete'])){
    mysqli_query($conn, "DELETE FROM customers WHERE customer_id={$_POST['customer_id']}");
    $msg = mysqli_affected_rows($conn) > 0 ? "Customer Deleted" : "No such ID";
}

if(isset($_POST['search'])){
    $res = mysqli_query($conn, "SELECT * FROM customers WHERE customer_id={$_POST['customer_id']}");
    if(mysqli_num_rows($res) == 0){
        $msg = "No Record Found";
        $res = null;
    }
}

if(isset($_POST['display'])){
    $res = mysqli_query($conn, "SELECT * FROM customers ORDER BY id");
    if(mysqli_num_rows($res) == 0){
        $msg = "No Records Found";
        $res = null;
    }
}

if(isset($_POST['sort'])){
    $res = mysqli_query($conn,"SELECT * FROM customers ORDER BY customer_id");
    if(mysqli_num_rows($res) == 0){
        $msg = "No Records Found";
        $res = null;
    }
}
?>
<html>
<head>
    <title>Customer Management System</title>
    <script>
    function show(id){
        ['addDiv', 'delDiv', 'searchDiv'].forEach(x => document.getElementById(x).style.display='none');
        document.getElementById(id).style.display='block';
    }
    </script>
</head>
<body>
    <h3>Customer Management System</h3>
    <p style="color:green;"><b><?= $msg ?></b></p>
    <button onclick="show('addDiv')">Add</button>
    <button onclick="show('delDiv')">Delete</button>
    <button onclick="show('searchDiv')">Search</button>
    <form method="post" style="display:inline;">
        <button name="sort">Sort</button>
        <button name="display">Display</button>
    </form> <br><br>

    <?php if($res){ ?>
    <table border="1" cellpadding="8">
        <tr><th>Customer ID</th><th>Name</th><th>Item</th><th>Mobile</th></tr>
        <?php while($r = mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?= $r['customer_id'] ?></td>
            <td><?= $r['customer_name'] ?></td>
            <td><?= $r['item_purchased'] ?></td>
            <td><?= $r['mobile_number'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
    <br>

    <div id="addDiv" style="display:none;">
        <form method="post">
            Customer ID: <input type="number" name="customer_id" required><br>
            Name:<input type="text" name="name" required><br>
            Item:<input type="text" name="item" required><br>
            Mobile:<input type="text" name="mob" pattern="[0-9]{10}" required><br>
            <input type="submit" name="add" value="Add Customer">
        </form>
    </div>

    <div id="delDiv" style="display:none;">
        <form method="post">
            Customer ID:<input type="number" name="customer_id" required><br>
            <input type="submit" name="delete" value="Delete Customer">
        </form>
    </div>

    <div id="searchDiv" style="display:none;">
        <form method="post">
            Customer ID: <input type="number" name="customer_id" required><br>
            <input type="submit" name="search" value="Search Customer">
        </form> 
    </div>
</body> 
</html>