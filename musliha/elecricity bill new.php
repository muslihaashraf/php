
<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculator</title>
</head>
<body>

<h2>Electricity Bill Calculator</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Units Consumed</th>
        <th>Rate per Unit (₹)</th>
    </tr>
    <tr>
        <td>Up to 100 units</td>
        <td>1.50</td>
    </tr>
    <tr>
        <td>101 - 200 units</td>
        <td>2.50</td>
    </tr>
    <tr>
        <td>201 - 300 units</td>
        <td>4.00</td>
    </tr>
    <tr>
        <td>Above 300 units</td>
        <td>5.00</td>
    </tr>
</table>

<br>

<!-- Input Form -->
<form method="post">

    <label>Enter Your Name:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Enter Units Consumed:</label>
    <input type="number" name="units" min="0" required>

    <br><br>

    <input type="submit" name="calculate" value="Calculate Bill">

</form>

<?php

if(isset($_POST['calculate']))
{
    $name = htmlspecialchars($_POST['name']);
    $units = $_POST['units'];

    if($units <= 100)
    {
        $bill = $units * 1.50;
    }
    else if($units <= 200)
    {
        $bill = (100 * 1.50) +
                (($units - 100) * 2.50);
    }
    else if($units <= 300)
    {
        $bill = (100 * 1.50) +
                (100 * 2.50) +
                (($units - 200) * 4.00);
    }
    else
    {
        $bill = (100 * 1.50) +
                (100 * 2.50) +
                (100 * 4.00) +
                (($units - 300) * 5.00);
    }

    echo "<h3>Electricity Bill Details</h3>";
    echo "Customer Name: " . $name . "<br>";
    echo "Total Units Consumed: " . $units . "<br>";
    echo "Electricity Bill Amount: ₹" . number_format($bill, 2);
}

?>

</body>
</html>
