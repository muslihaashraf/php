<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $basic = $_POST['basic'];

    $hra = $basic * 20 / 100;
    $da = $basic * 10 / 100;
    $pf = $basic * 12 / 100;

    $gross = $basic + $hra + $da;
    $net = $gross - $pf;
}
?>

<h2>Employee Salary Calculator</h2>
<h3>Salary Allowances and Deductions</h3>

<table border="1" cellpadding="10">
<tr>
    <th>Salary Component</th>
    <th>Rate</th>
</tr>

<tr>
    <td>HRA</td>
    <td>20%</td>
</tr>

<tr>
    <td>DA</td>
    <td>10%</td>
</tr>

<tr>
    <td>PF Deduction</td>
    <td>12%</td>
</tr>
</table>
<br>
<br>

<form method="POST">

Employee Name:
<input type="text" name="name">
<br><br>

Basic Salary:
<input type="number" name="basic">
<br><br>

<input type="submit" name="submit" value="Calculate Salary">
<input type="reset" value="Clear">

</form>

<?php
if(isset($_POST['submit']))
{
    echo "<h3>Salary Details</h3>";
    echo "Employee Name: " . htmlspecialchars($name) . "<br>";
    echo "Basic Salary: Rs." . $basic . "<br>";
    echo "HRA: Rs." . $hra . "<br>";
    echo "DA: Rs." . $da . "<br>";
    echo "PF: Rs." . $pf . "<br>";
    echo "Gross Salary: Rs." . $gross . "<br>";
    echo "Net Salary: Rs." . $net;
}
?>

