
<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $amount = $_POST['amount'];

    if($amount <= 1000)
    {
        $gst = 5;
    }
    elseif($amount <= 5000)
    {
        $gst = 12;
    }
    elseif($amount <= 10000)
    {
        $gst = 18;
    }
    else
    {
        $gst = 28;
    }

    $gstamount = $amount * $gst / 100;
    $final = $amount + $gstamount;
}
?>

<h2>GST Calculator</h2>
<h3>GST table</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Product Amount</th>
    <th>GST Rate</th>
</tr>

<tr>
    <td>Up to Rs.1,000</td>
    <td>5%</td>
</tr>

<tr>
    <td>Rs.1,001 - Rs.5,000</td>
    <td>12%</td>
</tr>

<tr>
    <td>Rs.5,001 - Rs.10,000</td>
    <td>18%</td>
</tr>

<tr>
    <td>Above Rs.10,000</td>
    <td>28%</td>
</tr>
</table>
<br><br>

<form method="POST">

Name:
<input type="text" name="name">
<br><br>

Product Amount:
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
    echo "Product Amount: Rs." . $amount . "<br>";
    echo "GST Rate: " . $gst . "%<br>";
    echo "GST Amount: Rs." . $gstamount . "<br>";
    echo "Final Amount: Rs." . $final;
}
?>

