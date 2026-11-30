
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill</title>
</head>
<body>

<h2>Electricity Bill Calculation</h2>

<table border="1" >
  <tr>
  <th>Units</th>
  <th>Bill Calculation</th>
  </tr>

 <tr>
  <td>Below 100</td>
  <td>Rs. 200</td>
 </tr>
   <tr>
        <td>100 - 149</td>
   <td>200 + Units above 100 * 0.50</td>
 </tr>

 <tr>
 <td>150 - 200</td>
 <td>200 + 50 * 0.50 + Units above 150 * 0.75</td> </tr>

<tr>
 <td>Above 200</td>
  <td>200 + 50 * 0.50 + 50 * 0.75 + Units above 200 * 1.00</td>
 </tr>
</table>

<br>

<form method="post" action="">

Name: <input type="text" name="name"><br><br>

Units: <input type="number" name="units"><br><br>
<button type="submit">Calculate</button>

</form>
<?php
if($_SERVER['REQUEST_METHOD']=='POST')
{
    $name = $_POST['name'];
    $units = (int)$_POST['units'];

    echo "<br>Name: ".$name;

    if($units < 100)
    {
        $bill = 200;
    }

    elseif($units < 150)
    {
        $bill = 200 + ($units - 100) * 0.50;
    }

    elseif($units <= 200)
    {
        $bill = 200 + 50 * 0.50 + 
                ($units - 150) * 0.75;
    }

    else
    {
        $bill = 200 + 50 * 0.50 + 
                50 * 0.75 + 
                ($units - 200) * 1.00;
    }

    echo "<br>Units: ".$units;
    echo "<br>Electricity Bill: Rs. ".$bill;
}

?>

</body>
</html>