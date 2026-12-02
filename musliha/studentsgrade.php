<html>
<head>
<title>stud grade</title>
</head>
<body>
<form method="post">
Enter Mark 1 : <input type="number" name="m1"><br><br>
Enter Mark 2 : <input type="number" name="m2"><br><br>
Enter Mark 3 : <input type="number" name="m3"><br><br>
<input type="submit" name="submit" value="calculate">
</form>

<?php
if(isset($_POST['submit']))
{
$m1 = $_POST['m1'];
$m2 = $_POST['m2'];
$m3 = $_POST['m3'];

$total = $m1 + $m2 + $m3;
$avg = $total/3;

if($avg >=90)
$grade = "A";
else if($avg >=80)
$grade = "B";
else if($avg >=60)
$grade = "c";
else if($avg >=40)
$grade = "D";
else
$grade = "Fail";

echo "Total Marks : $total <br>";
echo "Average : $avg <br>";
echo "Grade : $grade";
}
?>
</body>
</html>