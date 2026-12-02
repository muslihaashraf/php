<?php
if(isset($_POST['submit']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $mobile = trim($_POST['mobile']);

    
    if(!preg_match("/^[a-zA-Z ]+$/", $name))
    {
        echo "Enter a valid name";
    }

    
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "Enter a valid email";
    }

    
    elseif(!preg_match("/^[a-zA-Z0-9@#$]{6,}$/", $password))
    {
        echo "Password must contain at least 6 characters";
    }

    
    elseif(!preg_match("/^[0-9]{10}$/", $mobile))
    {
        echo "Enter a valid phone number";
    }

    else
    {
        echo "Registration Successful!";
    }
}
?>

<h2>Student Registration Form</h2>

<form method="POST">

<label>Name:</label>
<input type="text" name="name">
<br><br>

<label>Email:</label>
<input type="email" name="email">
<br><br>

<label>Password:</label>
<input type="password" name="password">
<br><br>

<label>Phone Number:</label>
<input type="text" name="mobile">
<br><br>

<input type="submit" name="submit" value="Register">
<input type="reset" value="Clear">

</form>