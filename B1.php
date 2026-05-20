b1.php
-------------
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
</head>
<body>
    <h2>Student Registration Form</h2>
    <form action="b1Process.php" method="post">
        First Name: <input type="text" name="firstname" id="firstname" required><br><br>
        Last Name: <input type="text" name="lastname" id="lastname" required><br><br>
        <div style="display: flex; align-items:center;">
            Address: <textarea name="address" id="address" rows="4" cols="30" required></textarea>
        </div><br><br>
        Email: <input type="email" name="email" id="email"><br><br>
        Mobile: <input type="tel" name="mobile" id="mobile" pattern="[0-9]{10}" title="Please enter a 10 digit mobile number" required><br><br>
        City: <input type="text" name="city" id="city" required><br><br>
        State: <input type="text" name="state" id="state" required><br><br>
        Gender:<br>
        <input type="radio" name="gender" value="Male" id="male" required> Male<br>
        <input type="radio" name="gender" value="Female" id="female" required> Female<br><br>
        Hobbies:<br>
        <input type="checkbox" name="hobbies[]" id="reading" value="Reading">Reading:<br>
        <input type="checkbox" name="hobbies[]" id="sports" value="Sports"> Sports:<br>
        <input type="checkbox" name="hobbies[]" id="music" value="Music"> Music:<br>
        <input type="checkbox" name="hobbies[]" id="other" value="other"> Other:<br><br>
        Blood group: 
        <select name="bloodgroup" id="bloodgroup" required>
            <option value="">Select</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select><br><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>


b1process.php
---------------
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        echo "<p><strong>First Name: </strong>".$_POST['firstname']."</p>";
        echo "<p><strong>Last Name: </strong>".$_POST['lastname']."</p>";
        echo "<p><strong>Address: </strong>".$_POST['address']."</p>";
        echo "<p><strong>Email:</strong>".$_POST['email']."</p>";
        echo "<p><strong>Mobile: </strong>".$_POST['mobile']."</p>";
        echo "<p><strong>City: </strong>".$_POST['city']."</p>";
        echo "<p><strong>State: </strong>".$_POST['state']."</p>";
        echo "<p><strong>Gender: </strong>".$_POST['gender']."</p>";
        echo "<p><strong>Hobbies: </strong>".implode(", ",$_POST['hobbies'])."</p>";
        echo "<p><strong>Blood group: </strong>".$_POST['bloodgroup']."</p>";
    }
    ?>
</body>
</html>