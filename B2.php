<!DOCTYPE html>
<html>
<head>
    <title>Matrix Ops</title>
</head>
<body>
    <h2>Matrix Operations</h2>
    <form method="post">
        M1: Rows <input type="number" name="r1" min="1" required value="<?= $_POST['r1'] ?? '' ?>">
        Cols <input type="number" name="c1" min="1" required value="<?= $_POST['c1'] ?? '' ?>"><br><br>
        M2: Rows <input type="number" name="r2" min="1" required value="<?= $_POST['r2'] ?? '' ?>">
        Cols <input type="number" name="c2" min="1" required value="<?= $_POST['c2'] ?? '' ?>"><br><br>
        <button name="op" value="add">Add</button>
        <button name="op" value="mul">Multiply</button>
    </form>
    <?php
    function matrixInput($r, $c, $name, $data = []) {
        echo "<h4>$name</h4><table>";
        for ($i = 0; $i < $r; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $c; $j++) {
                $v = $data[$i][$j] ?? '';
                echo "<td><input type='number' name='{$name}[$i][$j]' value='$v' required></td>";
            }
            echo "</tr>";
        }
        echo "</table><br>";
    }

    function matrixOutput($m, $title) {
        echo "<h3>$title</h3><table border=1>";
        foreach ($m as $r) {
            echo "<tr>";
            foreach ($r as $v) echo "<td>$v</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    }

    if (isset($_POST['op'])) {
        [$r1, $c1, $r2, $c2, $op] = [$_POST['r1'], $_POST['c1'], $_POST['r2'], $_POST['c2'], $_POST['op']];
        $valid = ($op == "add" && $r1 == $r2 && $c1 == $c2) || ($op == "mul" && $c1 == $r2);
        if ($valid) {
            echo "<form method='post'>";
            foreach (['r1','c1','r2', 'c2', 'op'] as $f) echo "<input type='hidden' name='$f' value='{$_POST[$f]}'>";
            matrixInput($r1, $c1, "m1", $_POST['m1'] ?? []);
            matrixInput($r2, $c2, "m2", $_POST['m2'] ?? []);
            echo "<button name='calc'>Calculate</button></form>";
        } else {
            echo "<h3>Invalid matrix dimensions</h3>";
        }
    }

    if (isset($_POST['calc'])) {
        [$m1, $m2, $op] = [$_POST['m1'], $_POST['m2'], $_POST['op']];
        $r1 = count($m1); $c1 = count($m1[0]); $c2 = count($m2[0]);
        $res = [];
        if ($op == "add") {
            for ($i = 0; $i < $r1; $i++) {
                for ($j = 0; $j < $c1; $j++) {
                    $res[$i][$j] = $m1[$i][$j] + $m2[$i][$j];
                }
            }
            matrixOutput($res, "Result: Addition");
        }
        if ($op == "mul") {
            for ($i = 0; $i < $r1; $i++) {
                for ($j = 0; $j < $c2; $j++) {
                    $res[$i][$j] = 0;
                    for ($k = 0; $k < $c1; $k++) {
                        $res[$i][$j] += $m1[$i][$k] * $m2[$k][$j];
                    }
                }
            }
            matrixOutput($res, "Result: Multiplication");
        }
    }
    ?>
</body>
</html>