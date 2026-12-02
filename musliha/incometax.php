<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $income = $_POST['income'];

    if($income <= 250000)
    {
        $tax = 0;
    }

    elseif($income <= 500000)
    {
        $tax = $income * 5 / 100;
    }

    elseif($income <= 1000000)
    {
        $tax = $income * 20 / 100;
    }

    else
    {
        $tax = $income * 30 / 100;
    }
}
?>

<h2>Income Tax Calculator</h2>

<h3>Income Tax Slabs</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Annual Income</th>
    <th>Tax Rate</th>
</tr>

<tr>
    <td>Up to Rs.2,50,000</td>
    <td>0%</td>
</tr>

<tr>
    <td>Rs.2,50,001 - Rs.5,00,000</td>
    <td>5%</td>
</tr>

<tr>
    <td>Rs.5,00,001 - Rs.10,00,000</td>
    <td>20%</td>
</tr>

<tr>
    <td>Above Rs.10,00,000</td>
    <td>30%</td>
</tr>
</table>


<form method="POST">

<label>User Name:</label>
<input type="text" name="name" required>
<br><br>

<label>Annual Income:</label>
<input type="number" name="income" required>
<br><br>

<input type="submit" name="submit" value="Calculate Tax">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Tax Calculation Result</h3>";
    echo "User Name: " . htmlspecialchars($name) . "<br>";
    echo "Annual Income: Rs." . $income . "<br>";
    echo "Income Tax: Rs." . $tax;
}
?>

