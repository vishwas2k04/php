<!DOCTYPE html> 
<html> 
     <head>    
        <title>Armstrong Number Checker</title> 
     </head> 
<body>   
    <h2>Armstrong Number Checker</h2> 
<form method="post"> 
Enter a number:   
 <input type="number" name="number" required> 
<input type="submit" value="Check"> 
</form> 
<?php 
    function isArmstrong($num)  
    { 
        $original = $num; 
        $sum = 0; 
        $digits = strlen($num); 
        while ($num > 0)  
        { 
        
            $digit = $num % 10; 
            $sum += ($digit ** $digits); 
            $num = (int)($num / 10); 
        } 
        return $original == $sum; 
    } 

    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    { 
        $input = $_POST["number"]; 
        if ($input != (int)$input || $input < 0) 
        { 
            echo "<p>Please enter a positive integer(without decimal point).</p>"; 
        } 
        elseif ($input == 0)  
        { 
            echo "<p>0 is NOT an Armstrong Number.</p>"; 
        } 
        else
        {
             if (isArmstrong($input))
            { 
                echo "<p><b>$input is an Armstrong Number.</b></p>"; 
                echo "<p>Armstrong numbers from 1 to $input:</p>"; 
                for ($i = 1; $i <= $input; $i++) 
                {  
                    if (isArmstrong($i)) 
                        echo $i . " "; 
                }          

            }
            else
            { 
                echo "<p><b>$input is NOT an Armstrong Number.</b></p>"; 
            }
        }
        unset($_POST);   
    }
?> 
</body> 
</html> 