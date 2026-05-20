A1.html 
----------
<!DOCTYPE html> 
<html lang="en"> 
<head> 
<title>Contact Form</title> 
</head> 
<body>   
   <h2>Contact Form</h2> 

<form action="Submit.php" method="post"> 

<label for="name">Name:</label>   
<br> 
<input type="text" id="name" name="name" required>     
<br><br> 

<label for="email">Email:</label>      
<br> 
<input type="email" id="email" name="email" required>       
<br><br> 

<label for="message">Message:</label>       
 <br> 
<textarea id="message" name="message" rows="4" required></textarea> 
<br><br> 

<input type="submit" value="Submit"> 
</form> 
</body> 
</html>


Submit.php
--------------
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{ 
  $name = $_POST["name"] ?? ""; 
  $email = $_POST["email"] ?? ""; 
  $message = $_POST["message"] ?? ""; 

  if (!filter_var($email, FILTER_VALIDATE_EMAIL))  
  { 
    echo "<h3>Invalid Email Format </h3>"; 
    exit(); 
  }

  echo "<h2>Form Submission Result</h2>"; 
  echo "<p><strong>Name:</strong> $name</p>"; 
  echo "<p><strong>Email:</strong> $email</p>"; 
  echo "<p><strong>Message:</strong> $message</p>"; 
}  
else 
{ 
  echo "<p>Access denied.</p>";
} 
?> 
