<!DOCTYPE html>
<html>
<head>
    <title>Word Frequency Analyzer</title>
</head>
<body>
    <h2>Word Frequency Analyzer</h2>
    <form method="post">
        Enter a string:
        <input type="text" name="text" required value="<?= $_POST['text'] ?? '' ?>">
        <button type="submit" name="analyze">Analyze</button>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $originalText = $_POST["text"];
        $text = strtolower($originalText);
        $words = preg_split('/\s+/', trim($text));
        $count = array_count_values($words);

        if (isset($_POST["asc"])) {
            asort($count);
        } elseif (isset($_POST["desc"])) {
            arsort($count);
        }

        echo "<h3>Word Frequencies:</h3>";
        foreach ($count as $word => $c) {
            echo "$word: $c times<br>";
        }

        $max = max($count);
        $min = min($count);
        $mostWords = array_keys($count, $max);
        $leastWords = array_keys($count, $min);
        $most = implode(", ", $mostWords);
        $least = implode(", ", $leastWords);

        echo "<br><b>The most used word is: $most (used $max times)</b><br><br>";
        echo "<b>The least used word is: $least (used $min times)</b>";
        echo '
        <form method="post">
        <input type="hidden" name="text" value="'.$originalText.'">
        <br><br>
        <button type="submit" name="asc">Sort Ascending</button><br><br>
        <button type="submit" name="desc">Sort Descending</button>
        </form>';
    }
    ?>
</body>
</html>