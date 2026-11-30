<html>
<head>
    <title>cricket player's details</title>
</head>
<body>
<h2>List of cricket players</h2>
<?php
$players = array("KL RAHUL", "RICHA GHOSH", "ABHISHEK SHARMA", "VIRAT KOHLI", "SHUBMAN GILL");
echo "<table border='1'>";
echo "<tr>";
echo "<th>Sl. No</th>";
echo "<th>Player Name</th>";
echo "</tr>";
for ($i = 0; $i < count($players); $i++)
{
    echo "<tr>";
    echo "<td>" . ($i + 1) . "</td>";
    echo "<td>" . $players[$i] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
</body> 
</html>