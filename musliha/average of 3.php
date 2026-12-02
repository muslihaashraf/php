<?php
if(isset($_POST['submit']))
{
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];

    $total = $n1 + $n2 + $n3;
    $average = $total / 3;
}
?>

<h2>Average Calculator</h2>

<form method="POST">

Number 1:
<input type="number" name="n1">
<br><br>

Number 2:
<input type="number" name="n2">
<br><br>

Number 3:
<input type="number" name="n3">
<br><br>

<input type="submit" name="submit" value="Calculate">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Result</h3>";
    echo "Number 1: " . $n1 . "<br>";
    echo "Number 2: " . $n2 . "<br>";
    echo "Number 3: " . $n3 . "<br>";
    echo "Total: " . $total . "<br>";
    echo "Average: " . $average;
}
?>
