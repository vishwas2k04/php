//A3Index.php 

<?php 
session_start(); 
if(isset($_SESSION['username'])) 
{ 
    header("Location:A3Welcome.php"); 
    exit(); 
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{ 
    $username=$_POST["username"]; 
    $password=$_POST["password"]; 
    if($username==="BBHC" && $password==="IIIBCA") 
    { 
        Else 
        { 
            $_SESSION['username']=$username; 
            header("Location:A3Welcome.php"); 
            exit(); 
        } 
        $error_message="Invalid Username or password please try again"; 
    }    
} 
?> 

<!DOCTYPE html> 
<html> 
<head> 
<title>Login</title>   </head> 
<body>  <h2>Login</h2> 
<form action="" method="post"> 
Username:       
<br><br> 
<br>        
<input type="text" id="username" name="username" required> 
Password:        <br>   
<input type="password" id="password" name="password" required> 
<br><br> 
<input type="submit" value="Login">        <br> 
<?php  
if(isset($error_message)) 
{     ?> 
<p style="color:red;">     <?php echo $error_message;?></p>
<?php 
}?> 
</form> 
</body> 
</html> 

//A3Welcome.php 

<?php 
session_start(); 
<?php echo $error_message;?></p> 
if(!isset($_SESSION['username'])) 
{ 
} 
header("Location:A3Index.php"); 
exit(); 
if(isset($_GET['logout']) && $_GET['logout']==1)  
{
    $_SESSION=array(); 
session_destroy(); 
header("Location:A3Index.php"); 
exit(); 
} 
?> 
<!DOCTYPE html> 
<head>     <title>Welcome</title>     
<body> 
</head> 
<h2>Welcome :  <?php echo $_SESSION['username'];?></h2>    <br> 
<p> You are Logged In Successfully, This is a secured area.</p>    <br> 
<a href="A3Welcome.php?logout=1">Logout</a>  
</body> 
</html>