<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h1>Arithmetic Operators</h1>
        <form action="" method="post">
            <label for="num1">X:</label>
            <input type="number" id="x" name="x" required><br><br>
            <label for="num2">Y:</label>
            <input type="number" id="y" name="y" required><br><br>
            <input type="submit" value="Calculate">
            <input type="reset" value="Reset">
        </form>
    </div>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $x = $_POST['x'];
            $y = $_POST['y'];

            echo "<h2>Results:</h2>";
            if ($x < $y) {
            echo "X + Y = " . ($x + $y) . "<br>";
            echo "Y - X = " . ($y - $x) . "<br>";
            }
            else {
                echo "X + Y = " . ($x + $y) . "<br>";
                echo "X - Y = " . ($y - $x) . "<br>";
            }
            echo "X * Y = " . ($x * $y) . "<br>";
            if ($y != 0) {
                echo "X / Y = " . ($x / $y) . "<br>";
                echo "X % Y = " . ($x % $y) . "<br>";
            } else {
                echo "Division by zero is not allowed.<br>";
            }
        }
?>
</body>
</html>