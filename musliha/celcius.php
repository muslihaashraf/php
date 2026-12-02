<?php
if(isset($_POST['submit']))
{
    $celsius = $_POST['celsius'];

    $fahrenheit = ($celsius * 9/5) + 32;
}
?>

<h2>Celsius to Fahrenheit Converter</h2>

<form method="POST">

Enter Temperature in Celsius:
<input type="number" name="celsius" step="any">
<br><br>

<input type="submit" name="submit" value="Convert">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Result</h3>";
    echo "Celsius: " . $celsius . " °C<br>";
    echo "Fahrenheit: " . $fahrenheit . " °F";
}
?>
