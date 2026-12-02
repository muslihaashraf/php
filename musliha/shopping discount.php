<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $amount = $_POST['amount'];

    if($amount <= 1000)
    {
        $discount = 0;
    }

    elseif($amount <= 5000)
    {
        $discount = $amount * 5 / 100;
    }

    elseif($amount <= 10000)
    {
        $discount = $amount * 10 / 100;
    }

    else
    {
        $discount = $amount * 15 / 100;
    }

    $final = $amount - $discount;
}
?>


<h2>Shopping Discount Calculator</h2>
<h3>Discount Slabs</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Purchase Amount</th>
    <th>Discount</th>
</tr>

<tr>
    <td>Up to Rs.1,000</td>
    <td>0%</td>
</tr>

<tr>
    <td>Rs.1,001 - Rs.5,000</td>
    <td>5%</td>
</tr>

<tr>
    <td>Rs.5,001 - Rs.10,000</td>
    <td>10%</td>
</tr>

<tr>
    <td>Above Rs.10,000</td>
    <td>15%</td>
</tr>
</table>
<br><br>

<form method="POST">

Name:
<input type="text" name="name">
<br><br>

Purchase Amount:
<input type="number" name="amount">
<br><br>

<input type="submit" name="submit" value="Calculate">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Bill Details</h3>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Purchase Amount: Rs." . $amount . "<br>";
    echo "Discount: Rs." . $discount . "<br>";
    echo "Final Amount: Rs." . $final;
}
?>
