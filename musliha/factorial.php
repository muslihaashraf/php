<?php
if(isset($_POST['submit']))
{
    $num = $_POST['num'];
    $fact = 1;

    for($i = 1; $i <= $num; $i++)
    {
        $fact = $fact * $i;
    }
}
?>

<h2>Factorial Calculator</h2>

<form method="POST">

Enter a Number:
<input type="number" name="num" min="0" required>
<br><br>

<input type="submit" name="submit" value="Calculate">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Result</h3>";
    echo "Number: " . $num . "<br>";
    echo "Factorial: " . $fact;
}
?>