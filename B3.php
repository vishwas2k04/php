<!DOCTYPE html>
<html>
<head>
    <title>Distance Calculator</title>
</head>
<body>
    <h2>Distance Calculator</h2>
    <form method="post">
        <p>Distance 1:</p>
        Feet: <input type="number" name="feet1" min="0" required><br><br>
        Inches: <input type="number" name="inches1" min="0" max="11" required><br><br>
        <p>Distance 2:</p>
        Feet: <input type="number" name="feet2" min="0" required><br><br>
        Inches: <input type="number" name="inches2" min="0" max="11" required><br><br>
        <input type="submit" value="Calculate">
    </form>
    <?php
    class DistanceCalculator {
        function add($f1, $i1, $f2, $i2) {
            $total = ($f1 * 12 + $i1) + ($f2 * 12 + $i2);
            return [floor($total / 12), $total % 12];
        }
        function diff($f1, $i1, $f2, $i2) {
            $total = abs(($f1 * 12 + $i1) - ($f2 * 12 + $i2));
            return [floor($total / 12), $total % 12];
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $f1 = $_POST['feet1'];
        $i1 = $_POST['inches1'];
        $f2 = $_POST['feet2'];
        $i2 = $_POST['inches2'];

        if ($f1 < 0 || $f2 < 0 || $i1 < 0 || $i2 < 0 || $i1 > 11 || $i2 > 11) {
            echo "<p style='color:red;'>Invalid input! Inches must be 0-11 and values non-negative.</p>";
        } else {
            $obj = new DistanceCalculator();
            list($sf, $si) = $obj->add($f1, $i1, $f2, $i2);
            list($df, $di) = $obj->diff($f1, $i1, $f2, $i2);
            echo "<h3>Result:</h3>";
            echo "<b>Distance 1:</b> $f1' $i1\" <br>";
            echo "<b>Distance 2:</b> $f2' $i2\" <br><br>";
            echo "<b>Sum:</b> $sf' $si\" <br>";
            echo "<b>Difference:</b> $df' $di\"";
        }
    }
    ?>
</body>
</html>