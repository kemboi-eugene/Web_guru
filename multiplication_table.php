<?php
$number = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number = isset($_POST['number']) ? (int)$_POST['number'] : null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px;}table{border-collapse:collapse;}th,td{padding:8px 12px;}</style>
</head>
<body>
    <h2>Enter a Number</h2>
    <form action="" method="post">
        Number: <input type="number" name="number" id="number" required>
        <input type="submit" value="Generate Table">
    </form>

    <?php if ($number !== null): ?>
        <h2>Multiplication Table for <?= htmlspecialchars($number) ?></h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Expression</th>
                <th>Result</th>
            </tr>
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <tr>
                    <td><?= htmlspecialchars($number . ' x ' . $i) ?></td>
                    <td><?= $number * $i ?></td>
                </tr>
            <?php endfor; ?>
        </table>
    <?php endif; ?>

</body>
</html> 