<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <title>Simple Calculator</title> 
</head> 
<body> 
 
<h2>PHP Calculator</h2> 
 
<form method="post"> 
 
    <input type="number" name="num1" step="any" placeholder="Enter first number" 
        value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; 
?>"  required> 
 
    <select name="operation" required> 
        <option value="Add" <?php if(isset($_POST['operation']) && 
$_POST['operation']=="Add") echo "selected"; ?>>+</option> 
 
        <option value="Subtract" <?php if(isset($_POST['operation']) && 
$_POST['operation']=="Subtract") echo "selected"; ?>>-</option> 
 
        <option value="Multiply" <?php if(isset($_POST['operation']) && 
$_POST['operation']=="Multiply") echo "selected"; ?>>*</option> 
 
        <option value="Divide" <?php if(isset($_POST['operation']) && 
$_POST['operation']=="Divide") echo "selected"; ?>>/</option>    </select> 
 
    <input type="number" name="num2" step="any" placeholder="Enter second number" 
        value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; 
?>" required>
<input type="submit" value="Calculate"> 
</form> 
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST")  
 
{ 
    $num1 = $_POST["num1"]; 
    $num2 = $_POST["num2"]; 
    $operation = $_POST["operation"]; 
 
    if (!is_numeric($num1) || !is_numeric($num2))  
{ 
        echo "<p style='color:red;'>Please enter valid numbers.</p>"; 
    }  
else  
   { 
 
        switch ($operation)  
{ 
            case "Add": 
                $result = $num1 + $num2; 
                break; 
 
            case "Subtract": 
                $result = $num1 - $num2; 
                break; 
 
            case "Multiply": 
                $result = $num1 * $num2; 
                break; 
 
            case "Divide": 
                if ($num2 == 0)  
                { 
                    echo "<p style='color:red;'>Error: Division by zero is not allowed.</p>"; 
                }  
              else  
                {
                           $result = $num1 / $num2; 
                } 
                break; 
            default: 
                echo "<p style='color:red;'>Invalid operation selected.</p>"; 
                break; 
        } 
 
        if (isset($result)) { 
            echo "<p><strong>Result: $result</strong></p>"; 
        } 
    } 
} 
?> 
 
</body> 
</html>x