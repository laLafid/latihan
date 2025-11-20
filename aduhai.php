<?php
$a=0;
$b= 0;
$hasil=0;
$operator= "+";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $a = $_POST['nilai_a'];
    $b = $_POST['nilai_b'];
    $operator = $_POST["operator"];

    switch($operator){
        case "+":
            $hasil = $a + $b;
            break;
        case "-":
            $hasil = $a - $b;
            break;
        case "*":
            $hasil = $a * $b;
            break;
        case "/":
            if($b != 0){
                $hasil = $a / $b;
            } else {
                $hasil = "Error: Division by zero";
            }
            break;
        default:
            $hasil = "Error: Invalid operator";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h1>Kalkulator Sederhana</h1>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <label for="nilai_a">Nilai A:</label>
        <input type="number" name="nilai_a" id="nilai_a" value="<?php echo $a; ?>">
        <br>
        <label for="operator">Operator:</label>
        <select name="operator" id="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <br>
        <label for="nilai_b">Nilai B:</label>
        <input type="number" name="nilai_b" id="nilai_b" value="<?php echo $b; ?>">
        <br>
        <input type="submit" value="Hitung">
    </form>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "Hasil: $a $operator $b = $hasil";
}
?>