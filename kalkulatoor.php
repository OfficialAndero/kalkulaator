<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator random buttons moving when u press with random values</title>
</head>
<body><br>
<!-- Kalkulaatori vorm -->
 <form method="post">
    <select name="operation">
        <option value="add">Liida</option>
        <option value="subtract">Lahuta</option>
        <option value="multiply">Korruta</option>
        <option value="divide">Jaga</option>
    </select>
    <input type="number" name="num1" placeholder="Esimene number" required>
    <input type="number" name="num2" placeholder="Teine number" required>
    <input type="submit" value="Kalkuleeri">
</form>
</body>
</html>

<?php
// 4 ülesanne
//lihtne kalkulaator, mis kasutab switchi, et teha erinevaid matemaatilisi operatsioone
if (isset($_POST['num1'], $_POST['num2'], $_POST['operation'])) {
    $num1 = (float)$_POST['num1'];
    $num2 = (float)$_POST['num2'];
    $operation = $_POST['operation'];
    $result = "";


    switch ($operation) {
        case "add":
            $result = $num1 + $num2;
            break;
        case "subtract":
            $result = $num1 - $num2;
            break;
        case "multiply":
            $result = $num1 * $num2;
            break;
        case "divide":
            if ($num2 != 0) {
                $result = $num1 / $num2;
            } else {
                $result = "Viga: Jagamine nulliga pole lubatud.";
            }
            break;
    }
}
$result = isset($result) ? $result : "";
echo "Tulemus: " . $result; ?>
